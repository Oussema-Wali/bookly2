<h1>Edit Provider</h1>

<form action="{{ route('providers.update', $provider->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>User:</label>
    <select name="user_id" required>
        @foreach($users as $user)
            <option value="{{ $user->id }}"
                @selected(old('user_id', $provider->user_id) == $user->id)>
                {{ $user->name }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Specialty:</label>
    <input type="text" name="specialty"
           value="{{ old('specialty', $provider->specialty) }}" required>

    <br><br>

    <button type="submit">Update Provider</button>
</form>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach
@endif

<a href="{{ route('providers.index') }}">Back</a>