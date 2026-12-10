@extends('layouts.app')

@section('content')

@php
    $days = [
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
        7 => 'Sunday'
    ];

    $canEdit = auth()->user()->role === 'ADMIN' ||
        (
            auth()->user()->role === 'PROVIDER' &&
            auth()->id() == $provider->user_id
        );
@endphp

<div class="dashboard-card mb-4">

    <div class="d-flex align-items-center gap-4 flex-wrap">

        @if($provider->image)

            <img src="{{ asset('storage/' . $provider->image) }}"
                 alt="Profile picture"
                 class="rounded-circle"
                 style="width: 110px; height: 110px; object-fit: cover;">

        @else

            <div class="rounded-circle bg-primary text-white
                        d-flex align-items-center justify-content-center"
                 style="width: 110px; height: 110px; font-size: 42px;">

                <i class="bi bi-person"></i>

            </div>

        @endif

        <div class="flex-grow-1">

            <h1 class="mb-1">
                {{ $provider->user->name }}
            </h1>

            <p class="text-muted mb-2">
                {{ $provider->specialty }}
            </p>

            @if($provider->city)
                <span>
                    <i class="bi bi-geo-alt"></i>
                    {{ $provider->city }}
                </span>
            @endif

        </div>

        @if($canEdit)

            <button type="button"
                    class="btn btn-outline-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#imageModal">

                <i class="bi bi-camera"></i>
                Change Picture

            </button>

        @endif

    </div>

</div>

@if($canEdit)

    <div class="modal fade" id="imageModal" tabindex="-1"
         aria-labelledby="imageModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title" id="imageModalLabel">
                        Profile Picture
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <form method="POST"
                          action="{{ route('providers.image.update', $provider) }}"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="text-center mb-3">

                            <img id="imagePreview"
                                 src="{{ $provider->image
                                     ? asset('storage/' . $provider->image)
                                     : '' }}"
                                 alt="Image preview"
                                 class="rounded-circle {{ $provider->image ? '' : 'd-none' }}"
                                 style="width: 150px; height: 150px; object-fit: cover;">

                        </div>

                        <label class="form-label">
                            Choose an image
                        </label>

                        <input type="file"
                               name="image"
                               id="imageInput"
                               class="form-control"
                               accept="image/jpeg,image/png,image/webp"
                               required>

                        <small class="text-muted">
                            JPG, PNG or WEBP. Maximum 2 MB.
                        </small>

                        <button type="submit"
                                class="btn btn-primary w-100 mt-3">

                            Save Picture

                        </button>

                    </form>

                    @if($provider->image)

                        <form method="POST"
                              action="{{ route('providers.image.destroy', $provider) }}"
                              class="mt-2"
                              onsubmit="return confirm('Remove your profile picture?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-outline-danger w-100">

                                Remove Picture

                            </button>

                        </form>

                    @endif

                </div>

            </div>

        </div>

    </div>

@endif

<div class="row g-4 mb-4">

    <div class="col-lg-6">

        <div class="dashboard-card h-100">

            <h2 class="mb-4">Provider Information</h2>

            <p>
                <strong>Specialty:</strong>
                {{ $provider->specialty }}
            </p>

            <p>
                <strong>City:</strong>
                {{ $provider->city ?? 'Not specified' }}
            </p>

            <p>
                <strong>Address:</strong>
                {{ $provider->address ?? 'Not specified' }}
            </p>

            <p>
                <strong>Services:</strong>
                {{ $provider->services->count() }}
            </p>

            @if($provider->latitude !== null && $provider->longitude !== null)

                <a href="https://www.google.com/maps/search/?api=1&query={{ $provider->latitude }},{{ $provider->longitude }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-outline-primary">

                    <i class="bi bi-geo-alt"></i>
                    Open Location

                </a>

            @endif

        </div>

    </div>

    <div class="col-lg-6">

        <div class="dashboard-card h-100">

            <h2 class="mb-4">Opening Hours</h2>

            @foreach($days as $number => $day)

                @php
                    $availability = $provider->availabilities
                        ->firstWhere('day_of_week', $number);
                @endphp

                <div class="d-flex justify-content-between border-bottom py-2">

                    <strong>{{ $day }}</strong>

                    @if($availability)

                        <span class="text-success">
                            {{ substr($availability->start_time, 0, 5) }}
                            -
                            {{ substr($availability->end_time, 0, 5) }}
                        </span>

                    @else

                        <span class="text-muted">Closed</span>

                    @endif

                </div>

            @endforeach

        </div>

    </div>

</div>

<x-provider-reviews :provider="$provider" />

<h2 class="mb-3">Available Services</h2>

<div class="row g-3 mb-4">

    @forelse($provider->services as $service)

        <div class="col-md-6 col-xl-4">

            <div class="dashboard-card h-100 d-flex flex-column">

                <div class="mb-3">

                    <span class="badge bg-primary">
                        {{ $service->category->name ?? 'Uncategorized' }}
                    </span>

                </div>

                <h2>{{ $service->name }}</h2>

                <p class="text-muted">
                    {{ $service->description }}
                </p>

                <p>
                    <i class="bi bi-clock"></i>
                    {{ $service->duration }} minutes
                </p>

                <h3 class="text-primary">
                    {{ number_format($service->price, 2) }} DT
                </h3>

                @if(auth()->user()->role === 'CUSTOMER')

                    <a href="{{ route('appointments.create', [
                        'service_id' => $service->id
                    ]) }}"
                       class="btn btn-primary mt-auto">

                        Book Appointment

                    </a>

                @endif

            </div>

        </div>

    @empty

        <p class="text-muted">
            This provider has no services yet.
        </p>

    @endforelse

</div>

<a href="{{ route('services.index') }}"
   class="btn btn-outline-secondary">

    <i class="bi bi-arrow-left"></i>
    Back to Services

</a>

@if($canEdit)

<script>
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');

    let previewUrl = null;

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            return;
        }

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = URL.createObjectURL(file);

        imagePreview.src = previewUrl;
        imagePreview.classList.remove('d-none');
    });
</script>

@endif

@endsection