<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Invitation extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'countdown_target' => 'datetime',
        ];
    }

    public function photos(): HasMany
    {
        return $this->hasMany(InvitationPhoto::class)->orderBy('sort_order')->orderBy('id');
    }

    public function photosByType(string $type): HasMany
    {
        return $this->photos()->where('type', $type);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(InvitationGuest::class)->latest();
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(InvitationWish::class)->latest();
    }

    public function approvedWishes(): HasMany
    {
        return $this->wishes()->where('is_approved', true);
    }

    /**
     * Resolve an uploaded storage path or fallback URL/asset.
     */
    public function mediaUrl(?string $path, ?string $fallback = null): ?string
    {
        if (! $path) {
            return $fallback;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}
