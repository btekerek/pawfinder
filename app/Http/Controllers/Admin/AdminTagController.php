<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class AdminTagController extends Controller
{
    public function index()
    {
        $tags = Tag::withCount('pets')->orderBy('name')->get();
        return view('admin.tags.index', compact('tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:tags,name',
        ]);

        Tag::create($validated);

        return back()->with('success', "Tag \"{$validated['name']}\" created.");
    }

    public function update(Request $request, Tag $tag)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:tags,name,' . $tag->id,
        ]);

        $tag->update($validated);

        return back()->with('success', "Tag updated to \"{$tag->name}\".");
    }

    public function destroy(Tag $tag)
    {
        $name = $tag->name;
        $tag->pets()->detach();
        $tag->delete();

        return back()->with('success', "Tag \"{$name}\" deleted.");
    }
}