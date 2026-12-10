<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use App\Models\User;
use App\Http\Requests\StoreProviderRequest;
use App\Http\Requests\UpdateProviderRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProviderController extends Controller
{
    public function index()
    {
        $providers = Provider::with('user')->get();

        return view('providers.index', compact('providers'));
    }

    public function create()
    {
        $users = User::where('role', 'CUSTOMER')
            ->doesntHave('provider')
            ->whereDoesntHave('appointments', function ($query) {
                $query->whereIn('status', ['PENDING', 'CONFIRMED']);
            })
            ->get();

        return view('providers.create', compact('users'));
    }

    public function store(StoreProviderRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {

            $user = User::whereKey($data['user_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $user->role !== 'CUSTOMER' ||
                $user->provider()->exists()
            ) {
                throw ValidationException::withMessages([
                    'user_id' => 'This account cannot become a provider.'
                ]);
            }

            if ($user->appointments()
                ->whereIn('status', ['PENDING', 'CONFIRMED'])
                ->exists()) {

                throw ValidationException::withMessages([
                    'user_id' => 'This customer has active appointments.'
                ]);
            }

            Provider::create($data);

            $user->role = 'PROVIDER';
            $user->save();
        });

        return redirect()->route('providers.index')
            ->with('success', 'Provider created successfully.');
    }

    public function edit(Provider $provider)
    {
        $users = User::where('id', $provider->user_id)->get();

        return view('providers.edit', compact('provider', 'users'));
    }

    public function update(
        UpdateProviderRequest $request,
        Provider $provider
    ) {
        $data = $request->validated();

        if ($provider->user_id != $data['user_id']) {
            return back()->withErrors([
                'user_id' => 'An existing provider cannot change accounts.',
            ]);
        }

        $provider->update($data);

        return redirect()->route('providers.index')
            ->with('success', 'Provider updated successfully.');
    }

    public function destroy(Provider $provider)
    {
        $oldImage = DB::transaction(function () use ($provider) {

            $provider = Provider::whereKey($provider->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                $provider->services()->exists(),
                422,
                'Remove the provider services first.'
            );

            abort_if(
                $provider->reviews()->exists(),
                422,
                'Cannot delete a provider with reviews.'
            );

            $user = $provider->user;
            $image = $provider->image;

            $provider->availabilities()->delete();

            $provider->delete();

            $user->role = 'CUSTOMER';
            $user->save();

            return $image;
        });

        if ($oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('providers.index')
            ->with('success', 'Provider removed successfully.');
    }
}