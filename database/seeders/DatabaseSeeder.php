<?php

namespace Database\Seeders;

use App\Models\Invitation;
use App\Models\InvitationGuest;
use App\Models\InvitationWish;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@janjibali.id'],
            [
                'name' => 'Admin Janji Bali',
                'password' => 'password',
            ]
        );

        $invitation = Invitation::updateOrCreate(
            ['slug' => 'de-badut-juni'],
            [
                'is_active' => true,
                'meta_title' => 'De Badut & Juni - Janji Bali',
                'meta_description' => 'Undangan Pawiwahan De Badut & Juni | 28 September 2026',
                'hero_subtitle' => 'The Wedding Of',
                'couple_name' => 'De Badut & Juni',
                'guest_greeting' => 'Kepada Yth. Bapak/Ibu/Saudara/i',
                'open_button_text' => 'Buka Undangan',
                'opening_badge' => 'Pawiwahan',
                'event_date_display' => '28 September 2026',
                'quote_title' => 'We Found Love',
                'quote_text' => '“Berjumpa denganmu adalah anugerah terindah yang pernah aku dapatkan. Menjalani hidup bersamamu adalah mimpi yang sebentar lagi kan jadi kenyataan.”',
                'quote_author' => null,
                'salam_heading' => 'Om Swastyastu',
                'salam_message' => 'Atas asung kerta wara nugraha Ida Sang Hyang Widhi Wasa, perkenankanlah kami mengundang Bapak/Ibu/Saudara/i untuk berkenan hadir di acara Manusa Yadnya Pawiwahan kami.',
                'groom_nickname' => 'De Badut',
                'groom_fullname' => 'I Gede Adi Pratama',
                'groom_parents' => "Anak ketiga dari pasangan\nBapak I Made Brata (alm) & Ibu Ni Nyoman Sunarti",
                'groom_address' => 'Br. Sila Dharma Mengwitani, Kec. Mengwi, Kab. Badung',
                'bride_nickname' => 'Juni',
                'bride_fullname' => 'Ni Luh Juni Antari',
                'bride_parents' => "Anak ketiga dari pasangan\nBapak I Wayan Darta (alm) & Ibu Ni Nengah Suri",
                'bride_address' => 'Br. Dinas Tengading, Desa Antiga, Kec. Manggis, Kab. Karangasem',
                'sloka_text' => "Iha-imāv-indra sam nuda Cakravākeva dampati.\n(Atharvaveda : XIV.2.64)",
                'sloka_meaning' => 'Ya Tuhan, karuniailah kepada pasangan ini untuk memiliki cinta kasih yang tulus dalam membina kehidupan berumah tangga.',
                'closing_message' => 'Merupakan suatu kebahagiaan dan kehormatan bagi kami, apabila Bapak/Ibu/Saudara/i, berkenan hadir dan memberikan do’a restu kepada kami.',
                'event_title' => 'Resepsi',
                'event_date_label' => 'Senin, 28 September 2026',
                'event_time' => 'Pukul 17.00 Wita - Selesai',
                'event_venue' => 'Bengkel Dana Motor',
                'event_address' => 'Br. Sila Dharma Mengwitani, Kec. Mengwi, Kab. Badung',
                'event_maps_url' => 'https://maps.app.goo.gl/92BJUpe7yoNKaaZH6',
                'event_maps_button_text' => 'Lihat lokasi',
                'countdown_title' => 'Menuju Hari Bahagia',
                'countdown_target' => '2026-09-28 19:00:00',
                'gallery_title' => 'Moment Bahagia',
                'gallery_quote' => '"Cinta adalah satu-satunya kebebasan di dunia, karena cinta membangkitkan semangat yang hukum-hukum kemanusiaan dan gejala-gejala alami pun tak bisa mengubah perjalanannya." ~ Kahlil Gibran ~',
                'wishes_title' => 'Best Friend Wishes',
                'wishes_subtitle' => 'Beri Ucapan Kepada Mempelai',
                'youtube_url' => 'https://youtu.be/QZng89VxKWg?si=aX8uxc9v5y8Yoywz',
                'envelope_title' => 'Amplop Digital',
                'envelope_description' => "Kehadiran Anda merupakan sebuah do'a serta rasa syukur bagi kami, namun jika memberi adalah bentuk Do'a & cinta kasih bagi Anda, Anda dapat memberi kado secara cashless dan kami akan senang hati menerimanya dan tentu semakin melengkapi kebahagiaan kami.",
                'envelope_show_text' => 'Lihat Rekening',
                'envelope_hide_text' => 'Sembunyikan Rekening',
                'bank1_name' => 'Bank Mandiri',
                'bank1_account_name' => 'I Gede Adi Pratama',
                'bank1_account_number' => '1750002634854',
                'bank2_name' => 'SeaBank',
                'bank2_account_name' => 'I Gede Adi Pratama',
                'bank2_account_number' => '9015734519',
                'closing_title' => 'Terima Kasih',
                'closing_couple_name' => null,
                'closing_badge' => 'Made with Love',
                'closing_watermark' => 'Undangan Pernikahan Digital created by Janji Bali',
                'instagram_url' => 'https://www.instagram.com/',
                'whatsapp_url' => 'https://wa.me/6285952632418',
            ]
        );

        if ($invitation->guests()->count() === 0) {
            InvitationGuest::create([
                'invitation_id' => $invitation->id,
                'name' => 'Bapak Wayan Sudira & Keluarga',
                'phone' => '081234567890',
                'category' => 'Keluarga',
            ]);
        }

        if ($invitation->wishes()->count() === 0) {
            InvitationWish::create([
                'invitation_id' => $invitation->id,
                'guest_name' => 'Made Wirawan',
                'message' => 'Selamat menempuh hidup baru De Badut & Juni! Semoga langgeng sampai kakek nenek.',
                'attendance' => 'Hadir',
                'is_approved' => true,
            ]);
        }
    }
}
