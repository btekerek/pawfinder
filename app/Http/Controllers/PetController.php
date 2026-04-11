<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\PetImage;
use App\Models\Tag;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PetController extends Controller
{
    // Public: browse all pets
    public function index(Request $request)
    {
        $query = Pet::with(['tags', 'images'])->where('status', '!=', 'adopted');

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
        $pet->load(['tags', 'user', 'adoptionApplications', 'images']);

        $relatedPets = Pet::with(['tags', 'images'])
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
        $query = auth()->user()->pets()->with(['tags', 'images']);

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
            'breed'          => 'required|string|max:255',
            'birth_date'     => ['required', 'date_format:Y-m-d', 'after_or_equal:1990-01-01', 'before_or_equal:today'],
            'gender'         => 'required|in:male,female',
            'size'           => 'required|in:small,medium,large,extra_large',
            'color'          => 'nullable|string|max:255',
            'weight'         => 'nullable|numeric|min:0|max:200',
            'description'    => 'required|string|min:10|max:2000',
            'images'         => 'required|array|min:1',
            'images.*'       => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
            'is_vaccinated'  => 'nullable|boolean',
            'is_neutered'    => 'nullable|boolean',
            'location'       => 'nullable|string|max:255',
            'tags'           => 'nullable|array',
            'tags.*'         => 'exists:tags,id',
        ]);

        $validated['is_vaccinated'] = $request->boolean('is_vaccinated');
        $validated['is_neutered'] = $request->boolean('is_neutered');
        $validated['age'] = Carbon::parse($validated['birth_date'])->age;
        $validated['user_id'] = auth()->id();

        unset($validated['images'], $validated['tags']);

        $pet = Pet::create($validated);

        foreach ($request->file('images', []) as $index => $image) {
            $path = $image->store('pets', 'public');
            $this->generateStorageThumbnail($path);

            $pet->images()->create([
                'path' => $path,
                'sort_order' => $index + 1,
            ]);
        }

        $pet->update(['image_url' => $pet->images()->value('path')]);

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

        $this->ensureLegacyPrimaryImageRow($pet);
        $pet->load('images');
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

        $this->ensureLegacyPrimaryImageRow($pet);

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'species'        => 'required|in:dog,cat,rabbit,bird,reptile,other',
            'breed'          => 'required|string|max:255',
            'birth_date'     => ['required', 'date_format:Y-m-d', 'after_or_equal:1990-01-01', 'before_or_equal:today'],
            'gender'         => 'required|in:male,female',
            'size'           => 'required|in:small,medium,large,extra_large',
            'color'          => 'nullable|string|max:255',
            'weight'         => 'nullable|numeric|min:0|max:200',
            'description'    => 'required|string|min:10|max:2000',
            'images'              => 'nullable|array',
            'images.*'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'replace_images'      => 'nullable|array',
            'replace_images.*'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'replace_image_ids'   => 'nullable|array',
            'replace_image_ids.*' => 'integer',
            'delete_image_ids.*'  => 'integer',
            'image_orders'        => 'nullable|array',
            'is_vaccinated'  => 'nullable|boolean',
            'is_neutered'    => 'nullable|boolean',
            'status'         => 'required|in:available,pending,adopted',
            'location'       => 'nullable|string|max:255',
            'tags'           => 'nullable|array',
            'tags.*'         => 'exists:tags,id',
        ]);

        $validated['is_vaccinated'] = $request->boolean('is_vaccinated');
        $validated['is_neutered'] = $request->boolean('is_neutered');
        $validated['age'] = Carbon::parse($validated['birth_date'])->age;

        $existingIds = $pet->images()->pluck('id');

        $explicitDeleteIds = collect($request->input('delete_image_ids', []))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values();

        // If an existing image card was removed from the UI, its order input is absent.
        // Treat missing existing IDs as deletes as a server-side safety net.
        $submittedOrderIds = collect(array_keys($request->input('image_orders', [])))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique();

        $implicitDeleteIds = $existingIds->diff($submittedOrderIds)->values();

        $validDeleteIds = $explicitDeleteIds
            ->merge($implicitDeleteIds)
            ->unique()
            ->intersect($existingIds)
            ->values();

        $newUploads = $request->file('images', []);
        $remainingCount = $existingIds->count() - $validDeleteIds->count() + count($newUploads);
        if ($remainingCount < 1) {
            throw ValidationException::withMessages([
                'images' => 'At least one image is required.',
            ]);
        }

        if ($validDeleteIds->isNotEmpty()) {
            $pet->images()
                ->whereIn('id', $validDeleteIds)
                ->get()
                ->each(function (PetImage $image): void {
                    $this->deleteImageAssets($image->path);
                });

            $pet->images()->whereIn('id', $validDeleteIds)->delete();
        }

        $orderInputs = collect($request->input('image_orders', []));
        $orderMap = $pet->images()->get()->mapWithKeys(function (PetImage $image) use ($orderInputs) {
            $rawOrder = (int) ($orderInputs[$image->id] ?? $image->sort_order);
            return [$image->id => $rawOrder > 0 ? $rawOrder : 9999];
        });

        $sortedIds = $orderMap->sort()->keys()->values();
        foreach ($sortedIds as $index => $imageId) {
            $pet->images()->where('id', $imageId)->update(['sort_order' => $index + 1]);
        }

        $nextOrder = (int) ($pet->images()->max('sort_order') ?? 0) + 1;
        foreach ($newUploads as $image) {
            $path = $image->store('pets', 'public');
            $this->generateStorageThumbnail($path);

            $pet->images()->create([
                'path' => $path,
                'sort_order' => $nextOrder,
            ]);
            $nextOrder++;
        }

        $this->normalizeImageOrder($pet);

        // Handle crop replacements for existing images
        $replaceIds   = $request->input('replace_image_ids', []);
        $replaceFiles = $request->file('replace_images', []);
        foreach ($replaceFiles as $i => $file) {
            $existingId = (int) ($replaceIds[$i] ?? 0);
            if (!$existingId) continue;
            $existingImage = $pet->images()->find($existingId);
            if (!$existingImage) continue;
            $this->deleteImageAssets($existingImage->path);
            $newPath = $file->store('pets', 'public');
            $this->generateStorageThumbnail($newPath);
            $existingImage->update(['path' => $newPath]);
        }

        $validated['image_url'] = $pet->images()->orderBy('sort_order')->value('path');

        unset($validated['images'], $validated['replace_images'], $validated['replace_image_ids'], $validated['delete_image_ids'], $validated['image_orders'], $validated['tags']);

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

        $this->deleteImageAssets($pet->image_url);

        $pet->images->each(function (PetImage $image): void {
            $this->deleteImageAssets($image->path);
        });

        $name = $pet->name;
        $pet->delete();

        return redirect()->route('pets.my')->with('success', "{$name} has been removed.");
    }

    private function deleteImageAssets(?string $imageUrl): void
    {
        if (!$imageUrl) {
            return;
        }

        if (str_starts_with($imageUrl, 'pets/')) {
            Storage::disk('public')->delete($imageUrl);
            $thumbPath = 'pets/thumbs/' . pathinfo($imageUrl, PATHINFO_FILENAME) . '.webp';
            Storage::disk('public')->delete($thumbPath);
            return;
        }

        $legacyThumb = public_path('images/thumbs/' . pathinfo($imageUrl, PATHINFO_FILENAME) . '.webp');
        if (File::exists($legacyThumb)) {
            File::delete($legacyThumb);
        }
    }

    private function generateStorageThumbnail(string $imagePath): void
    {
        $sourcePath = Storage::disk('public')->path($imagePath);
        if (!is_file($sourcePath)) {
            return;
        }

        $thumbDir = Storage::disk('public')->path('pets/thumbs');
        if (!is_dir($thumbDir)) {
            mkdir($thumbDir, 0755, true);
        }

        $thumbPath = $thumbDir . DIRECTORY_SEPARATOR . pathinfo($imagePath, PATHINFO_FILENAME) . '.webp';
        $this->makeWebpThumbnail($sourcePath, $thumbPath, 900, 82);
    }

    private function makeWebpThumbnail(string $sourcePath, string $targetPath, int $maxWidth = 900, int $quality = 82): void
    {
        // Large images can exhaust the default 128M limit; bump it for this call only.
        $currentLimit = ini_get('memory_limit');
        if (rtrim($currentLimit, 'M') < 256) {
            ini_set('memory_limit', '256M');
        }

        if (class_exists('Imagick')) {
            try {
                $image = new \Imagick($sourcePath);
                $image->setImageOrientation(\Imagick::ORIENTATION_TOPLEFT);
                $image->thumbnailImage($maxWidth, 0, true);
                $image->setImageFormat('webp');
                $image->setImageCompressionQuality($quality);
                $image->writeImage($targetPath);
                $image->clear();
                $image->destroy();
                return;
            } catch (\Throwable) {
                // Fall through to GD backend.
            }
        }

        if (!function_exists('imagecreatefromjpeg') || !function_exists('imagewebp')) {
            return;
        }

        $imageInfo = @getimagesize($sourcePath);
        if (!$imageInfo || empty($imageInfo['mime'])) {
            return;
        }

        $createFrom = match ($imageInfo['mime']) {
            'image/jpeg' => 'imagecreatefromjpeg',
            'image/png' => 'imagecreatefrompng',
            'image/webp' => 'imagecreatefromwebp',
            default => null,
        };

        if (!$createFrom || !function_exists($createFrom)) {
            return;
        }

        $sourceImage = @$createFrom($sourcePath);
        if (!$sourceImage) {
            return;
        }

        $srcWidth = imagesx($sourceImage);
        $srcHeight = imagesy($sourceImage);
        if ($srcWidth <= 0 || $srcHeight <= 0) {
            imagedestroy($sourceImage);
            return;
        }

        $targetWidth = min($maxWidth, $srcWidth);
        $targetHeight = (int) round(($srcHeight / $srcWidth) * $targetWidth);

        $thumbImage = imagecreatetruecolor($targetWidth, $targetHeight);

        // Keep transparency for PNG/WebP sources.
        imagealphablending($thumbImage, false);
        imagesavealpha($thumbImage, true);

        imagecopyresampled(
            $thumbImage,
            $sourceImage,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $srcWidth,
            $srcHeight
        );

        imagewebp($thumbImage, $targetPath, $quality);

        imagedestroy($thumbImage);
        imagedestroy($sourceImage);
    }

    private function normalizeImageOrder(Pet $pet): void
    {
        $pet->images()->orderBy('sort_order')->get()->values()->each(function (PetImage $image, int $index): void {
            if ($image->sort_order !== $index + 1) {
                $image->update(['sort_order' => $index + 1]);
            }
        });
    }

    private function ensureLegacyPrimaryImageRow(Pet $pet): void
    {
        if ($pet->images()->exists()) {
            return;
        }

        $legacyPath = trim((string) $pet->image_url);
        if ($legacyPath === '') {
            return;
        }

        $pet->images()->create([
            'path' => $legacyPath,
            'sort_order' => 1,
        ]);
    }
}
