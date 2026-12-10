@extends('layouts.app')

@section('content')

<h1 class="mb-4">Edit Review</h1>

<div class="dashboard-card" style="max-width: 700px;">

    <h2>{{ $review->provider->user->name }}</h2>

    <p class="text-muted">
        {{ $review->appointment->service->name }}
    </p>

    <form method="POST"
          action="{{ route('reviews.update', $review) }}">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label class="form-label d-block">
                Your Rating
            </label>

            <x-star-rating :rating="$review->rating" />

        </div>

        <div class="mb-4">

            <label class="form-label">
                Your Comment
            </label>

            <textarea name="comment"
                      class="form-control"
                      rows="5"
                      maxlength="1000">{{ old('comment', $review->comment) }}</textarea>

        </div>

        <button type="submit" class="btn btn-primary">
            Save Changes
        </button>

        <a href="{{ route('appointments.index') }}"
           class="btn btn-outline-secondary">

            Cancel

        </a>

    </form>

    <form method="POST"
          action="{{ route('reviews.destroy', $review) }}"
          class="mt-3"
          onsubmit="return confirm('Delete your review?')">

        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-outline-danger">
            Delete Review
        </button>

    </form>

</div>

@endsection