<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Pet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'species',
        'breed',
        'age',
        'gender',
        'size',
        'color',
        'weight',
        'description',
        'image_url',
        'is_vaccinated',
        'is_neutered',
        'status',
        'location',
        'birth_date',
    ];

    protected function casts(): array
    {
        return [
            'birth_date'    => 'date',
            'is_vaccinated' => 'boolean',
            'is_neutered'   => 'boolean',
            'weight'        => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function adoptionApplications(): HasMany
    {
        return $this->hasMany(AdoptionApplication::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites');
    }

    public function images(): HasMany
    {
        return $this->hasMany(PetImage::class)->orderBy('sort_order');
    }

    private function primaryImagePath(): ?string
    {
        if ($this->relationLoaded('images')) {
            return $this->images->first()?->path ?? $this->image_url;
        }

        return $this->images()->value('path') ?? $this->image_url;
    }

    /**
     * Get the full image URL for the pet.
     */
    public function getImageSrcAttribute(): ?string
    {
        $path = $this->primaryImagePath();

        if (!$path) {
            return null;
        }

        if (str_starts_with($path, 'pets/')) {
            return asset('storage/' . $path);
        }

        return asset('images/' . ltrim($path, '/'));
    }

    /**
     * Get an optimized thumbnail URL for list/grid contexts.
     */
    public function getImageThumbSrcAttribute(): ?string
    {
        $path = $this->primaryImagePath();

        if (!$path) {
            return null;
        }

        // New uploads/fetched files live in storage/app/public/pets/*
        if (str_starts_with($path, 'pets/')) {
            $base = pathinfo($path, PATHINFO_FILENAME);
            $thumbPath = 'pets/thumbs/' . $base . '.webp';

            if (Storage::disk('public')->exists($thumbPath)) {
                return asset('storage/' . $thumbPath);
            }

            return $this->image_src;
        }

        // Legacy seeded files in public/images/*
        $base = pathinfo($path, PATHINFO_FILENAME);
        $legacyThumb = public_path('images/thumbs/' . $base . '.webp');

        if (is_file($legacyThumb)) {
            return asset('images/thumbs/' . $base . '.webp');
        }

        return $this->image_src;
    }
}
