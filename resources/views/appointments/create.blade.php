@extends('layouts.app')

@section('content')

    <h1>Book Appointment</h1>

    <form action="{{ route('appointments.store') }}" method="POST">
        @csrf

        @if(auth()->user()->role === 'ADMIN')
            <label>Client</label>

            <select name="client_id" class="form-select mb-3" required>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>
                        {{ $client->name }}
                    </option>
                @endforeach
            </select>
        @endif

        <label>Service</label>

        <select name="service_id" id="service_id" class="form-select mb-3" required>
            @foreach($services as $service)
                <option value="{{ $service->id }}" @selected(old('service_id', request('service_id')) == $service->id)>
                    {{ $service->name }}
                </option>
            @endforeach
        </select>

        <label>Date</label>

        <input type="date" name="date" id="date" min="{{ now()->toDateString() }}" value="{{ old('date') }}"
            class="form-control mb-3" required>

        <label>Time</label>

        <select name="time" id="time" class="form-select mb-3" required>
            <option value="">Select a date first</option>
        </select>

        <button class="btn btn-primary">
            Book Appointment
        </button>

    </form>

    <script>
        const service = document.getElementById('service_id');
        const date = document.getElementById('date');
        const time = document.getElementById('time');

        async function loadSlots() {
            time.innerHTML = '<option value="">Select a time</option>';

            if (!service.value || !date.value) return;

            const params = new URLSearchParams({
                service_id: service.value,
                date: date.value
            });

            const response = await fetch(
                `/available-slots?${params}`,
                { headers: { Accept: 'application/json' } }
            );

            if (!response.ok) {
                time.innerHTML =
                    '<option value="">Unable to load slots</option>';
                return;
            }

            const slots = await response.json();

            if (slots.length === 0) {
                time.innerHTML =
                    '<option value="">No available slots</option>';
                return;
            }

            slots.forEach(slot => {
                time.add(new Option(slot, slot));
            });
        }

        service.addEventListener('change', loadSlots);
        date.addEventListener('change', loadSlots);

        loadSlots();
    </script>
@endsection