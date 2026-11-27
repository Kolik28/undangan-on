<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationController extends Controller
{
    private const IMAGE_FIELDS = [
        'cover_image',
        'opening_photo',
        'groom_photo',
        'bride_photo',
        'wishes_photo',
        'bank1_logo',
        'bank2_logo',
    ];

    public function index(): View
    {
        $invitations = Invitation::withCount(['photos', 'guests', 'wishes'])
            ->latest()
            ->paginate(12);

        return view('admin.invitations.index', compact('invitations'));
    }

    public function create(): View
    {
        $invitation = new Invitation([
            'is_active' => true,
            'hero_subtitle' => 'The Wedding Of',
            'guest_greeting' => 'Kepada Yth. Bapak/Ibu/Saudara/i',
            'open_button_text' => 'Buka Undangan',
            'opening_badge' => 'Pawiwahan',
            'quote_title' => 'We Found Love',
            'salam_heading' => 'Om Swastyastu',
            'event_title' => 'Resepsi',
            'event_maps_button_text' => 'Lihat lokasi',
            'countdown_title' => 'Menuju Hari Bahagia',
            'gallery_title' => 'Moment Bahagia',
            'wishes_title' => 'Best Friend Wishes',
            'wishes_subtitle' => 'Beri Ucapan Kepada Mempelai',
            'envelope_title' => 'Amplop Digital',
            'envelope_show_text' => 'Lihat Rekening',
            'envelope_hide_text' => 'Sembunyikan Rekening',
            'closing_title' => 'Terima Kasih',
            'closing_badge' => 'Made with Love',
            'closing_watermark' => 'Undangan Pernikahan Digital created by Janji Bali',
        ]);

        return view('admin.invitations.form', [
            'invitation' => $invitation,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $this->handleImageUploads($request, $data);

        $invitation = Invitation::create($data);

        return redirect()
            ->route('admin.invitations.edit', $invitation)
            ->with('success', 'Undangan berhasil dibuat! Silakan kelola galeri foto atau daftar tamu.');
    }

    public function edit(Invitation $invitation): View
    {
        return view('admin.invitations.form', [
            'invitation' => $invitation,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Invitation $invitation): RedirectResponse
    {
        $data = $this->validatedData($request, $invitation);
        $this->handleImageUploads($request, $data, $invitation);

        $invitation->update($data);

        return redirect()
            ->route('admin.invitations.edit', $invitation)
            ->with('success', 'Perubahan undangan berhasil disimpan.');
    }

    public function destroy(Invitation $invitation): RedirectResponse
    {
        foreach (self::IMAGE_FIELDS as $field) {
            if ($invitation->{$field}) {
                Storage::disk('public')->delete($invitation->{$field});
            }
        }

        foreach ($invitation->photos as $photo) {
            Storage::disk('public')->delete($photo->file_path);
        }

        $invitation->delete();

        return redirect()
            ->route('admin.invitations.index')
            ->with('success', 'Undangan beserta seluruh foto berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Invitation $invitation = null): array
    {
        $slugInput = $request->input('slug') ?: $request->input('couple_name', '');
        $request->merge(['slug' => Str::slug($slugInput)]);

        $validated = $request->validate([
            'slug' => [
                'required',
                'string',
                'max:120',
                'alpha_dash',
                Rule::unique('invitations', 'slug')->ignore($invitation?->id),
                Rule::notIn(['admin', 'login', 'logout', 'up', 'storage']),
            ],
            'is_active' => ['nullable', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'hero_subtitle' => ['required', 'string', 'max:120'],
            'couple_name' => ['required', 'string', 'max:150'],
            'guest_greeting' => ['required', 'string', 'max:180'],
            'open_button_text' => ['required', 'string', 'max:80'],

            'opening_badge' => ['required', 'string', 'max:100'],
            'event_date_display' => ['nullable', 'string', 'max:100'],
            'quote_title' => ['nullable', 'string', 'max:150'],
            'quote_text' => ['nullable', 'string', 'max:1000'],
            'quote_author' => ['nullable', 'string', 'max:150'],
            'salam_heading' => ['nullable', 'string', 'max:150'],
            'salam_message' => ['nullable', 'string', 'max:1000'],

            'groom_nickname' => ['required', 'string', 'max:100'],
            'groom_fullname' => ['required', 'string', 'max:180'],
            'groom_parents' => ['nullable', 'string', 'max:500'],
            'groom_address' => ['nullable', 'string', 'max:500'],

            'bride_nickname' => ['required', 'string', 'max:100'],
            'bride_fullname' => ['required', 'string', 'max:180'],
            'bride_parents' => ['nullable', 'string', 'max:500'],
            'bride_address' => ['nullable', 'string', 'max:500'],

            'sloka_text' => ['nullable', 'string', 'max:1000'],
            'sloka_meaning' => ['nullable', 'string', 'max:1000'],
            'closing_message' => ['nullable', 'string', 'max:1000'],

            'event_title' => ['required', 'string', 'max:100'],
            'event_date_label' => ['nullable', 'string', 'max:120'],
            'event_time' => ['nullable', 'string', 'max:120'],
            'event_venue' => ['nullable', 'string', 'max:180'],
            'event_address' => ['nullable', 'string', 'max:500'],
            'event_maps_url' => ['nullable', 'url', 'max:500'],
            'event_maps_button_text' => ['nullable', 'string', 'max:80'],
            'countdown_title' => ['nullable', 'string', 'max:150'],
            'countdown_target' => ['nullable', 'date'],

            'gallery_title' => ['nullable', 'string', 'max:150'],
            'gallery_quote' => ['nullable', 'string', 'max:1000'],
            'wishes_title' => ['nullable', 'string', 'max:150'],
            'wishes_subtitle' => ['nullable', 'string', 'max:180'],
            'youtube_url' => ['nullable', 'url', 'max:500'],

            'envelope_title' => ['nullable', 'string', 'max:150'],
            'envelope_description' => ['nullable', 'string', 'max:1000'],
            'envelope_show_text' => ['nullable', 'string', 'max:80'],
            'envelope_hide_text' => ['nullable', 'string', 'max:80'],
            'bank1_name' => ['nullable', 'string', 'max:100'],
            'bank1_account_name' => ['nullable', 'string', 'max:150'],
            'bank1_account_number' => ['nullable', 'string', 'max:80'],
            'bank2_name' => ['nullable', 'string', 'max:100'],
            'bank2_account_name' => ['nullable', 'string', 'max:150'],
            'bank2_account_number' => ['nullable', 'string', 'max:80'],

            'closing_title' => ['nullable', 'string', 'max:150'],
            'closing_couple_name' => ['nullable', 'string', 'max:150'],
            'closing_badge' => ['nullable', 'string', 'max:100'],
            'closing_watermark' => ['nullable', 'string', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:500'],
            'whatsapp_url' => ['nullable', 'url', 'max:500'],

            'cover_image' => ['nullable', 'image', 'max:4096'],
            'opening_photo' => ['nullable', 'image', 'max:4096'],
            'groom_photo' => ['nullable', 'image', 'max:4096'],
            'bride_photo' => ['nullable', 'image', 'max:4096'],
            'wishes_photo' => ['nullable', 'image', 'max:4096'],
            'bank1_logo' => ['nullable', 'image', 'max:2048'],
            'bank2_logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    private function handleImageUploads(Request $request, array &$data, ?Invitation $invitation = null): void
    {
        foreach (self::IMAGE_FIELDS as $field) {
            if ($request->boolean("remove_{$field}") && $invitation?->{$field}) {
                Storage::disk('public')->delete($invitation->{$field});
                $data[$field] = null;
            }

            if ($request->hasFile($field)) {
                if ($invitation?->{$field}) {
                    Storage::disk('public')->delete($invitation->{$field});
                }

                $data[$field] = $request->file($field)->store('invitations/profiles', 'public');
            } else {
                unset($data[$field]);
                if ($request->boolean("remove_{$field}")) {
                    $data[$field] = null;
                }
            }
        }
    }
}
