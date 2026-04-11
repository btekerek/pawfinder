<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdoptionApplication;
use App\Models\Message;
use App\Models\Pet;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        $adminId = auth()->id();

        $stats = [
            'users' => User::count(),
            'pets' => Pet::count(),
            'applications' => AdoptionApplication::count(),
            'pending' => AdoptionApplication::where('status', 'pending')->count(),
            'unread_messages' => Message::where('sender_id', '!=', $adminId)
                ->whereNull('read_at')
                ->whereHas('conversation', fn($q) => $q
                    ->where('user1_id', $adminId)
                    ->orWhere('user2_id', $adminId)
                )
                ->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentPets = Pet::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentPets'));
    }
}