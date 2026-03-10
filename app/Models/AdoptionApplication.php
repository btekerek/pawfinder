<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdoptionApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'pet_id', 'message', 'phone', 'address',
        'has_yard', 'has_other_pets', 'status',
    ];

    protected function casts(): array
    {
        return [
            'has_yard' => 'boolean',
            'has_other_pets' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }
}