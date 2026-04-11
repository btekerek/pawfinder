<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount(['pets', 'adoptionApplications']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->loadCount(['pets', 'adoptionApplications', 'favorites']);
        $pets = $user->pets()->with('tags')->latest()->get();
        $applications = $user->adoptionApplications()->with('pet')->latest()->get();

        return view('admin.users.show', compact('user', 'pets', 'applications'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'phone'    => 'nullable|string|max:30',
            'bio'      => 'nullable|string|max:1000',
            'password' => 'nullable|string|min:8',
            'is_admin' => 'nullable|boolean',
            'is_suspended' => 'nullable|boolean',
        ]);

        $validated['is_admin'] = $request->boolean('is_admin');

        // Handle password update
        if ($request->filled('password')) {
            $validated['password'] = bcrypt($request->password);
        } else {
            unset($validated['password']);
        }

        // Handle suspension
        if ($request->boolean('is_suspended')) {
            if (!$user->isSuspended()) {
                $validated['suspended_at'] = now();
            }
        } else {
            $validated['suspended_at'] = null;
        }

        unset($validated['is_suspended']);

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', "{$user->name} has been updated.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', "{$name} has been deleted.");
    }
}
