@extends('layouts.app')

@section('content')

<h1 class="mb-2">Provider Dashboard</h1>

<p class="text-muted mb-4">
    Manage your services, schedule and appointments.
</p>

<div class="row g-3 mb-4">

    <div class="col-md-6 col-xl-3">
        <x-stat-card icon="bi-briefcase"
                     label="My Services"
                     :value="$totalServices"/>
    </div>

    <div class="col-md-6 col-xl-3">
        <x-stat-card icon="bi-calendar-event"
                     label="Appointments"
                     :value="$totalAppointments"/>
    </div>

    <div class="col-md-6 col-xl-3">
        <x-stat-card icon="bi-hourglass-split"
                     label="Pending"
                     :value="$pendingAppointments"/>
    </div>

    <div class="col-md-6 col-xl-3">
        <x-stat-card icon="bi-check-circle"
                     label="Confirmed"
                     :value="$confirmedAppointments"/>
    </div>

</div>

<h2 class="mb-3">Quick Actions</h2>

<div class="row g-3">

    <div class="col-md-4">
        <a href="{{ route('services.create') }}"
           class="dashboard-card action-card">

            <div class="stat-icon">
                <i class="bi bi-plus-circle"></i>
            </div>

            <h2>Add Service</h2>
            <p class="text-muted mb-0">
                Create a new service.
            </p>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('availabilities.create') }}"
           class="dashboard-card action-card">

            <div class="stat-icon">
                <i class="bi bi-clock"></i>
            </div>

            <h2>Weekly Schedule</h2>
            <p class="text-muted mb-0">
                Update your working hours.
            </p>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('appointments.index') }}"
           class="dashboard-card action-card">

            <div class="stat-icon">
                <i class="bi bi-calendar-check"></i>
            </div>

            <h2>My Appointments</h2>
            <p class="text-muted mb-0">
                Review and confirm bookings.
            </p>
        </a>
    </div>

</div>

@endsection