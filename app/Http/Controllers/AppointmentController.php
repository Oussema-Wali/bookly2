<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use App\Models\Availability;
use App\Models\Provider;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Services\BookingValidator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = Appointment::with(
            'client',
            'service.provider',
            'review'
        );

        if ($user->role === 'CUSTOMER') {
            $query->where('client_id', $user->id);
        }

        if ($user->role === 'PROVIDER') {
            $query->whereHas('service.provider', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        $appointments = $query
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->get();

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $clients = User::where('role', 'CUSTOMER')->get();
        $services = Service::with('provider.user')->get();

        return view('appointments.create', compact('clients', 'services'));
    }

    public function store(
        StoreAppointmentRequest $request,
        BookingValidator $validator
    ) {
        $data = $request->validated();

        if (auth()->user()->role === 'CUSTOMER') {
            $data['client_id'] = auth()->id();
        }

        $providerId = Service::findOrFail(
            $data['service_id']
        )->provider_id;

        DB::transaction(function () use ($data, $validator, $providerId) {

            $this->lockCustomer($data['client_id']);

            $this->lockService($data['service_id'], $providerId);

            if (!$validator->isAvailable(
                $data['service_id'],
                $data['date'],
                $data['time']
            )) {
                throw ValidationException::withMessages([
                    'time' => 'This time slot is unavailable.',
                ]);
            }

            Appointment::create(array_merge($data, [
                'status' => 'PENDING',
            ]));

        }, 3);

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment booked successfully.');
    }

    public function edit(Appointment $appointment)
    {
        abort_unless(
            in_array($appointment->status, ['PENDING', 'CONFIRMED'], true),
            422
        );

        $clients = User::where('role', 'CUSTOMER')->get();
        $services = Service::all();

        return view('appointments.edit', compact(
            'appointment',
            'clients',
            'services'
        ));
    }

    public function update(
        UpdateAppointmentRequest $request,
        Appointment $appointment,
        BookingValidator $validator
    ) {
        $data = $request->validated();

        $providerId = Service::findOrFail(
            $data['service_id']
        )->provider_id;

        DB::transaction(function () use (
            $data,
            $appointment,
            $validator,
            $providerId
        ) {

            $this->lockCustomer($data['client_id']);

            $this->lockService($data['service_id'], $providerId);

            $appointment = Appointment::whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                in_array($appointment->status, ['PENDING', 'CONFIRMED'], true),
                422
            );

            if ($data['status'] === 'CANCELLED') {
                $appointment->update(['status' => 'CANCELLED']);
                return;
            }

            if (!$validator->isAvailable(
                $data['service_id'],
                $data['date'],
                $data['time'],
                $appointment->id
            )) {
                throw ValidationException::withMessages([
                    'time' => 'This time slot is unavailable.',
                ]);
            }

            $appointment->update($data);

        }, 3);

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment)
    {
        $deleted = Appointment::whereKey($appointment->id)
            ->where('status', '!=', 'COMPLETED')
            ->delete();

        abort_unless($deleted, 422);

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment deleted successfully.');
    }

    public function confirm(Appointment $appointment)
    {
        DB::transaction(function () use ($appointment) {

            $appointment = Appointment::whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->checkAccess($appointment);

            abort_unless($appointment->status === 'PENDING', 422);

            $appointment->update(['status' => 'CONFIRMED']);

        }, 3);

        return back()->with(
            'success',
            'Appointment confirmed successfully.'
        );
    }

    public function cancel(Appointment $appointment)
    {
        DB::transaction(function () use ($appointment) {

            $appointment = Appointment::whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->checkAccess($appointment, true);

            abort_unless(
                in_array($appointment->status, ['PENDING', 'CONFIRMED'], true),
                422
            );

            $appointment->update(['status' => 'CANCELLED']);

        }, 3);

        return back()->with(
            'success',
            'Appointment cancelled successfully.'
        );
    }

    public function complete(Appointment $appointment)
    {
        DB::transaction(function () use ($appointment) {

            $appointment = Appointment::whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->checkAccess($appointment);

            if ($appointment->status !== 'CONFIRMED') {
                throw ValidationException::withMessages([
                    'appointment' => 'Only confirmed appointments can be completed.',
                ]);
            }

            $endTime = Carbon::parse(
                $appointment->getRawOriginal('date') . ' ' .
                $appointment->getRawOriginal('time'),
                config('app.timezone')
            )->addMinutes($appointment->service->duration);

            if ($endTime->isFuture()) {
                throw ValidationException::withMessages([
                    'appointment' => 'The appointment has not ended yet.',
                ]);
            }

            $appointment->update(['status' => 'COMPLETED']);

        }, 3);

        return back()->with(
            'success',
            'Appointment completed successfully.'
        );
    }

    public function availableSlots(
        Request $request,
        BookingValidator $validator
    ) {
        $data = $request->validate([
            'service_id' => 'required|integer|exists:services,id',
            'date' => 'required|date_format:Y-m-d|after_or_equal:today',
        ]);

        $service = Service::findOrFail($data['service_id']);
        $date = $data['date'];
        $timezone = config('app.timezone');

        $day = Carbon::parse($date, $timezone)->dayOfWeekIso;

        $availability = Availability::where(
            'provider_id',
            $service->provider_id
        )->where('day_of_week', $day)->first();

        if (!$availability || $service->duration < 1) {
            return response()->json([]);
        }

        $start = Carbon::parse(
            "$date {$availability->start_time}",
            $timezone
        );

        $end = Carbon::parse(
            "$date {$availability->end_time}",
            $timezone
        );

        $slots = [];

        while ($start->copy()->addMinutes($service->duration)->lte($end)) {

            $time = $start->format('H:i');

            if ($validator->isAvailable($service->id, $date, $time)) {
                $slots[] = $time;
            }

            $start->addMinutes(30);
        }

        return response()->json($slots);
    }

    private function lockCustomer($clientId): void
    {
        $client = User::whereKey($clientId)
            ->lockForUpdate()
            ->firstOrFail();

        if ($client->role !== 'CUSTOMER') {
            throw ValidationException::withMessages([
                'client_id' => 'This account is no longer a customer.',
            ]);
        }
    }

    private function lockService($serviceId, $providerId): void
    {
        Provider::whereKey($providerId)
            ->lockForUpdate()
            ->firstOrFail();

        $service = Service::whereKey($serviceId)
            ->lockForUpdate()
            ->firstOrFail();

        if ($service->provider_id != $providerId) {
            throw ValidationException::withMessages([
                'service_id' => 'The service has changed. Please try again.',
            ]);
        }
    }

    private function checkAccess(
        Appointment $appointment,
        bool $allowCustomer = false
    ): void {
        $user = auth()->user();

        abort_unless(
            $user->role === 'ADMIN' ||
            (
                $user->role === 'PROVIDER' &&
                $appointment->service->provider->user_id == $user->id
            ) ||
            (
                $allowCustomer &&
                $user->role === 'CUSTOMER' &&
                $appointment->client_id == $user->id
            ),
            403
        );
    }
}