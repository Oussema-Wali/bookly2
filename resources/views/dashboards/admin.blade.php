@extends('layouts.app')

@section('content')

<h1 class="mb-2">Admin Dashboard</h1>

<p class="text-muted mb-4">
    Overview of your appointment management platform.
</p>

<div class="row g-3 mb-4">

    <div class="col-md-6 col-xl-3">
        <x-stat-card icon="bi-people"
                     label="Total Users"
                     :value="$totalUsers"/>
    </div>

    <div class="col-md-6 col-xl-3">
        <x-stat-card icon="bi-person-badge"
                     label="Providers"
                     :value="$totalProviders"/>
    </div>

    <div class="col-md-6 col-xl-3">
        <x-stat-card icon="bi-briefcase"
                     label="Services"
                     :value="$totalServices"/>
    </div>

    <div class="col-md-6 col-xl-3">
        <x-stat-card icon="bi-calendar-event"
                     label="Appointments"
                     :value="$totalAppointments"/>
    </div>

</div>

<h2 class="mb-3">Quick Actions</h2>

<div class="row g-3">

    <div class="col-md-4">
        <a href="{{ route('providers.create') }}"
           class="dashboard-card action-card">

            <div class="stat-icon">
                <i class="bi bi-person-plus"></i>
            </div>

            <h2>Add Provider</h2>
            <p class="text-muted mb-0">
                Register a new service provider.
            </p>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('services.create') }}"
           class="dashboard-card action-card">

            <div class="stat-icon">
                <i class="bi bi-plus-circle"></i>
            </div>

            <h2>Add Service</h2>
            <p class="text-muted mb-0">
                Create a new bookable service.
            </p>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('appointments.index') }}"
           class="dashboard-card action-card">

            <div class="stat-icon">
                <i class="bi bi-calendar-check"></i>
            </div>

            <h2>Appointments</h2>
            <p class="text-muted mb-0">
                Review and manage bookings.
            </p>
        </a>
    </div>

</div>

@endsection