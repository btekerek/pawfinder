<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PetController extends Controller
{
    // Public: browse all pets
    public function index(Request $request)
    {
        $query = Pet::with('tags')->where('status', '!=', 'adopted');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('breed', 'like', "%{$search}%");
            });
        }

        if ($request->filled('species')) {
            $query->where('species', $request->species);
        }

        if ($request->filled('size')) {
            $query->where('size', $request->size);
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        $pets = $query->latest()->paginate(12)->withQueryString();

        return view('pets.index', compact('pets'));
    }

    // Public: show single pet
    public function show(Pet $pet)
    {
        $pet->load(['tags', 'user', 'adoptionApplications']);

        $relatedPets = Pet::with('tags')
            ->where('id', '!=', $pet->id)
            ->where('species', $pet->species)
            ->where('status', 'available')
            ->take(3)
            ->get();

        $isFavorited = false;
        $hasApplied = false;

        if (auth()->check()) {
            $isFavorited = auth()->user()->favorites()->where('pet_id', $pet->id)->exists();
            $hasApplied = auth()->user()->adoptionApplications()->where('pet_id', $pet->id)->exists();
        }

        return view('pets.show', compact('pet', 'relatedPets', 'isFavorited', 'hasApplied'));
    }

    // Auth: show own pets
    public function my(Request $request)
    {
        $query = auth()->user()->pets()->with('tags');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pets = $query->latest()->paginate(12)->withQueryString();

        return view('pets.my', compact('pets'));
    }

    // Auth: create form
    public function create()
    {
        $tags = Tag::orderBy('name')->get();
        return view('pets.create', compact('tags'));
    }

    // Auth: store new pet
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'species'        => 'required|in:dog,cat,rabbit,bird,reptile,other',
            'breed'          => 'nullable|string|max:255',
            'age'            => 'nullable|integer|min:0|max:30',
            'birth_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1990-01-01', 'before_or_equal:today'],
            'gender'         => 'required|in:male,female',
            'size'           => 'required|in:small,medium,large,extra_large',
            'color'          => 'nullable|string|max:255',
            'weight'         => 'nullable|numeric|min:0|max:200',
            'description'    => 'required|string|min:10|max:2000',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_vaccinated'  => 'nullable|boolean',
            'is_neutered'    => 'nullable|boolean',
            'location'       => 'nullable|string|max:255',
            'tags'           => 'nullable|array',
            'tags.*'         => 'exists:tags,id',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['is_vaccinated'] = $request->boolean('is_vaccinated');
        $validated['is_neutered'] = $request->boolean('is_neutered');

        if ($request->hasFile('image')) {
            $validated['image_url'] = $request->file('image')->store('pets', 'public');
        }

        unset($validated['image'], $validated['tags']);

        $pet = Pet::create($validated);

        if ($request->has('tags')) {
            $pet->tags()->attach($request->tags);
        }

        return redirect()->route('pets.my')->with('success', "{$pet->name} has been listed for adoption!");
    }

    // Auth: edit form
    public function edit(Pet $pet)
    {
        if ($pet->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        $tags = Tag::orderBy('name')->get();
        $selectedTags = $pet->tags->pluck('id')->toArray();

        return view('pets.edit', compact('pet', 'tags', 'selectedTags'));
    }

    // Auth: update pet
    public function update(Request $request, Pet $pet)
    {
        if ($pet->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'species'        => 'required|in:dog,cat,rabbit,bird,reptile,other',
            'breed'          => 'nullable|string|max:255',
            'age'            => 'nullable|integer|min:0|max:30',
            'birth_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1990-01-01', 'before_or_equal:today'],
            'gender'         => 'required|in:male,female',
            'size'           => 'required|in:small,medium,large,extra_large',
            'color'          => 'nullable|string|max:255',
            'weight'         => 'nullable|numeric|min:0|max:200',
            'description'    => 'required|string|min:10|max:2000',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_vaccinated'  => 'nullable|boolean',
            'is_neutered'    => 'nullable|boolean',
            'status'         => 'required|in:available,pending,adopted',
            'location'       => 'nullable|string|max:255',
            'tags'           => 'nullable|array',
            'tags.*'         => 'exists:tags,id',
        ]);

        $validated['is_vaccinated'] = $request->boolean('is_vaccinated');
        $validated['is_neutered'] = $request->boolean('is_neutered');

        if ($request->hasFile('image')) {
            // Delete old image
            if ($pet->image_url) {
                Storage::disk('public')->delete($pet->image_url);
            }
            $validated['image_url'] = $request->file('image')->store('pets', 'public');
        }

        unset($validated['image'], $validated['tags']);

        $pet->update($validated);
        $pet->tags()->sync($request->tags ?? []);

        return redirect()->route('pets.my')->with('success', "{$pet->name} has been updated!");
    }

    // Auth: delete pet
    public function destroy(Pet $pet)
    {
        if ($pet->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        if ($pet->image_url) {
            Storage::disk('public')->delete($pet->image_url);
        }

        $name = $pet->name;
        $pet->delete();

        return redirect()->route('pets.my')->with('success', "{$name} has been removed.");
    }
}
