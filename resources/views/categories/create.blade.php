@extends('layouts.app')

@section('content')

<h1>Add Category</h1>

<form action="{{ route('categories.store') }}" method="POST">
    @csrf

    <label>Category Name:</label>

    <input type="text"
           name="name"
           value="{{ old('name') }}"
           maxlength="100"
           class="form-control mb-3"
           required>

    <label>Description:</label>

    <textarea name="description"
              rows="4"
              maxlength="1000"
              class="form-control mb-3">{{ old('description') }}</textarea>

    <button type="submit" class="btn btn-primary">
        Save Category
    </button>

</form>

@endsection