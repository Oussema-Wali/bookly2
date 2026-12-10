@extends('layouts.app')

@section('content')

<h1 class="mb-2">Customer Dashboard</h1>

<p class="text-muted mb-4">
    Discover services and manage your appointments.
</p>

<div class="row g-3 mb-4">

    <div class="col-md-6 col-xl-3">
        <x-stat-card icon="bi-calendar-event"
                     label="My Appointments"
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

    <div class="col-md-6 col-xl-3">
        <x-stat-card icon="bi-x-circle"
                     label="Cancelled"
                     :value="$cancelledAppointments"/>
    </div>

</div>

<h2 class="mb-3">Quick Actions</h2>

<div class="row g-3">

    <div class="col-md-4">
        <a href="{{ route('services.index') }}"
           class="dashboard-card action-card">

            <div class="stat-icon">
                <i class="bi bi-search"></i>
            </div>

            <h2>Browse Services</h2>
            <p class="text-muted mb-0">
                Explore available services.
            </p>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('appointments.create') }}"
           class="dashboard-card action-card">

            <div class="stat-icon">
                <i class="bi bi-calendar-plus"></i>
            </div>

            <h2>Book Appointment</h2>
            <p class="text-muted mb-0">
                Choose a service and available time.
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
                Track your existing bookings.
            </p>
        </a>
    </div>

</div>

@endsection