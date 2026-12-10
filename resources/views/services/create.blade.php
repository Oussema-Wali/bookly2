@extends('layouts.app')

@section('content')

<h1>Add Service</h1>

<form action="{{ route('services.store') }}" method="POST">
    @csrf

    @if(auth()->user()->role === 'ADMIN')
        <label>Provider:</label>

        <select name="provider_id"
                class="form-select mb-3" required>

            @foreach($providers as $provider)
                <option value="{{ $provider->id }}"
                    @selected(old('provider_id') == $provider->id)>
                    {{ $provider->user->name }}
                </option>
            @endforeach

        </select>
    @else
        <input type="hidden" name="provider_id"
               value="{{ auth()->user()->provider->id }}">
    @endif

    <label>Service Name:</label>

    <input type="text" name="name"
           value="{{ old('name') }}"
           class="form-control mb-3" required>

    <label>Category:</label>

    <select name="category_id"
            class="form-select mb-3" required>

        <option value="">Select a category</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach

    </select>

    <label>Description:</label>

    <textarea name="description"
              class="form-control mb-3">{{ old('description') }}</textarea>

    <label>Price (DT):</label>

    <input type="number" name="price" step="0.01" min="0"
           value="{{ old('price') }}"
           class="form-control mb-3" required>

    <label>Duration (minutes):</label>

    <input type="number" name="duration" min="1"
           value="{{ old('duration') }}"
           class="form-control mb-3" required>

    <button type="submit" class="btn btn-primary">
        Save Service
    </button>

</form>

@endsection