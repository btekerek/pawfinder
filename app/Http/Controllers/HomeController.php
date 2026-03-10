<?php

namespace App\Http\Controllers;

use App\Models\Pet;

class HomeController extends Controller
{
    public function __invoke()
    {
        $featuredPets = Pet::with('tags')
            ->where('status', 'available')
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('featuredPets'));
    }
}