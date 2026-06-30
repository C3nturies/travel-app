<?php

use App\Http\Controllers\BookingController;
use App\Models\Destination;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    
    $heroDestinations = Destination::query()
    ->where('featured', true)
    ->orderByDesc('rating')
    ->take(5)
    ->get();
    
    $firstHeroDestination = $heroDestinations->first();
    
    $featuredDestinations = Destination::query()
        ->where('featured', true)
        ->orderByDesc('rating')
        ->take(6)
        ->get();

    $popularDestinations = Destination::query()
        ->orderByDesc('rating')
        ->take(12)
        ->get();

    $experienceDestinations = Destination::query()
        ->whereIn('type', ['Adventure', 'Luxury', 'Nature', 'Beach'])
        ->orderByDesc('rating')
        ->take(8)
        ->get();

    return view('home', [
        'heroDestinations' => $heroDestinations,
        'firstHeroDestination' => $firstHeroDestination,
        'featuredDestinations' => $featuredDestinations,
        'popularDestinations' => $popularDestinations,
        'experienceDestinations' => $experienceDestinations,
    ]);
});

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