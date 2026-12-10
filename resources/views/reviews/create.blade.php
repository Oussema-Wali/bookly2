@extends('layouts.app')

@section('content')

<h1 class="mb-4">Leave a Review</h1>

<div class="dashboard-card" style="max-width: 700px;">

    <h2>{{ $appointment->service->provider->user->name }}</h2>

    <p class="text-muted">
        {{ $appointment->service->name }}
    </p>

    <form method="POST"
          action="{{ route('reviews.store', $appointment) }}">

        @csrf

        <div class="mb-4">

            <label class="form-label d-block">
                Your Rating
            </label>

            <x-star-rating />

        </div>

        <div class="mb-4">

            <label class="form-label">
                Your Comment
            </label>

            <textarea name="comment"
                      class="form-control"
                      rows="5"
                      maxlength="1000"
                      placeholder="Tell us about your experience...">{{ old('comment') }}</textarea>

        </div>

        <button type="submit" class="btn btn-primary">

            Submit Review

        </button>

        <a href="{{ route('appointments.index') }}"
           class="btn btn-outline-secondary">

            Cancel

        </a>

    </form>

</div>

@endsection