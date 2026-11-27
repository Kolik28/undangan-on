<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class InvitationPhoto extends Model
{
    use HasFactory;

    public const TYPES = [
        'gallery' => 'Galeri Momen Bahagia',
        'slideshow_opening' => 'Slideshow Opening',
        'slideshow_ayat' => 'Slideshow Ayat / Sloka',
        'slideshow_closing' => 'Slideshow Penutup',
    ];

    protected $fillable = [
        'invitation_id',
        'type',
        'file_path',
        'caption',
        'sort_order',
    ];

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }
}
