<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);

            // Meta & Hero
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('hero_subtitle')->default('The Wedding Of');
            $table->string('couple_name');
            $table->string('guest_greeting')->default('Kepada Yth. Bapak/Ibu/Saudara/i');
            $table->string('open_button_text')->default('Buka Undangan');
            $table->string('cover_image')->nullable();

            // Opening & Salam
            $table->string('opening_badge')->default('Pawiwahan');
            $table->string('event_date_display')->nullable();
            $table->string('opening_photo')->nullable();
            $table->string('quote_title')->default('We Found Love');
            $table->text('quote_text')->nullable();
            $table->string('quote_author')->nullable();
            $table->string('salam_heading')->default('Om Swastyastu');
            $table->text('salam_message')->nullable();

            // Mempelai Pria
            $table->string('groom_nickname');
            $table->string('groom_fullname');
            $table->string('groom_photo')->nullable();
            $table->text('groom_parents')->nullable();
            $table->text('groom_address')->nullable();

            // Mempelai Wanita
            $table->string('bride_nickname');
            $table->string('bride_fullname');
            $table->string('bride_photo')->nullable();
            $table->text('bride_parents')->nullable();
            $table->text('bride_address')->nullable();

            // Sloka / Ayat
            $table->text('sloka_text')->nullable();
            $table->text('sloka_meaning')->nullable();
            $table->text('closing_message')->nullable();

            // Acara & Countdown
            $table->string('event_title')->default('Resepsi');
            $table->string('event_date_label')->nullable();
            $table->string('event_time')->nullable();
            $table->string('event_venue')->nullable();
            $table->text('event_address')->nullable();
            $table->string('event_maps_url')->nullable();
            $table->string('event_maps_button_text')->default('Lihat lokasi');
            $table->string('countdown_title')->default('Menuju Hari Bahagia');
            $table->dateTime('countdown_target')->nullable();

            // Galeri, Ucapan & Musik
            $table->string('gallery_title')->default('Moment Bahagia');
            $table->text('gallery_quote')->nullable();
            $table->string('wishes_title')->default('Best Friend Wishes');
            $table->string('wishes_subtitle')->default('Beri Ucapan Kepada Mempelai');
            $table->string('wishes_photo')->nullable();
            $table->string('youtube_url')->nullable();

            // Amplop Digital
            $table->string('envelope_title')->default('Amplop Digital');
            $table->text('envelope_description')->nullable();
            $table->string('envelope_show_text')->default('Lihat Rekening');
            $table->string('envelope_hide_text')->default('Sembunyikan Rekening');
            $table->string('bank1_name')->nullable();
            $table->string('bank1_logo')->nullable();
            $table->string('bank1_account_name')->nullable();
            $table->string('bank1_account_number')->nullable();
            $table->string('bank2_name')->nullable();
            $table->string('bank2_logo')->nullable();
            $table->string('bank2_account_name')->nullable();
            $table->string('bank2_account_number')->nullable();

            // Penutup & Sosial Media
            $table->string('closing_title')->default('Terima Kasih');
            $table->string('closing_couple_name')->nullable();
            $table->string('closing_badge')->default('Made with Love');
            $table->string('closing_watermark')->default('Undangan Pernikahan Digital');
            $table->string('instagram_url')->nullable();
            $table->string('whatsapp_url')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
