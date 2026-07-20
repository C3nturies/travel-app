<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $heroDestinations = Destination::query()
            ->where('featured', true)
            ->orderByDesc('rating')
            ->take(5)
            ->get();

        $firstHeroDestination = $heroDestinations->first();

        $featuredDestinations = Destination::query()
            ->where('featured', true)
            ->orderByDesc('rating')
            ->take(9)
            ->get();

        // Bitno: sada šaljemo samo prvih 5 popularnih destinacija
        $popularDestinations = Destination::query()
            ->orderByDesc('rating')
            ->paginate(3);

        $experienceDestinations = Destination::query()
            ->whereIn('type', ['Adventure', 'Luxury', 'Nature', 'Beach'])
            ->orderByDesc('rating')
            ->paginate(3, ['*'], 'experience_page');

        return view('home', [
            'heroDestinations' => $heroDestinations,
            'firstHeroDestination' => $firstHeroDestination,
            'featuredDestinations' => $featuredDestinations,
            'popularDestinations' => $popularDestinations,
            'experienceDestinations' => $experienceDestinations,
        ]);
    }

    public function popularDestinations(Request $request)
    {
        $destinations = Destination::query()
            ->orderByDesc('rating')
            ->paginate(3);

        return response()->json($destinations);
    }

    public function experienceDestinations()
    {
        $destinations = Destination::query()
            ->whereIn('type', ['Adventure', 'Luxury', 'Nature', 'Beach'])
            ->orderByDesc('rating')
            ->paginate(3, ['*'], 'experience_page');

        return response()->json($destinations);
    }
}
