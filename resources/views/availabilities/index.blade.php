@extends('layouts.app')

@section('content')

<h1>Weekly Availabilities</h1>

@if(auth()->user()->role === 'ADMIN')
    <a href="{{ route('availabilities.create') }}"
       class="btn btn-primary mb-3">
        Manage Weekly Schedule
    </a>
@endif

@php
    $days = [
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
        7 => 'Sunday',
    ];
@endphp

@foreach($providers as $provider)

    @if(auth()->user()->role === 'ADMIN')
        <h2 class="mt-4">{{ $provider->user->name }}</h2>
    @endif

    <a href="{{ route('availabilities.create', [
        'provider_id' => $provider->id
    ]) }}" class="btn btn-primary mb-3">
        Edit Schedule
    </a>

    <table class="table table-bordered table-striped">
        <tr>
            <th>Day</th>
            <th>Start</th>
            <th>End</th>
        </tr>

        @foreach($days as $number => $day)
            @php
                $slot = $provider->availabilities
                    ->firstWhere('day_of_week', $number);
            @endphp

            <tr>
                <td>{{ $day }}</td>

                @if($slot)
                    <td>{{ substr($slot->start_time, 0, 5) }}</td>
                    <td>{{ substr($slot->end_time, 0, 5) }}</td>
                @else
                    <td colspan="2" class="text-muted">
                        Unavailable
                    </td>
                @endif
            </tr>
        @endforeach
    </table>
@endforeach

@endsection