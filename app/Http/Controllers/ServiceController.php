<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Provider;
use App\Models\Category;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:100',
            'category_id' => 'nullable|exists:categories,id',
            'location' => 'nullable|string|max:150',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'min_rating' => 'nullable|numeric|min:1|max:5',
            'sort' => 'nullable|in:name,price_asc,price_desc,rating',
        ]);

        $query = Service::with([
            'category',
            'provider' => function ($q) {
                $q->with('user')
                    ->withAvg('reviews', 'rating')
                    ->withCount('reviews');
            }
        ]);

        if (auth()->user()->role === 'PROVIDER') {
            $query->whereHas('provider', function ($q) {
                $q->where('user_id', auth()->id());
            });
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $filters['category_id']);
        }

        if ($request->filled('location')) {
            $location = $filters['location'];

            $query->whereHas('provider', function ($q) use ($location) {
                $q->where(function ($q) use ($location) {
                    $q->where('city', 'like', '%' . $location . '%')
                        ->orWhere('address', 'like', '%' . $location . '%');
                });
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (
            $request->filled('min_price') &&
            $request->filled('max_price') &&
            $filters['min_price'] > $filters['max_price']
        ) {
            return redirect()->route('services.index')
                ->withErrors([
                    'price' => 'Minimum price cannot exceed maximum price.',
                ]);
        }

        $services = $query->orderBy('name')->get();

        if ($request->filled('min_rating')) {
            $services = $services->filter(function ($service) use ($filters) {
                return $service->provider->reviews_count > 0 &&
                    $service->provider->reviews_avg_rating >= $filters['min_rating'];
            });
        }

        $services = match ($filters['sort'] ?? 'name') {
            'price_asc' => $services->sortBy('price'),
            'price_desc' => $services->sortByDesc('price'),
            'rating' => $services->sortByDesc(
                fn ($service) => $service->provider->reviews_avg_rating ?? 0
            ),
            default => $services->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE),
        };

        $services = $services->values();

        $categories = Category::orderBy('name')->get();

        return view('services.index', compact('services', 'categories'));
    }

    public function create()
    {
        $providers = $this->allowedProviders();
        $categories = Category::orderBy('name')->get();

        return view('services.create', compact('providers', 'categories'));
    }

    public function store(StoreServiceRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {

            $provider = Provider::whereKey($data['provider_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $this->checkProvider($provider->id);

            Service::create($data);

        }, 3);

        return redirect()->route('services.index')
            ->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        $this->checkProvider($service->provider_id);

        $providers = $this->allowedProviders();
        $categories = Category::orderBy('name')->get();

        return view('services.edit', compact(
            'service',
            'providers',
            'categories'
        ));
    }

    public function update(
        UpdateServiceRequest $request,
        Service $service
    ) {
        $data = $request->validated();

        $providerId = $service->provider_id;

        DB::transaction(function () use ($data, $service, $providerId) {

            $providerIds = array_unique([
                $providerId,
                $data['provider_id'],
            ]);

            sort($providerIds, SORT_NUMERIC);

            foreach ($providerIds as $id) {
                Provider::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();
            }

            $service = Service::whereKey($service->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($service->provider_id != $providerId) {
                throw ValidationException::withMessages([
                    'provider_id' => 'The service has changed. Please try again.',
                ]);
            }

            $this->checkProvider($service->provider_id);
            $this->checkProvider($data['provider_id']);

            if ($service->appointments()->exists()) {

                if ($service->provider_id != $data['provider_id']) {
                    throw ValidationException::withMessages([
                        'provider_id' => 'Cannot change the provider of a service with appointments.',
                    ]);
                }

                if ($service->duration != $data['duration']) {
                    throw ValidationException::withMessages([
                        'duration' => 'Cannot change the duration of a service with appointments.',
                    ]);
                }
            }

            $service->update($data);

        }, 3);

        return redirect()->route('services.index')
            ->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        $providerId = $service->provider_id;

        DB::transaction(function () use ($service, $providerId) {

            Provider::whereKey($providerId)
                ->lockForUpdate()
                ->firstOrFail();

            $service = Service::whereKey($service->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($service->provider_id != $providerId) {
                throw ValidationException::withMessages([
                    'service' => 'The service has changed. Please try again.',
                ]);
            }

            $this->checkProvider($service->provider_id);

            if ($service->appointments()->exists()) {
                throw ValidationException::withMessages([
                    'service' => 'Cannot delete a service with appointments.',
                ]);
            }

            $service->delete();

        }, 3);

        return redirect()->route('services.index')
            ->with('success', 'Service deleted successfully.');
    }

    private function allowedProviders()
    {
        $query = Provider::with('user');

        if (auth()->user()->role === 'PROVIDER') {
            $query->where('user_id', auth()->id());
        }

        return $query->get();
    }

    private function checkProvider($providerId)
    {
        abort_unless(
            auth()->user()->role === 'ADMIN' ||
            (
                auth()->user()->role === 'PROVIDER' &&
                Provider::whereKey($providerId)
                    ->where('user_id', auth()->id())
                    ->exists()
            ),
            403
        );
    }
}