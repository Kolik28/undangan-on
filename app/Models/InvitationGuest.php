<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationGuest extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_id',
        'name',
        'phone',
        'category',
    ];

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function shareUrl(): string
    {
        return url('/'.$this->invitation->slug.'?to='.rawurlencode($this->name));
    }

    public function whatsappShareUrl(): string
    {
        $link = $this->shareUrl();
        $couple = $this->invitation->couple_name;
        $text = "Om Swastyastu {$this->name},\n\nTanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami ({$couple}).\n\nInformasi lengkap & undangan digital dapat diakses melalui tautan berikut:\n{$link}\n\nMerupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu. Terima kasih.";

        $phone = preg_replace('/[^0-9]/', '', (string) $this->phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }

        $base = $phone ? "https://wa.me/{$phone}" : 'https://wa.me/';

        return $base.'?text='.rawurlencode($text);
    }
}
