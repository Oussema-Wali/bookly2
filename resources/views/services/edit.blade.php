@extends('layouts.app')

@section('content')

<h1>Edit Service</h1>

<form action="{{ route('services.update', $service->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    @if(auth()->user()->role === 'ADMIN')
        <label>Provider:</label>

        <select name="provider_id"
                class="form-select mb-3" required>

            @foreach($providers as $provider)
                <option value="{{ $provider->id }}"
                    @selected(old('provider_id', $service->provider_id) == $provider->id)>
                    {{ $provider->user->name }}
                </option>
            @endforeach

        </select>
    @else
        <input type="hidden" name="provider_id"
               value="{{ auth()->user()->provider->id }}">
    @endif

    <label>Name:</label>

    <input type="text" name="name"
           value="{{ old('name', $service->name) }}"
           class="form-control mb-3" required>

    <label>Category:</label>

    <select name="category_id"
            class="form-select mb-3" required>

        <option value="">Select a category</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $service->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach

    </select>

    <label>Description:</label>

    <textarea name="description"
              class="form-control mb-3">{{ old('description', $service->description) }}</textarea>

    <label>Price (DT):</label>

    <input type="number" name="price" step="0.01" min="0"
           value="{{ old('price', $service->price) }}"
           class="form-control mb-3" required>

    <label>Duration (minutes):</label>

    <input type="number" name="duration" min="1"
           value="{{ old('duration', $service->duration) }}"
           class="form-control mb-3" required>

    <button type="submit" class="btn btn-primary">
        Update Service
    </button>

    <a href="{{ route('services.index') }}"
       class="btn btn-secondary">
        Back
    </a>

</form>

@endsection