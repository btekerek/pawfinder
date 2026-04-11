<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    /**
     * Returns a fully-qualified <img src> value, whether the image is
     * an external URL (e.g. seeded from an image service) or a local upload.
     */
    public function getImageSrcAttribute(): string
    {
        $url = $this->image_url;

        if ($url && (str_starts_with($url, 'http://') || str_starts_with($url, 'https://'))) {
            return $url;
        }

        return asset($this->image_path);
    }

    public function getImagePathAttribute(): string
    {
        if ($this->image_url) {
            return 'storage/' . ltrim($this->image_url, '/');
        }

        $species = strtolower($this->species ?? 'other');

        $map = [
            'dog'     => 'images/placeholders/dog.jpg',
            'cat'     => 'images/placeholders/cat.jpg',
            'rabbit'  => 'images/placeholders/rabbit.jpg',
            'bird'    => 'images/placeholders/bird.jpg',
            'reptile' => 'images/placeholders/reptile.jpg',
            'other'   => 'images/placeholders/pet.jpg',
        ];

        return $map[$species] ?? $map['other'];
    }
}
