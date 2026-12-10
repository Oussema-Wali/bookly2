<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProviderProfileController extends Controller
{
    public function show(Provider $provider)
    {
        $provider->load([
            'user',
            'services.category',
            'availabilities',
            'reviews.client'
        ]);

        $provider->loadAvg('reviews', 'rating');
        $provider->loadCount('reviews');

        return view('providers.profile', compact('provider'));
    }

    public function updateImage(Request $request, Provider $provider)
    {
        $this->checkAccess($provider);

        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $oldImage = $provider->image;

        $path = $request->file('image')
            ->store('providers', 'public');

        $provider->update([
            'image' => $path
        ]);

        if ($oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return back()->with(
            'success',
            'Profile picture updated successfully.'
        );
    }

    public function removeImage(Provider $provider)
    {
        $this->checkAccess($provider);

        $oldImage = $provider->image;

        $provider->update([
            'image' => null
        ]);

        if ($oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return back()->with(
            'success',
            'Profile picture removed successfully.'
        );
    }

    private function checkAccess(Provider $provider)
    {
        abort_unless(
            auth()->user()->role === 'ADMIN' ||
            (
                auth()->user()->role === 'PROVIDER' &&
                $provider->user_id == auth()->id()
            ),
            403
        );
    }
}