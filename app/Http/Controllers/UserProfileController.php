<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserProfileController extends Controller
{
    public function show(User $user)
    {
        $isOwner = auth()->check() && auth()->id() === $user->id;

        $petsQuery = $user->pets()->with(['tags', 'images'])->latest();
        if (!$isOwner) {
            $petsQuery->where('status', 'available');
        }

        $pets = $petsQuery->paginate(12);

        return view('users.show', [
            'user' => $user,
            'pets' => $pets,
            'isOwner' => $isOwner,
        ]);
    }
}
