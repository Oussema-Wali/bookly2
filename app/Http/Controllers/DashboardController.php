<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Provider;
use App\Models\Service;
use App\Models\Appointment;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'ADMIN') {
            return view('dashboards.admin', [
                'totalUsers' => User::count(),
                'totalProviders' => Provider::count(),
                'totalServices' => Service::count(),
                'totalAppointments' => Appointment::count(),
            ]);
        }

        if ($user->role === 'PROVIDER') {
            $provider = $user->provider;

            abort_unless($provider, 403);

            $appointments = Appointment::whereHas(
                'service',
                fn ($query) => $query->where(
                    'provider_id', $provider->id
                )
            );

            return view('dashboards.provider', [
                'totalServices' => $provider->services()->count(),
                'totalAppointments' => (clone $appointments)->count(),
                'pendingAppointments' => (clone $appointments)
                    ->where('status', 'PENDING')->count(),
                'confirmedAppointments' => (clone $appointments)
                    ->where('status', 'CONFIRMED')->count(),
            ]);
        }

        if ($user->role === 'CUSTOMER') {
            $appointments = Appointment::where(
                'client_id', $user->id
            );

            return view('dashboards.customer', [
                'totalAppointments' => (clone $appointments)->count(),
                'pendingAppointments' => (clone $appointments)
                    ->where('status', 'PENDING')->count(),
                'confirmedAppointments' => (clone $appointments)
                    ->where('status', 'CONFIRMED')->count(),
                'cancelledAppointments' => (clone $appointments)
                    ->where('status', 'CANCELLED')->count(),
            ]);
        }

        abort(403);
    }
}