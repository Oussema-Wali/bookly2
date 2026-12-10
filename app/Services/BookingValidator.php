<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Availability;
use Carbon\Carbon;

class BookingValidator
{
    public function isAvailable(
        int $serviceId,
        string $date,
        string $time,
        ?int $ignoreAppointmentId = null
    ): bool {
        $service = Service::findOrFail($serviceId);

        $timezone = config('app.timezone');

        $start = Carbon::parse("$date $time", $timezone);

        if ($service->duration < 1 || $service->duration > 1440) {
            return false;
        }

        $end = $start->copy()->addMinutes($service->duration);

        if ($start->lessThanOrEqualTo(Carbon::now($timezone))) {
            return false;
        }

        $availability = Availability::where(
            'provider_id',
            $service->provider_id
        )
            ->where('day_of_week', $start->dayOfWeekIso)
            ->first();

        if (!$availability) {
            return false;
        }

        $availableStart = Carbon::parse(
            "$date {$availability->start_time}",
            $timezone
        );

        $availableEnd = Carbon::parse(
            "$date {$availability->end_time}",
            $timezone
        );

        if (
            $start->lessThan($availableStart) ||
            $end->greaterThan($availableEnd)
        ) {
            return false;
        }

        $appointments = Appointment::where('date', $date)
            ->whereIn('status', [
                'PENDING',
                'CONFIRMED',
                'COMPLETED'
            ])
            ->whereHas('service', function ($query) use ($service) {
                $query->where(
                    'provider_id',
                    $service->provider_id
                );
            })
            ->with('service')
            ->when(
                $ignoreAppointmentId !== null,
                function ($query) use ($ignoreAppointmentId) {
                    $query->where('id', '!=', $ignoreAppointmentId);
                }
            )
            ->get();

        foreach ($appointments as $appointment) {

            $existingStart = Carbon::parse(
                "$date {$appointment->getRawOriginal('time')}",
                $timezone
            );

            $existingEnd = $existingStart->copy()
                ->addMinutes($appointment->service->duration);

            if (
                $start->lessThan($existingEnd) &&
                $end->greaterThan($existingStart)
            ) {
                return false;
            }
        }

        return true;
    }
}