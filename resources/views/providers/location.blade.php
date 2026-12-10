@extends('layouts.app')

@section('content')

<link rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<h1>Business Location</h1>

<p class="text-muted">
    Set the location where customers can find your services.
</p>

<form method="POST"
      action="{{ route('providers.location.update', $provider->id) }}">

    @csrf
    @method('PUT')

    <div class="dashboard-card mb-4">

        @if(auth()->user()->role === 'ADMIN')
            <h2 class="mb-3">{{ $provider->user->name }}</h2>
        @endif

        <div class="row">

            <div class="col-md-6">
                <label>City:</label>

                <input type="text"
                       name="city"
                       value="{{ old('city', $provider->city) }}"
                       class="form-control mb-3"
                       placeholder="e.g. Tunis"
                       required>
            </div>

            <div class="col-md-6">
                <label>Business Address:</label>

                <input type="text"
                       name="address"
                       value="{{ old('address', $provider->address) }}"
                       class="form-control mb-3"
                       placeholder="Street and neighborhood"
                       required>
            </div>

        </div>

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-2 mb-3">

            <h2 class="mb-0">Select Location</h2>

            <button type="button"
                    id="locateBtn"
                    class="btn btn-outline-primary">

                <i class="bi bi-crosshair"></i>
                Use My Location

            </button>

        </div>

        <p class="text-muted">
            Click on the map or drag the marker to your business.
        </p>

        <div id="map"
             style="height: 420px; border-radius: 12px;">
        </div>

        <div class="row mt-3">

            <div class="col-md-6">
                <label>Latitude:</label>

                <input type="number"
                       step="any"
                       name="latitude"
                       id="latitude"
                       value="{{ old('latitude', $provider->latitude) }}"
                       class="form-control mb-3"
                       readonly required>
            </div>

            <div class="col-md-6">
                <label>Longitude:</label>

                <input type="number"
                       step="any"
                       name="longitude"
                       id="longitude"
                       value="{{ old('longitude', $provider->longitude) }}"
                       class="form-control mb-3"
                       readonly required>
            </div>

        </div>

        <button type="submit"
                id="saveLocation"
                class="btn btn-primary">

            <i class="bi bi-check-lg"></i>
            Save Location

        </button>

    </div>

</form>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
</script>

<script>
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const saveButton = document.getElementById('saveLocation');

    const hasLocation =
        latInput.value !== '' && lngInput.value !== '';

    const initialLat = hasLocation
        ? Number(latInput.value) : 36.8065;

    const initialLng = hasLocation
        ? Number(lngInput.value) : 10.1815;

    const map = L.map('map').setView(
        [initialLat, initialLng],
        hasLocation ? 16 : 12
    );

    L.tileLayer(
        'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        }
    ).addTo(map);

    let marker = null;

    saveButton.disabled = !hasLocation;

    function setLocation(lat, lng) {
        if (!marker) {
            marker = L.marker([lat, lng], {
                draggable: true
            }).addTo(map);

            marker.on('dragend', function () {
                const position = marker.getLatLng();

                setLocation(position.lat, position.lng);
            });
        } else {
            marker.setLatLng([lat, lng]);
        }

        latInput.value = lat.toFixed(7);
        lngInput.value = lng.toFixed(7);

        saveButton.disabled = false;
    }

    if (hasLocation) {
        setLocation(initialLat, initialLng);
    }

    map.on('click', function (event) {
        setLocation(
            event.latlng.lat,
            event.latlng.lng
        );
    });

    document.getElementById('locateBtn')
        .addEventListener('click', function () {

            if (!navigator.geolocation) {
                alert('Geolocation is not supported.');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function (position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    setLocation(lat, lng);

                    map.setView([lat, lng], 17);
                },
                function () {
                    alert('Unable to access your location. Select it manually on the map.');
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000
                }
            );
        });
</script>

@endsection