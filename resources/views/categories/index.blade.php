@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Categories</h1>

    <a href="{{ route('categories.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-lg"></i>
        Add Category
    </a>
</div>

<div class="dashboard-card">
    <div class="table-responsive">

        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Services</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>

                        <td>{{ $category->description ?? '—' }}</td>

                        <td>{{ $category->services_count }}</td>

                        <td>
                            <div class="d-flex gap-2">

                                <a href="{{ route('categories.edit', $category->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                @if($category->services_count === 0)
                                    <form method="POST"
                                          action="{{ route('categories.destroy', $category->id) }}"
                                          onsubmit="return confirm('Delete this category?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Delete
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            No categories found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection