@extends('layouts.app')

@section('content')

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        #map.selecting-location,
        #map.selecting-location .leaflet-interactive {
            cursor: crosshair !important;
        }

        #map.selecting-location .leaflet-marker-pane,
        #map.selecting-location .leaflet-marker-icon,
        #map.selecting-location .leaflet-popup-pane,
        #map.selecting-location .leaflet-overlay-pane {
            pointer-events: none !important;
        }

        #map.selecting-location .leaflet-overlay-pane * {
            pointer-events: none !important;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h1>Explore Providers</h1>
        <a id="servicesLink" href="{{ route('services.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-list"></i> View Services
        </a>
    </div>

    <p class="text-muted">
        Discover services and providers near your location.
    </p>

    <div class="dashboard-card mb-4">

        <div class="row g-3">

            <div class="col-md-4">

                <label>Search</label>

                <input type="text" id="search" class="form-control" placeholder="Service, provider or city">

            </div>

            <div class="col-md-3">

                <label>Category</label>

                <select id="category" class="form-select">

                    <option value="">All categories</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

            </div>

            <div class="col-md-3">

                <label>Distance</label>

                <select id="radius" class="form-select" disabled>
                    <option value="">Any distance</option>
                    <option value="1">Within 1 km</option>
                    <option value="5">Within 5 km</option>
                    <option value="10">Within 10 km</option>
                    <option value="25">Within 25 km</option>
                    <option value="50">Within 50 km</option>
                </select>

            </div>

            <div class="col-md-2 d-flex align-items-end">

                <button type="button" id="locateBtn" class="btn btn-primary w-100">

                    <i class="bi bi-crosshair"></i>
                    Detect My Location

                </button>

            </div>

        </div>

        <div class="mt-3">

            <label>City or Address</label>

            <input type="text" id="locationFilter" value="{{ request('location') }}" placeholder="Search by city or address"
                class="form-control">

        </div>

        <div class="row g-3 mt-1">

            <div class="col-md-3">
                <label>Minimum Price (DT)</label>

                <input type="number" id="minPrice" min="0" step="0.01" value="{{ request('min_price') }}"
                    class="form-control">
            </div>

            <div class="col-md-3">
                <label>Maximum Price (DT)</label>

                <input type="number" id="maxPrice" min="0" step="0.01" value="{{ request('max_price') }}"
                    class="form-control">
            </div>

            <div class="col-md-3 d-flex align-items-end">

                <button type="button" id="manualLocationBtn" class="btn btn-outline-primary w-100">

                    <i class="bi bi-geo-alt"></i>
                    Choose Location on Map

                </button>

            </div>

            <div class="col-md-3 d-flex align-items-end">

                <button type="button" id="clearLocationBtn" class="btn btn-outline-secondary w-100">

                    Clear Location

                </button>

            </div>

        </div>

        <div class="row g-3 mt-1">
            <div class="col-md-6">
                <label for="minRating">Minimum Rating</label>
                <select id="minRating" class="form-select">
                    <option value="">Any Rating</option>
                    <option value="3">3 stars and above</option>
                    <option value="4">4 stars and above</option>
                    <option value="4.5">4.5 stars and above</option>
                    <option value="5">5 stars</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="sort">Sort By</label>
                <select id="sort" class="form-select">
                    <option value="distance">Nearest First</option>
                    <option value="name">Name</option>
                    <option value="rating">Highest Rated</option>
                    <option value="price_asc">Lowest Service Price First</option>
                    <option value="price_desc">Highest Service Price First</option>
                </select>
            </div>
        </div>

        <div class="mt-3 d-flex justify-content-between align-items-center">
            <span id="locationStatus" class="text-muted">
                Enable your location to search by distance.
            </span>

            <button type="button" id="resetBtn" class="btn btn-outline-secondary btn-sm">
                Reset Filters
            </button>

        </div>

    </div>

    <div class="dashboard-card mb-4">

        <div id="map" style="height: 500px; border-radius: 12px;">
        </div>

    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h2>Providers</h2>

        <span id="resultCount" class="text-muted"></span>

    </div>

    <div id="providerList" class="row g-3"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
    </script>

    <script>
        const providers = {{ Illuminate\Support\Js::from($locations) }};

        const canBook = {{ Illuminate\Support\Js::from(
        auth()->user()->role === 'CUSTOMER'
    ) }};

        const map = L.map('map').setView([36.8065, 10.1815], 11);

        L.tileLayer(
            'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
            {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19
            }
        ).addTo(map);

        const markers = L.layerGroup().addTo(map);

        let userLocation = null;
        let userMarker = null;
        let radiusCircle = null;

        const searchInput = document.getElementById('search');
        const categoryInput = document.getElementById('category');
        const radiusInput = document.getElementById('radius');
        const providerList = document.getElementById('providerList');
        const locationStatus = document.getElementById('locationStatus');

        const minPriceInput = document.getElementById('minPrice');
        const maxPriceInput = document.getElementById('maxPrice');

        const params = new URLSearchParams(window.location.search);

        searchInput.value = params.get('search') || '';
        categoryInput.value = params.get('category_id') || '';

        const minRatingInput = document.getElementById('minRating');
        const sortInput = document.getElementById('sort');
        const servicesLink = document.getElementById('servicesLink');
        const servicesUrl = servicesLink.href;

        minRatingInput.value = params.get('min_rating') || '';
        sortInput.value = params.get('sort') || 'distance';
        if (!sortInput.value) sortInput.value = 'distance';

        const locationFilterInput =
            document.getElementById('locationFilter');

        let locationFilter = locationFilterInput.value;

        locationFilterInput.addEventListener('input', function () {
            locationFilter = this.value.trim();
            updateMap();
        });
        let selectingLocation = false;
        function distanceKm(provider) {
            if (!userLocation) {
                return null;
            }

            return map.distance(
                userLocation,
                [provider.latitude, provider.longitude]
            ) / 1000;
        }

        function getFilteredProviders() {

            const search = searchInput.value.trim().toLowerCase();
            const category = categoryInput.value;
            const radius = Number(radiusInput.value);

            return providers.map(provider => {

                const providerText = [
                    provider.name,
                    provider.specialty,
                    provider.city,
                    provider.address
                ].filter(Boolean).join(' ').toLowerCase();

                const providerMatches = providerText.includes(search);

                const matchesLocation = [
                    provider.city,
                    provider.address
                ].filter(Boolean).join(' ').toLowerCase()
                    .includes(locationFilter.toLowerCase());
                const services = provider.services.filter(service => {

                    const matchesCategory =
                        !category ||
                        String(service.category_id) === category;

                    const matchesSearch =
                        providerMatches ||
                        service.name.toLowerCase().includes(search) ||
                        service.category.toLowerCase().includes(search);

                    const price = Number(service.price);

                    const matchesMinPrice =
                        minPriceInput.value === '' ||
                        price >= Number(minPriceInput.value);

                    const matchesMaxPrice =
                        maxPriceInput.value === '' ||
                        price <= Number(maxPriceInput.value);

                    return matchesCategory &&
                        matchesSearch &&
                        matchesLocation &&
                        matchesMinPrice &&
                        matchesMaxPrice;
                });

                return {
                    ...provider,
                    services,
                    distance: distanceKm(provider)
                };

            }).filter(provider => {

                const matchesRadius =
                    !userLocation ||
                    !radius ||
                    provider.distance <= radius;

                const matchesRating = !minRatingInput.value ||
                    (provider.rating !== null && provider.reviews_count > 0 &&
                        provider.rating >= Number(minRatingInput.value));

                return provider.services.length > 0 && matchesRadius && matchesRating;

            }).sort((a, b) => {

                let difference = 0;
                switch (sortInput.value) {
                    case 'rating':
                        difference = (b.rating ?? 0) - (a.rating ?? 0);
                        break;
                    case 'price_asc':
                        difference = Math.min(...a.services.map(s => Number(s.price))) -
                            Math.min(...b.services.map(s => Number(s.price)));
                        break;
                    case 'price_desc':
                        difference = Math.max(...b.services.map(s => Number(s.price))) -
                            Math.max(...a.services.map(s => Number(s.price)));
                        break;
                    case 'distance':
                        if (userLocation) difference = a.distance - b.distance;
                        break;
                }
                return difference || a.name.localeCompare(b.name);
            });
        }

        function element(tag, text, className = '') {

            const node = document.createElement(tag);

            node.textContent = text ?? '';
            node.className = className;

            return node;
        }

        function createProviderHeader(provider, compact = false) {
            const header = element('div', '', 'd-flex align-items-center gap-2 mb-2');
            const size = compact ? 40 : 56;
            const avatar = provider.image_url
                ? element('img', '', 'rounded-circle flex-shrink-0')
                : element('div', '', 'rounded-circle bg-primary text-white d-flex align-items-center justify-content-center flex-shrink-0');
            avatar.style.width = `${size}px`;
            avatar.style.height = `${size}px`;
            if (provider.image_url) {
                avatar.src = provider.image_url;
                avatar.alt = provider.name;
                avatar.style.objectFit = 'cover';
            } else {
                avatar.appendChild(element('i', '', 'bi bi-person'));
            }
            header.appendChild(avatar);
            const details = element('div', '');
            const name = element('a', provider.name, 'fw-semibold text-decoration-none');
            name.href = provider.profile_url;
            details.appendChild(name);
            const rating = element('div', '', 'small');
            if (provider.rating !== null && provider.reviews_count > 0) {
                const stars = element('span', '', 'text-warning me-1');
                for (let i = 1; i <= 5; i++) {
                    const icon = provider.rating >= i ? 'bi-star-fill' :
                        provider.rating >= i - 0.5 ? 'bi-star-half' : 'bi-star';
                    stars.appendChild(element('i', '', `bi ${icon}`));
                }
                rating.appendChild(stars);
                rating.appendChild(element('span', `${Number(provider.rating).toFixed(1)} (${provider.reviews_count} reviews)`));
            } else {
                rating.appendChild(element('span', 'Not rated yet', 'text-muted'));
            }
            details.appendChild(rating);
            header.appendChild(details);
            return header;
        }

        function createServiceRow(service) {

            const row = element(
                'div', '',
                'border-top pt-2 mt-2'
            );

            row.appendChild(
                element('strong', service.name)
            );

            row.appendChild(
                element(
                    'div',
                    service.category,
                    'text-muted small'
                )
            );

            row.appendChild(
                element(
                    'div',
                    `${Number(service.price).toFixed(2)} DT · ${service.duration} min`,
                    'text-muted mb-2'
                )
            );

            if (canBook) {

                const link = element(
                    'a', 'Book',
                    'btn btn-primary btn-sm'
                );

                link.href = service.booking_url;

                row.appendChild(link);
            }

            return row;
        }

        function createPopup(provider) {

            const popup = element('div', '');

            popup.appendChild(createProviderHeader(provider, true));

            popup.appendChild(
                element('div', provider.specialty)
            );

            popup.appendChild(
                element(
                    'div',
                    [provider.address, provider.city]
                        .filter(Boolean).join(', ')
                )
            );

            if (provider.distance !== null) {

                popup.appendChild(
                    element(
                        'div',
                        `${provider.distance.toFixed(2)} km away`,
                        'text-primary mt-2'
                    )
                );
            }

            provider.services.forEach(service => {
                popup.appendChild(createServiceRow(service));
            });

            return popup;
        }

        function createProviderCard(provider, marker) {

            const column = element(
                'div', '',
                'col-md-6 col-xl-4'
            );

            const card = element(
                'div', '',
                'dashboard-card h-100'
            );

            card.appendChild(createProviderHeader(provider));

            card.appendChild(
                element('p', provider.specialty, 'text-muted')
            );

            card.appendChild(
                element(
                    'div',
                    [provider.address, provider.city]
                        .filter(Boolean).join(', '),
                    'mb-2'
                )
            );

            if (provider.distance !== null) {

                card.appendChild(
                    element(
                        'div',
                        `${provider.distance.toFixed(2)} km away`,
                        'text-primary fw-semibold mb-2'
                    )
                );
            }

            const showButton = element(
                'button',
                'Show on Map',
                'btn btn-outline-primary btn-sm mb-2'
            );

            showButton.type = 'button';

            showButton.addEventListener('click', () => {

                map.setView(
                    [provider.latitude, provider.longitude],
                    16
                );

                marker.openPopup();

                document.getElementById('map').scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            });

            card.appendChild(showButton);

            const profileLink = element(
                'a',
                'View Profile',
                'btn btn-primary btn-sm mb-2 ms-2'
            );

            profileLink.href = provider.profile_url;

            card.appendChild(profileLink);

            provider.services.forEach(service => {
                card.appendChild(createServiceRow(service));
            });

            column.appendChild(card);

            return column;
        }

        function updateMap(fitResults = false) {

            markers.clearLayers();
            providerList.replaceChildren();

            if (radiusCircle) {
                map.removeLayer(radiusCircle);
                radiusCircle = null;
            }

            const listUrl = new URL(servicesUrl);
            const filters = {
                search: searchInput.value.trim(),
                category_id: categoryInput.value,
                location: locationFilterInput.value.trim(),
                min_price: minPriceInput.value,
                max_price: maxPriceInput.value,
                min_rating: minRatingInput.value,
                sort: sortInput.value === 'distance' ? 'name' : sortInput.value
            };
            Object.entries(filters).forEach(([key, value]) => {
                if (value) listUrl.searchParams.set(key, value);
            });
            servicesLink.href = listUrl.toString();

            const filtered = getFilteredProviders();

            document.getElementById('resultCount').textContent =
                `${filtered.length} provider(s) found`;

            const bounds = [];

            filtered.forEach(provider => {

                const position = [
                    provider.latitude,
                    provider.longitude
                ];

                const marker = L.marker(position, { bubblingMouseEvents: true })
                    .bindPopup(createPopup(provider), {
                        maxHeight: 300
                    })
                    .addTo(markers);

                bounds.push(position);

                providerList.appendChild(
                    createProviderCard(provider, marker)
                );
            });

            if (filtered.length === 0) {

                providerList.appendChild(
                    element(
                        'p',
                        'No providers match your filters.',
                        'text-muted text-center py-4'
                    )
                );
            }

            if (userLocation && radiusInput.value) {

                radiusCircle = L.circle(userLocation, {
                    radius: Number(radiusInput.value) * 1000,
                    color: '#4f46e5',
                    fillOpacity: 0.08,
                    interactive: false
                }).addTo(map);
            }

            if (fitResults) {

                if (radiusCircle) {
                    map.fitBounds(radiusCircle.getBounds());
                } else {

                    if (userLocation) {
                        bounds.push(userLocation);
                    }

                    if (bounds.length > 0) {
                        map.fitBounds(bounds, {
                            padding: [30, 30],
                            maxZoom: 15
                        });
                    }
                }
            }
        }
        function setUserLocation(lat, lng) {

            userLocation = [lat, lng];

            if (userMarker) {
                map.removeLayer(userMarker);
            }

            userMarker = L.circleMarker(userLocation, {
                radius: 9,
                bubblingMouseEvents: true,
                color: '#ffffff',
                fillColor: '#2563eb',
                fillOpacity: 1,
                weight: 3
            }).addTo(map)
                .bindPopup('Your location');

            radiusInput.disabled = false;
            radiusInput.value = '5';

            selectingLocation = false;

            map.getContainer().style.cursor = '';
            map.getContainer().classList.remove('selecting-location');
            document.getElementById('manualLocationBtn').classList.remove('active');

            locationStatus.textContent =
                'Location selected. Distance filtering is available.';

            updateMap(true);
        }

        document.getElementById('manualLocationBtn')
            .addEventListener('click', function () {

                selectingLocation = !selectingLocation;
                document.getElementById('manualLocationBtn').classList.toggle('active', selectingLocation);
                map.closePopup();
                map.getContainer().classList.toggle('selecting-location', selectingLocation);

                map.getContainer().style.cursor =
                    selectingLocation ? 'crosshair' : '';

                locationStatus.textContent = selectingLocation
                    ? 'Click anywhere on the map to select your location.'
                    : 'Manual location selection cancelled.';

                if (selectingLocation) {
                    document.getElementById('map').scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            });

        map.on('click', function (event) {

            if (!selectingLocation) {
                return;
            }

            map.closePopup();
            setUserLocation(
                event.latlng.lat,
                event.latlng.lng
            );
        });

        document.getElementById('clearLocationBtn')
            .addEventListener('click', function () {

                userLocation = null;
                selectingLocation = false;

                map.getContainer().style.cursor = '';
                map.getContainer().classList.remove('selecting-location');
                document.getElementById('manualLocationBtn').classList.remove('active');

                if (userMarker) {
                    map.removeLayer(userMarker);
                    userMarker = null;
                }

                radiusInput.value = '';
                radiusInput.disabled = true;

                locationStatus.textContent =
                    'Enable or select your location to search by distance.';

                updateMap(true);
            });

        document.getElementById('locateBtn')
            .addEventListener('click', function () {

                if (!navigator.geolocation) {
                    locationStatus.textContent =
                        'Geolocation is not supported.';
                    return;
                }

                locationStatus.textContent =
                    'Finding your location...';

                navigator.geolocation.getCurrentPosition(

                    position => {

                        setUserLocation(
                            position.coords.latitude,
                            position.coords.longitude
                        );

                    },

                    () => {
                        locationStatus.textContent =
                            'Location unavailable. Use Choose Location on Map to select a point manually.';
                    },

                    {
                        enableHighAccuracy: true,
                        timeout: 10000
                    }
                );
            });

        searchInput.addEventListener('input', () => updateMap());
        categoryInput.addEventListener('change', () => updateMap(true));
        radiusInput.addEventListener('change', () => updateMap(true));

        minPriceInput.addEventListener('input', () => updateMap());

        maxPriceInput.addEventListener('input', () => updateMap());
        minRatingInput.addEventListener('change', () => updateMap(true));
        sortInput.addEventListener('change', () => updateMap());
        document.getElementById('resetBtn')
            .addEventListener('click', () => {

                searchInput.value = '';
                categoryInput.value = '';
                radiusInput.value = '';
                minPriceInput.value = '';
                maxPriceInput.value = '';
                minRatingInput.value = '';
                sortInput.value = 'distance';
                locationFilter = '';
                locationFilterInput.value = '';

                updateMap(true);
            });

        updateMap(true);

    </script>

@endsection