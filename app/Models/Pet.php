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
     * Get the full image URL for the pet.
     */
    public function getImageSrcAttribute(): ?string
    {
        if (!$this->image_url) {
            return null;
        }

        return asset('images/' . $this->image_url);
    }
}
