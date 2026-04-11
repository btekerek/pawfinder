<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdoptionApplication;
use App\Models\ContactInquiry;
use App\Models\Pet;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'users' => User::count(),
            'pets' => Pet::count(),
            'applications' => AdoptionApplication::count(),
            'pending' => AdoptionApplication::where('status', 'pending')->count(),
            'unread_messages' => ContactInquiry::whereNull('read_at')->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentPets = Pet::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentPets'));
    }
}