<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\Pet;
use Illuminate\Http\Request;

class AdoptionApplicationController extends Controller
{
    // Show application form
    public function create(Pet $pet)
    {
        // Can't apply for own pet
        if ($pet->user_id === auth()->id()) {
            return back()->with('error', 'You cannot apply to adopt your own pet.');
        }

        // Can't apply if not available
        if ($pet->status !== 'available') {
            return back()->with('error', 'This pet is no longer available for adoption.');
        }

        // Can't apply twice
        $existing = auth()->user()->adoptionApplications()->where('pet_id', $pet->id)->first();
        if ($existing) {
            return back()->with('error', 'You have already applied for this pet.');
        }

        return view('applications.create', compact('pet'));
    }

    // Submit application
    public function store(Request $request, Pet $pet)
    {
        if ($pet->user_id === auth()->id()) {
            abort(403);
        }

        if ($pet->status !== 'available') {
            return back()->with('error', 'This pet is no longer available.');
        }

        $existing = auth()->user()->adoptionApplications()->where('pet_id', $pet->id)->first();
        if ($existing) {
            return back()->with('error', 'You have already applied for this pet.');
        }

        $validated = $request->validate([
            'message'        => 'required|string|min:10|max:2000',
            'phone'          => 'required|string|max:20',
            'address'        => 'required|string|max:500',
            'has_yard'       => 'nullable|boolean',
            'has_other_pets' => 'nullable|boolean',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['pet_id'] = $pet->id;
        $validated['has_yard'] = $request->boolean('has_yard');
        $validated['has_other_pets'] = $request->boolean('has_other_pets');

        AdoptionApplication::create($validated);

        return redirect()->route('pets.show', $pet)->with('success', 'Your application has been submitted!');
    }

    // My applications (as applicant)
    public function my()
    {
        $applications = auth()->user()
            ->adoptionApplications()
            ->with('pet.user')
            ->latest()
            ->paginate(10);

        return view('applications.my', compact('applications'));
    }

    // Applications received for my pets (as pet owner)
    public function received()
    {
        $applications = AdoptionApplication::with(['user', 'pet'])
            ->whereHas('pet', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->latest()
            ->paginate(10);

        return view('applications.received', compact('applications'));
    }

    // Show single application detail
    public function show(AdoptionApplication $application)
    {
        // Only the applicant or the pet owner can view
        if ($application->user_id !== auth()->id() && $application->pet->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        $application->load(['user', 'pet.user']);

        return view('applications.show', compact('application'));
    }

    // Approve/reject (pet owner only)
    public function updateStatus(Request $request, AdoptionApplication $application)
    {
        // Only pet owner or admin
        if ($application->pet->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $application->update(['status' => $request->status]);

        // If approved, set pet to pending
        if ($request->status === 'approved') {
            $application->pet->update(['status' => 'pending']);
        }

        $statusLabel = ucfirst($request->status);
        return back()->with('success', "Application has been {$statusLabel}.");
    }
}