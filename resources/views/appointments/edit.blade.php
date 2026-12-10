@extends('layouts.app')

@section('content')

<h1>Edit Appointment</h1>

<form action="{{ route('appointments.update', $appointment) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Client:</label>
    <select name="client_id" class="form-select mb-3" required>
        @foreach($clients as $client)
            <option value="{{ $client->id }}"
                @selected(old('client_id', $appointment->client_id) == $client->id)>
                {{ $client->name }}
            </option>
        @endforeach
    </select>

    <label>Service:</label>
    <select name="service_id" class="form-select mb-3" required>
        @foreach($services as $service)
            <option value="{{ $service->id }}"
                @selected(old('service_id', $appointment->service_id) == $service->id)>
                {{ $service->name }}
            </option>
        @endforeach
    </select>

    <label>Date:</label>
    <input type="date" name="date"
           value="{{ old('date', $appointment->date) }}"
           class="form-control mb-3" required>

    <label>Time:</label>
    <input type="time" name="time"
           value="{{ old('time', substr($appointment->time, 0, 5)) }}"
           class="form-control mb-3" required>

    <label>Status:</label>
    <select name="status" class="form-select mb-3" required>
        @foreach(['PENDING', 'CONFIRMED', 'CANCELLED'] as $status)
            <option value="{{ $status }}"
                @selected(old('status', $appointment->status) == $status)>
                {{ $status }}
            </option>
        @endforeach
    </select>

    <button type="submit" class="btn btn-primary">
        Update Appointment
    </button>

    <a href="{{ route('appointments.index') }}"
       class="btn btn-secondary">
        Back
    </a>
</form>

@endsection