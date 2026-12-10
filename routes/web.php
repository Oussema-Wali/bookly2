<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\ProviderProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProviderLocationController;
use App\Http\Controllers\MapController;
use App\Models\Provider;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::middleware('role:CUSTOMER')->group(function () {

        Route::get('/appointments/{appointment}/review', [ReviewController::class, 'create'])
            ->name('reviews.create');

        Route::post('/appointments/{appointment}/review', [ReviewController::class, 'store'])
            ->name('reviews.store');

        Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])
            ->name('reviews.edit');

        Route::put('/reviews/{review}', [ReviewController::class, 'update'])
            ->name('reviews.update');

        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])
            ->name('reviews.destroy');

    });

    Route::middleware('role:ADMIN')->group(function () {

        Route::resource('providers', ProviderController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);

        Route::resource('users', UserController::class)
            ->only(['index', 'destroy']);

        Route::get(
            '/appointments/{appointment}/edit',
            [AppointmentController::class, 'edit']
        )
            ->name('appointments.edit');

        Route::put(
            '/appointments/{appointment}',
            [AppointmentController::class, 'update']
        )
            ->name('appointments.update');

        Route::delete(
            '/appointments/{appointment}',
            [AppointmentController::class, 'destroy']
        )
            ->name('appointments.destroy');
    });

    Route::middleware('role:ADMIN,PROVIDER')->group(function () {

        Route::get(
            '/providers/{provider}/location',
            [ProviderLocationController::class, 'edit']
        )
            ->name('providers.location.edit');

        Route::put(
            '/providers/{provider}/location',
            [ProviderLocationController::class, 'update']
        )
            ->name('providers.location.update');

        Route::resource('services', ServiceController::class)
            ->except(['show', 'index']);

        Route::resource('availabilities', AvailabilityController::class)
            ->only(['index', 'create', 'store']);

        Route::get(
            '/providers/{provider}/weekly-availability',
            function (Provider $provider) {

                if (auth()->user()->role === 'PROVIDER') {
                    abort_unless(
                        $provider->user_id == auth()->id(),
                        403
                    );
                }

                return $provider->availabilities()
                    ->whereNotNull('day_of_week')
                    ->get(['day_of_week', 'start_time', 'end_time']);
            }
        );

        Route::patch('/appointments/{appointment}/confirm', [AppointmentController::class, 'confirm'])
            ->name('appointments.confirm');

        Route::patch('/appointments/{appointment}/complete', [AppointmentController::class, 'complete'])
            ->name('appointments.complete');
    });

    Route::middleware('role:ADMIN,CUSTOMER')->group(function () {

        Route::get(
            '/appointments/create',
            [AppointmentController::class, 'create']
        )
            ->name('appointments.create');

        Route::post(
            '/appointments',
            [AppointmentController::class, 'store']
        )
            ->name('appointments.store');

        Route::get(
            '/available-slots',
            [AppointmentController::class, 'availableSlots']
        )
            ->name('appointments.slots');
    });

    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');

    Route::get('/providers/{provider}/profile', [ProviderProfileController::class, 'show'])
        ->name('providers.profile');

    Route::middleware('role:ADMIN,PROVIDER')->group(function () {

        Route::post('/providers/{provider}/image', [ProviderProfileController::class, 'updateImage'])
            ->name('providers.image.update');

        Route::delete('/providers/{provider}/image', [ProviderProfileController::class, 'removeImage'])
            ->name('providers.image.destroy');

    });
    Route::get('/map', [MapController::class, 'index'])->name('map.index');

    Route::get('/appointments', [AppointmentController::class, 'index'])
        ->name('appointments.index');

    Route::patch(
        '/appointments/{appointment}/cancel',
        [AppointmentController::class, 'cancel']
    )
        ->name('appointments.cancel');
});