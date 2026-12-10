@extends('layouts.app')

@section('content')

    <h1>Providers</h1>

    <a href="{{ route('providers.create') }}" class="btn btn-primary mb-3">
        Add Provider
    </a>

    <ul class="list-group">
        @forelse($providers as $provider)
            <li class="list-group-item">
                {{ $provider->user->name }} -
                {{ $provider->specialty }}

                <a href="{{ route('providers.location.edit', $provider->id) }}" class="btn btn-outline-primary btn-sm">

                    <i class="bi bi-geo-alt"></i>
                    Location

                </a>

                <a href="{{ route('providers.edit', $provider->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('providers.destroy', $provider->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm">
                        Delete
                    </button>
                </form>
            </li>
        @empty
            <li class="list-group-item">No providers available.</li>
        @endforelse
    </ul>

@endsection