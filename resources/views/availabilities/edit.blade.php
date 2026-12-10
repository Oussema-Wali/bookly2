<h1>Edit Availability</h1>

<form action="{{ route('availabilities.update', $availability->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Provider:</label>
    <select name="provider_id" required>
        @foreach($providers as $provider)
            <option value="{{ $provider->id }}"
                @selected(old('provider_id', $availability->provider_id) == $provider->id)>
                {{ $provider->user->name }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Date:</label>
    <input type="date" name="date"
           value="{{ old('date', $availability->date) }}" required>

    <br><br>

    <label>Start Time:</label>
    <input type="time" name="start_time"
           value="{{ old('start_time', substr($availability->start_time, 0, 5)) }}" required>

    <br><br>

    <label>End Time:</label>
    <input type="time" name="end_time"
           value="{{ old('end_time', substr($availability->end_time, 0, 5)) }}" required>

    <br><br>

    <button type="submit">Update Availability</button>
</form>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach
@endif

<a href="{{ route('availabilities.index') }}">Back</a>