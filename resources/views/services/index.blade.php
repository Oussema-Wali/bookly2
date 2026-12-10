@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div class="d-flex align-items-center gap-3 flex-wrap">

        <h1 class="mb-0">Services</h1>

        <a href="{{ route('map.index', request()->only([
            'search',
            'category_id',
            'location',
            'min_price',
            'max_price',
            'min_rating',
            'sort'
        ])) }}"
           class="btn btn-outline-primary">

            <i class="bi bi-map"></i>
            View Map

        </a>

    </div>

    @if(in_array(auth()->user()->role, ['ADMIN', 'PROVIDER']))

        <a href="{{ route('services.create') }}"
           class="btn btn-primary">

            <i class="bi bi-plus-lg"></i>
            Add Service

        </a>

    @endif

</div>

<div class="dashboard-card mb-4">

    <h2 class="mb-3">Find Services</h2>

    <form method="GET" action="{{ route('services.index') }}">

        <div class="row g-3">

            <div class="col-md-4">

                <label class="form-label">Service Name</label>

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search services..."
                       value="{{ request('search') }}">

            </div>

            <div class="col-md-4">

                <label class="form-label">Category</label>

                <select name="category_id" class="form-select">

                    <option value="">All Categories</option>

                    @foreach($categories as $category)

                        <option value="{{ $category->id }}"
                            @selected(request('category_id') == $category->id)>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-4">

                <label class="form-label">Location</label>

                <input type="text"
                       name="location"
                       class="form-control"
                       placeholder="City or address"
                       value="{{ request('location') }}">

            </div>

            <div class="col-md-3">

                <label class="form-label">Minimum Price</label>

                <input type="number"
                       name="min_price"
                       class="form-control"
                       min="0"
                       step="0.01"
                       value="{{ request('min_price') }}">

            </div>

            <div class="col-md-3">

                <label class="form-label">Maximum Price</label>

                <input type="number"
                       name="max_price"
                       class="form-control"
                       min="0"
                       step="0.01"
                       value="{{ request('max_price') }}">

            </div>

            <div class="col-md-3">

                <label class="form-label">Minimum Rating</label>

                <select name="min_rating" class="form-select">

                    <option value="">Any Rating</option>

                    @foreach([3, 4, 4.5, 5] as $rating)

                        <option value="{{ $rating }}"
                            @selected(request('min_rating') == $rating)>

                            {{ $rating }} stars and above

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-3">

                <label class="form-label">Sort By</label>

                <select name="sort" class="form-select">

                    <option value="name"
                        @selected(request('sort', 'name') === 'name')>
                        Name
                    </option>

                    <option value="price_asc"
                        @selected(request('sort') === 'price_asc')>
                        Price: Low to High
                    </option>

                    <option value="price_desc"
                        @selected(request('sort') === 'price_desc')>
                        Price: High to Low
                    </option>

                    <option value="rating"
                        @selected(request('sort') === 'rating')>
                        Highest Rated
                    </option>

                </select>

            </div>

            <div class="col-12 d-flex gap-2">

                <button type="submit" class="btn btn-primary">

                    <i class="bi bi-search"></i>
                    Search

                </button>

                <a href="{{ route('services.index') }}"
                   class="btn btn-outline-secondary">

                    Reset

                </a>

            </div>

        </div>

    </form>

</div>

<p class="text-muted mb-3">
    {{ $services->count() }} service(s) found
</p>

<div class="row g-3">

    @forelse($services as $service)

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

                <div class="border-top border-bottom py-3 mb-3">

                    <a href="{{ route('providers.profile', $service->provider) }}"
                       class="d-flex align-items-center gap-3 text-decoration-none">

                        @if($service->provider->image)

                            <img src="{{ asset('storage/' . $service->provider->image) }}"
                                 alt="Provider picture"
                                 class="rounded-circle"
                                 style="width: 48px; height: 48px; object-fit: cover;">

                        @else

                            <div class="rounded-circle bg-primary text-white
                                        d-flex align-items-center justify-content-center"
                                 style="width: 48px; height: 48px;">

                                <i class="bi bi-person"></i>

                            </div>

                        @endif

                        <div>

                            <strong>
                                {{ $service->provider->user->name }}
                            </strong>

                            <x-provider-rating :provider="$service->provider" />

                        </div>

                    </a>

                </div>

                @if($service->provider->city)

                    <p class="mb-2">

                        <i class="bi bi-geo-alt text-primary"></i>

                        {{ $service->provider->city }}

                    </p>

                @endif

                @if($service->provider->address)

                    <p class="text-muted small mb-2">

                        {{ $service->provider->address }}

                    </p>

                @endif

                <p class="mb-3">

                    <i class="bi bi-clock text-primary"></i>

                    {{ $service->duration }} minutes

                </p>

                <h3 class="text-primary mb-4">

                    {{ number_format($service->price, 2) }} DT

                </h3>

                <div class="mt-auto">

                    @if(auth()->user()->role === 'CUSTOMER')

                        <a href="{{ route('appointments.create', [
                            'service_id' => $service->id
                        ]) }}"
                           class="btn btn-primary w-100">

                            <i class="bi bi-calendar-plus"></i>
                            Book Appointment

                        </a>

                    @else

                        <div class="d-flex gap-2">

                            <a href="{{ route('services.edit', $service) }}"
                               class="btn btn-primary flex-grow-1">

                                Edit

                            </a>

                            <form method="POST"
                                  action="{{ route('services.destroy', $service) }}"
                                  onsubmit="return confirm('Delete this service?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-outline-danger">

                                    Delete

                                </button>

                            </form>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">

            <div class="dashboard-card text-center py-5">

                <i class="bi bi-search fs-1 text-muted"></i>

                <h2 class="mt-3">No Services Found</h2>

                <p class="text-muted">
                    Try changing your search filters.
                </p>

                <a href="{{ route('services.index') }}"
                   class="btn btn-outline-primary">

                    Reset Filters

                </a>

            </div>

        </div>

    @endforelse

</div>

@endsection