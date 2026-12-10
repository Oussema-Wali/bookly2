@extends('layouts.app')

@section('content')

    <h1>Appointments</h1>

    @if(in_array(auth()->user()->role, ['ADMIN', 'CUSTOMER']))
        <a href="{{ route('appointments.create') }}"
           class="btn btn-primary mb-3">

            Book Appointment

        </a>
    @endif

    <div class="table-responsive">

        <table class="table table-bordered table-striped align-middle">

            <thead>
                <tr>
                    <th>Client</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($appointments as $appointment)

                    @php
                        $role = auth()->user()->role;

                        $isActive = in_array(
                            $appointment->status,
                            ['PENDING', 'CONFIRMED']
                        );

                        $canManage = in_array(
                            $role,
                            ['ADMIN', 'PROVIDER']
                        );

                        $endTime = \Carbon\Carbon::parse(
                            $appointment->getRawOriginal('date') . ' ' .
                            $appointment->getRawOriginal('time')
                        )->addMinutes($appointment->service->duration);

                        $hasEnded = !$endTime->isFuture();
                    @endphp

                    <tr>

                        <td>{{ $appointment->client->name }}</td>

                        <td>{{ $appointment->service->name }}</td>

                        <td>{{ $appointment->date }}</td>

                        <td>{{ substr($appointment->time, 0, 5) }}</td>

                        <td>

                            @switch($appointment->status)

                                @case('PENDING')
                                    <span class="badge text-bg-warning">
                                        Pending
                                    </span>
                                    @break

                                @case('CONFIRMED')
                                    <span class="badge text-bg-primary">
                                        Confirmed
                                    </span>
                                    @break

                                @case('COMPLETED')
                                    <span class="badge text-bg-success">
                                        Completed
                                    </span>
                                    @break

                                @case('CANCELLED')
                                    <span class="badge text-bg-danger">
                                        Cancelled
                                    </span>
                                    @break

                            @endswitch

                        </td>

                        <td>

                            <div class="d-flex gap-2 flex-wrap">

                                @if($canManage && $appointment->status === 'PENDING')

                                    <form method="POST"
                                          action="{{ route('appointments.confirm', $appointment) }}">

                                        @csrf
                                        @method('PATCH')

                                        <button class="btn btn-success btn-sm">
                                            Confirm
                                        </button>

                                    </form>

                                @endif

                                @if(
                                    $canManage &&
                                    $appointment->status === 'CONFIRMED' &&
                                    $hasEnded
                                )

                                    <form method="POST"
                                          action="{{ route('appointments.complete', $appointment) }}"
                                          onsubmit="return confirm('Mark this appointment as completed?')">

                                        @csrf
                                        @method('PATCH')

                                        <button class="btn btn-success btn-sm">

                                            <i class="bi bi-check-circle"></i>
                                            Complete

                                        </button>

                                    </form>

                                @endif

                                @if($isActive)

                                    <form method="POST"
                                          action="{{ route('appointments.cancel', $appointment) }}"
                                          onsubmit="return confirm('Cancel this appointment?')">

                                        @csrf
                                        @method('PATCH')

                                        <button class="btn btn-warning btn-sm">
                                            Cancel
                                        </button>

                                    </form>

                                @endif

                                @if($role === 'ADMIN' && $isActive)

                                    <a href="{{ route('appointments.edit', $appointment) }}"
                                       class="btn btn-primary btn-sm">

                                        Edit

                                    </a>

                                @endif

                                @if($role === 'ADMIN' && $appointment->status !== 'COMPLETED')

                                    <form method="POST"
                                          action="{{ route('appointments.destroy', $appointment) }}"
                                          onsubmit="return confirm('Delete appointment?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            Delete
                                        </button>

                                    </form>

                                @endif

                                @if($appointment->status === 'COMPLETED')

                                    @if($role === 'CUSTOMER')

                                        @if($appointment->review)

                                            <a href="{{ route('reviews.edit', $appointment->review) }}"
                                            class="btn btn-outline-primary btn-sm">

                                                <i class="bi bi-pencil"></i>
                                                Edit Review

                                            </a>

                                        @else

                                            <a href="{{ route('reviews.create', $appointment) }}"
                                            class="btn btn-primary btn-sm">

                                                <i class="bi bi-star"></i>
                                                Leave Review

                                            </a>

                                        @endif

                                    @else

                                        <span class="text-success small">

                                            <i class="bi bi-check-circle-fill"></i>
                                            Finished

                                        </span>

                                    @endif

                                @elseif($appointment->status === 'CANCELLED' && $role !== 'ADMIN')

                                    <span class="text-muted small">
                                        No actions available
                                    </span>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No appointments found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

@endsection