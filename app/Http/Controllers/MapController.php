<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use App\Models\Category;

class MapController extends Controller
{
    public function index()
    {
        $providers = Provider::with([
            'user',
            'services.category'
        ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereHas('services')
            ->get();

        $locations = $providers->map(function ($provider) {

            return [
                'id' => $provider->id,

                'profile_url' => route('providers.profile', $provider),

                'name' => $provider->user->name,
                'specialty' => $provider->specialty,
                'city' => $provider->city,
                'address' => $provider->address,

                'image_url' => $provider->image
                    ? asset('storage/' . $provider->image)
                    : null,

                'rating' => $provider->reviews_avg_rating !== null
                    ? (float) $provider->reviews_avg_rating
                    : null,

                'reviews_count' => $provider->reviews_count,

                'latitude' => (float) $provider->latitude,
                'longitude' => (float) $provider->longitude,

                'services' => $provider->services->map(function ($service) {

                    return [
                        'id' => $service->id,
                        'name' => $service->name,
                        'category_id' => $service->category_id,
                        'category' => $service->category->name ?? 'Uncategorized',
                        'price' => $service->price,
                        'duration' => $service->duration,

                        'booking_url' => route('appointments.create', [
                            'service_id' => $service->id
                        ]),
                    ];

                })->values(),
            ];

        })->values();

        $categories = Category::orderBy('name')->get();

        return view('map.index', compact('locations', 'categories'));
    }
}