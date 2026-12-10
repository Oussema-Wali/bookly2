<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use Illuminate\Http\Request;

class ProviderLocationController extends Controller
{
    public function edit(Provider $provider)
    {
        $this->checkAccess($provider);

        return view('providers.location', compact('provider'));
    }

    public function update(Request $request, Provider $provider)
    {
        $this->checkAccess($provider);

        $data = $request->validate([
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $provider->update($data);

        return back()->with(
            'success',
            'Location updated successfully.'
        );
    }

    private function checkAccess(Provider $provider)
    {
        $user = auth()->user();

        abort_unless(
            $user->role === 'ADMIN' ||
            ($user->role === 'PROVIDER' &&
             $provider->user_id == $user->id),
            403
        );
    }
}