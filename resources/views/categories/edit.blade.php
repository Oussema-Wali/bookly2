@extends('layouts.app')

@section('content')

<h1>Edit Category</h1>

<form action="{{ route('categories.update', $category->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <label>Category Name:</label>

    <input type="text"
           name="name"
           value="{{ old('name', $category->name) }}"
           maxlength="100"
           class="form-control mb-3"
           required>

    <label>Description:</label>

    <textarea name="description"
              rows="4"
              maxlength="1000"
              class="form-control mb-3">{{ old('description', $category->description) }}</textarea>

    <button type="submit" class="btn btn-primary">
        Update Category
    </button>

</form>

@endsection