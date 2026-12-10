@extends('layouts.app')

@section('content')

<h1>Weekly Availability</h1>

<form method="POST" action="{{ route('availabilities.store') }}">
    @csrf

    @if(auth()->user()->role === 'ADMIN')

        <label>Provider:</label>

        <select name="provider_id" id="provider"
                class="form-select mb-3" required>
            @foreach($providers as $provider)
                <option value="{{ $provider->id }}"
                    @selected(old('provider_id', request('provider_id')) == $provider->id)>
                    {{ $provider->user->name }}
                </option>
            @endforeach
        </select>

    @else

        <input type="hidden"
               name="provider_id"
               id="provider"
               value="{{ auth()->user()->provider->id }}">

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

    <table class="table table-bordered table-striped">
        <tr>
            <th>Day</th>
            <th>Available</th>
            <th>Start</th>
            <th>End</th>
        </tr>

        @foreach($days as $number => $day)
            <tr>
                <td>{{ $day }}</td>

                <td>
                    <input type="checkbox"
                           name="days[{{ $number }}][enabled]"
                           value="1"
                           id="day{{ $number }}"
                           class="form-check-input">
                </td>

                <td>
                    <input type="time"
                           name="days[{{ $number }}][start]"
                           value="09:00"
                           class="form-control">
                </td>

                <td>
                    <input type="time"
                           name="days[{{ $number }}][end]"
                           value="17:00"
                           class="form-control">
                </td>
            </tr>
        @endforeach
    </table>

    <button type="submit" class="btn btn-primary">
        Save Weekly Schedule
    </button>

</form>

<script>
    const providerSelect = document.getElementById('provider');

    async function loadSchedule() {
        if (!providerSelect.value) return;

        const response = await fetch(
            `/providers/${providerSelect.value}/weekly-availability`
        );

        if (!response.ok) return;

        const schedule = await response.json();

        for (let day = 1; day <= 7; day++) {
            const checkbox = document.getElementById(`day${day}`);
            const start = document.querySelector(
                `[name="days[${day}][start]"]`
            );
            const end = document.querySelector(
                `[name="days[${day}][end]"]`
            );

            checkbox.checked = false;
            start.value = '09:00';
            end.value = '17:00';
        }

        schedule.forEach(slot => {
            const day = slot.day_of_week;

            document.getElementById(`day${day}`).checked = true;

            document.querySelector(
                `[name="days[${day}][start]"]`
            ).value = slot.start_time.substring(0, 5);

            document.querySelector(
                `[name="days[${day}][end]"]`
            ).value = slot.end_time.substring(0, 5);
        });
    }

    providerSelect.addEventListener('change', loadSchedule);

    if (providerSelect.value) {
        loadSchedule();
    }
</script>

@endsection