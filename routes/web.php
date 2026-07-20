<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Models\Destination;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/ajax/popular-destinations', [HomeController::class, 'popularDestinations'])
    ->name('ajax.popular-destinations');

Route::get('/ajax/experience-destinations', [HomeController::class, 'experienceDestinations'])
    ->name('ajax.experience-destinations');

Route::get('/destinations', function () {
    $destinations = Destination::query()
        ->orderByDesc('rating')
        ->get();

    return view('destinations', [
        'destinations' => $destinations
    ]);
});

Route::get('/destinations/{slug}', function ($slug) {
    $destination = Destination::query()
        ->with([
            'images' => function ($query) {
                $query->orderBy('sort_order');
            },
            'reviews'
        ])
        ->where('slug', $slug)
        ->firstOrFail();

    return view('destination-details', [
        'destination' => $destination
    ]);
});

Route::get('/booking/{slug?}', function ($slug = null) {
    $destinations = Destination::query()
        ->orderBy('title')
        ->get(['id', 'title', 'slug', 'price']);

    return view('booking', [
        'slug' => $slug,
        'destinations' => $destinations,
    ]);
});


Route::post('/bookings', [BookingController::class, 'store'])
    ->name('bookings.store');

Route::get('/bookings', function () {
    return redirect('/booking');
});