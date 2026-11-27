<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationWish extends Model
{
    use HasFactory;

    public const ATTENDANCES = ['Hadir', 'Tidak hadir', 'Masih Ragu'];

    protected $fillable = [
        'invitation_id',
        'guest_name',
        'message',
        'attendance',
        'is_approved',
    ];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }
}
