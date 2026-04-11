<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();
        $greeting = request()->session()->pull('auth_greeting', 'welcome_back');

        $stats = [
            'pets' => $user->pets()->count(),
            'applications' => $user->adoptionApplications()->count(),
            'favorites' => $user->favorites()->count(),
            'received_applications' => $user->pets()
                ->withCount('adoptionApplications')
                ->get()
                ->sum('adoption_applications_count'),
        ];

        $recentPets = $user->pets()->with(['tags', 'images'])->latest()->take(3)->get();

        $pendingApplications = $user->pets()
            ->with(['adoptionApplications' => function ($q) {
                $q->where('status', 'pending')->with('user');
            }])
            ->has('adoptionApplications')
            ->get()
            ->pluck('adoptionApplications')
            ->flatten()
            ->take(5);

        return view('dashboard', compact('stats', 'recentPets', 'pendingApplications', 'greeting'));
    }
}