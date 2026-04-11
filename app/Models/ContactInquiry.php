<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContactInquiry extends Model
{
    protected $fillable = ['name', 'email', 'subject', 'body', 'user_id', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ContactInquiryReply::class)->orderBy('created_at');
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }
}
