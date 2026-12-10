<?php

namespace App\Http\Controllers;

use App\Models\Availability;
use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AvailabilityController extends Controller
{
    public function index()
    {
        $providers = $this->allowedProviders();

        return view('availabilities.index', compact('providers'));
    }

    public function create()
    {
        $providers = $this->allowedProviders();

        return view('availabilities.create', compact('providers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'provider_id' => 'required|integer|exists:providers,id',
            'days' => 'nullable|array:1,2,3,4,5,6,7',
            'days.*' => 'array:enabled,start,end',
            'days.*.enabled' => 'nullable|in:1',
            'days.*.start' => 'nullable|date_format:H:i',
            'days.*.end' => 'nullable|date_format:H:i',
        ]);

        $this->checkProvider($data['provider_id']);

        $schedule = $this->validateSchedule($data['days'] ?? []);

        DB::transaction(function () use ($data, $schedule) {

            $provider = Provider::whereKey($data['provider_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $this->checkProvider($provider->id);

            Availability::where('provider_id', $provider->id)
                ->delete();

            foreach ($schedule as $day => $hours) {

                Availability::create([
                    'provider_id' => $provider->id,
                    'day_of_week' => $day,
                    'start_time' => $hours['start'],
                    'end_time' => $hours['end'],
                ]);
            }
        });

        return redirect()->route('availabilities.index')
            ->with('success', 'Weekly schedule updated successfully.');
    }

    private function validateSchedule(array $days): array
    {
        $schedule = [];

        foreach ($days as $day => $hours) {

            if (!in_array((string) $day, [
                '1', '2', '3', '4', '5', '6', '7'
            ], true)) {

                throw ValidationException::withMessages([
                    'days' => 'Invalid day of the week.'
                ]);
            }

            if (($hours['enabled'] ?? null) != 1) {
                continue;
            }

            $start = $hours['start'] ?? null;
            $end = $hours['end'] ?? null;

            if (!$start || !$end || $end <= $start) {

                throw ValidationException::withMessages([
                    'days' => 'Invalid hours for day ' . $day,
                ]);
            }

            $schedule[(int) $day] = [
                'start' => $start,
                'end' => $end,
            ];
        }

        return $schedule;
    }

    private function allowedProviders()
    {
        $query = Provider::with('user', 'availabilities');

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