<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPetController extends Controller
{
    public function index(Request $request)
    {
        $query = Pet::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('breed', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pets = $query->latest()->paginate(15)->withQueryString();

        return view('admin.pets.index', compact('pets'));
    }

    public function destroy(Pet $pet)
    {
        if ($pet->image_url) {
            Storage::disk('public')->delete($pet->image_url);
        }

        $name = $pet->name;
        $pet->delete();

        return redirect()->route('admin.pets.index')->with('success', "{$name} has been deleted.");
    }
}