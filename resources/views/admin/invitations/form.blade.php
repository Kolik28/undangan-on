@extends('admin.layouts.app')

@section('title', $isEdit ? 'Edit Undangan: '.$invitation->couple_name : 'Buat Undangan Baru')
@section('page-title', $isEdit ? 'Edit: '.$invitation->couple_name : 'Buat Undangan Baru')

@section('topbar-actions')
    <a href="{{ route('admin.invitations.index') }}" class="btn btn-outline">← Kembali</a>
@endsection

@push('styles')
<style>
    .tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px}
    .tab-btn{border:1px solid var(--border);background:#f7f2e7;color:var(--ink);padding:8px 14px;border-radius:4px;font:inherit;font-size:13px;font-weight:600;cursor:pointer}
    .tab-btn.active{background:var(--forest);color:#fff;border-color:var(--forest)}
    .tab-panel{display:none}
    .tab-panel.active{display:block}
    .img-preview{margin-top:8px;display:flex;align-items:center;gap:12px;flex-wrap:wrap}
    .img-preview img{width:88px;height:88px;object-fit:cover;border-radius:6px;border:1px solid var(--border);background:#f2ece0}
</style>
@endpush

@section('content')
    @include('admin.invitations._subnav', ['invitation' => $invitation])

    <form method="POST"
          action="{{ $isEdit ? route('admin.invitations.update', $invitation) : route('admin.invitations.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="tabs" role="tablist">
            <button type="button" class="tab-btn active" data-tab="hero">1. Hero &amp; Opening</button>
            <button type="button" class="tab-btn" data-tab="couple">2. Mempelai</button>
            <button type="button" class="tab-btn" data-tab="event">3. Sloka &amp; Acara</button>
            <button type="button" class="tab-btn" data-tab="gift">4. Amplop, Musik &amp; Penutup</button>
        </div>

        {{-- TAB 1: HERO & OPENING --}}
        <div class="card tab-panel active" id="tab-hero">
            <h2 class="card-title">Informasi Utama, Hero &amp; Opening</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="couple_name">Nama Pasangan (Hero) *</label>
                    <input id="couple_name" type="text" name="couple_name" value="{{ old('couple_name', $invitation->couple_name) }}" required placeholder="De Badut & Juni">
                </div>
                <div class="field">
                    <label for="slug">Slug URL Undangan *</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $invitation->slug) }}" placeholder="de-badut-juni">
                    <div class="help">Akan diakses di: <code>{{ url('/') }}/slug?to=Nama+Tamu</code></div>
                </div>
                <div class="field">
                    <label for="hero_subtitle">Sub Judul Hero</label>
                    <input id="hero_subtitle" type="text" name="hero_subtitle" value="{{ old('hero_subtitle', $invitation->hero_subtitle) }}">
                </div>
                <div class="field">
                    <label for="guest_greeting">Sapaan Tamu</label>
                    <input id="guest_greeting" type="text" name="guest_greeting" value="{{ old('guest_greeting', $invitation->guest_greeting) }}">
                </div>
                <div class="field">
                    <label for="open_button_text">Teks Tombol Buka</label>
                    <input id="open_button_text" type="text" name="open_button_text" value="{{ old('open_button_text', $invitation->open_button_text) }}">
                </div>
                <div class="field">
                    <label for="is_active">Status Undangan</label>
                    <select id="is_active" name="is_active">
                        <option value="1" @selected(old('is_active', $invitation->is_active))>Aktif (Publik)</option>
                        <option value="0" @selected(!old('is_active', $invitation->is_active))>Nonaktif (Draft)</option>
                    </select>
                </div>
                <div class="field">
                    <label for="opening_badge">Badge Opening</label>
                    <input id="opening_badge" type="text" name="opening_badge" value="{{ old('opening_badge', $invitation->opening_badge) }}" placeholder="Pawiwahan">
                </div>
                <div class="field">
                    <label for="event_date_display">Tanggal Display Opening</label>
                    <input id="event_date_display" type="text" name="event_date_display" value="{{ old('event_date_display', $invitation->event_date_display) }}" placeholder="28 September 2026">
                </div>
                <div class="field">
                    <label for="meta_title">SEO Meta Title</label>
                    <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $invitation->meta_title) }}">
                </div>
                <div class="field">
                    <label for="meta_description">SEO Meta Description</label>
                    <input id="meta_description" type="text" name="meta_description" value="{{ old('meta_description', $invitation->meta_description) }}">
                </div>

                <div class="field">
                    <label for="cover_image">Foto OG / Cover Meta (Opsional)</label>
                    <input id="cover_image" type="file" name="cover_image" accept="image/*">
                    @if ($invitation->cover_image)
                        <div class="img-preview">
                            <img src="{{ $invitation->mediaUrl($invitation->cover_image) }}" alt="Cover">
                            <label style="font-weight:400"><input type="checkbox" name="remove_cover_image" value="1"> Hapus foto</label>
                        </div>
                    @endif
                </div>
                <div class="field">
                    <label for="opening_photo">Foto Section Quote Opening</label>
                    <input id="opening_photo" type="file" name="opening_photo" accept="image/*">
                    @if ($invitation->opening_photo)
                        <div class="img-preview">
                            <img src="{{ $invitation->mediaUrl($invitation->opening_photo) }}" alt="Opening">
                            <label style="font-weight:400"><input type="checkbox" name="remove_opening_photo" value="1"> Hapus foto</label>
                        </div>
                    @endif
                </div>

                <div class="field">
                    <label for="quote_title">Judul Quote Opening</label>
                    <input id="quote_title" type="text" name="quote_title" value="{{ old('quote_title', $invitation->quote_title) }}">
                </div>
                <div class="field">
                    <label for="quote_author">Penulis Quote Opening</label>
                    <input id="quote_author" type="text" name="quote_author" value="{{ old('quote_author', $invitation->quote_author) }}" placeholder="Kosongkan agar otomatis ~ Nama Pasangan ~">
                </div>
                <div class="field form-full">
                    <label for="quote_text">Isi Quote Opening</label>
                    <textarea id="quote_text" name="quote_text">{{ old('quote_text', $invitation->quote_text) }}</textarea>
                </div>
                <div class="field">
                    <label for="salam_heading">Salam Pembuka</label>
                    <input id="salam_heading" type="text" name="salam_heading" value="{{ old('salam_heading', $invitation->salam_heading) }}">
                </div>
                <div class="field form-full">
                    <label for="salam_message">Pesan Salam Pembuka</label>
                    <textarea id="salam_message" name="salam_message">{{ old('salam_message', $invitation->salam_message) }}</textarea>
                </div>
            </div>
        </div>

        {{-- TAB 2: MEMPELAI --}}
        <div class="card tab-panel" id="tab-couple">
            <h2 class="card-title">Data Mempelai Pria &amp; Wanita</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="groom_nickname">Nama Panggilan Pria *</label>
                    <input id="groom_nickname" type="text" name="groom_nickname" value="{{ old('groom_nickname', $invitation->groom_nickname) }}" required>
                </div>
                <div class="field">
                    <label for="bride_nickname">Nama Panggilan Wanita *</label>
                    <input id="bride_nickname" type="text" name="bride_nickname" value="{{ old('bride_nickname', $invitation->bride_nickname) }}" required>
                </div>
                <div class="field">
                    <label for="groom_fullname">Nama Lengkap Pria *</label>
                    <input id="groom_fullname" type="text" name="groom_fullname" value="{{ old('groom_fullname', $invitation->groom_fullname) }}" required>
                </div>
                <div class="field">
                    <label for="bride_fullname">Nama Lengkap Wanita *</label>
                    <input id="bride_fullname" type="text" name="bride_fullname" value="{{ old('bride_fullname', $invitation->bride_fullname) }}" required>
                </div>
                <div class="field">
                    <label for="groom_photo">Foto Mempelai Pria</label>
                    <input id="groom_photo" type="file" name="groom_photo" accept="image/*">
                    @if ($invitation->groom_photo)
                        <div class="img-preview">
                            <img src="{{ $invitation->mediaUrl($invitation->groom_photo) }}" alt="Mempelai Pria">
                            <label style="font-weight:400"><input type="checkbox" name="remove_groom_photo" value="1"> Hapus foto</label>
                        </div>
                    @endif
                </div>
                <div class="field">
                    <label for="bride_photo">Foto Mempelai Wanita</label>
                    <input id="bride_photo" type="file" name="bride_photo" accept="image/*">
                    @if ($invitation->bride_photo)
                        <div class="img-preview">
                            <img src="{{ $invitation->mediaUrl($invitation->bride_photo) }}" alt="Mempelai Wanita">
                            <label style="font-weight:400"><input type="checkbox" name="remove_bride_photo" value="1"> Hapus foto</label>
                        </div>
                    @endif
                </div>
                <div class="field">
                    <label for="groom_parents">Keterangan Orang Tua Pria</label>
                    <textarea id="groom_parents" name="groom_parents" placeholder="Anak ketiga dari pasangan Bapak ... &amp; Ibu ...">{{ old('groom_parents', $invitation->groom_parents) }}</textarea>
                </div>
                <div class="field">
                    <label for="bride_parents">Keterangan Orang Tua Wanita</label>
                    <textarea id="bride_parents" name="bride_parents" placeholder="Anak ketiga dari pasangan Bapak ... &amp; Ibu ...">{{ old('bride_parents', $invitation->bride_parents) }}</textarea>
                </div>
                <div class="field">
                    <label for="groom_address">Alamat Mempelai Pria</label>
                    <textarea id="groom_address" name="groom_address">{{ old('groom_address', $invitation->groom_address) }}</textarea>
                </div>
                <div class="field">
                    <label for="bride_address">Alamat Mempelai Wanita</label>
                    <textarea id="bride_address" name="bride_address">{{ old('bride_address', $invitation->bride_address) }}</textarea>
                </div>
            </div>
        </div>

        {{-- TAB 3: SLOKA & ACARA --}}
        <div class="card tab-panel" id="tab-event">
            <h2 class="card-title">Sloka / Ayat &amp; Detail Acara</h2>
            <div class="form-grid">
                <div class="field form-full">
                    <label for="sloka_text">Teks Sloka / Ayat</label>
                    <textarea id="sloka_text" name="sloka_text">{{ old('sloka_text', $invitation->sloka_text) }}</textarea>
                </div>
                <div class="field form-full">
                    <label for="sloka_meaning">Arti / Makna Sloka</label>
                    <textarea id="sloka_meaning" name="sloka_meaning">{{ old('sloka_meaning', $invitation->sloka_meaning) }}</textarea>
                </div>
                <div class="field form-full">
                    <label for="closing_message">Pesan Pengantar Acara</label>
                    <textarea id="closing_message" name="closing_message">{{ old('closing_message', $invitation->closing_message) }}</textarea>
                </div>
                <div class="field">
                    <label for="event_title">Judul Acara *</label>
                    <input id="event_title" type="text" name="event_title" value="{{ old('event_title', $invitation->event_title) }}" required>
                </div>
                <div class="field">
                    <label for="event_date_label">Hari &amp; Tanggal Acara</label>
                    <input id="event_date_label" type="text" name="event_date_label" value="{{ old('event_date_label', $invitation->event_date_label) }}" placeholder="Senin, 28 September 2026">
                </div>
                <div class="field">
                    <label for="event_time">Waktu Acara</label>
                    <input id="event_time" type="text" name="event_time" value="{{ old('event_time', $invitation->event_time) }}" placeholder="Pukul 17.00 Wita - Selesai">
                </div>
                <div class="field">
                    <label for="event_venue">Nama Tempat / Venue</label>
                    <input id="event_venue" type="text" name="event_venue" value="{{ old('event_venue', $invitation->event_venue) }}">
                </div>
                <div class="field form-full">
                    <label for="event_address">Alamat Lengkap Lokasi Acara</label>
                    <textarea id="event_address" name="event_address">{{ old('event_address', $invitation->event_address) }}</textarea>
                </div>
                <div class="field">
                    <label for="event_maps_url">Link Google Maps</label>
                    <input id="event_maps_url" type="url" name="event_maps_url" value="{{ old('event_maps_url', $invitation->event_maps_url) }}" placeholder="https://maps.app.goo.gl/...">
                </div>
                <div class="field">
                    <label for="event_maps_button_text">Teks Tombol Maps</label>
                    <input id="event_maps_button_text" type="text" name="event_maps_button_text" value="{{ old('event_maps_button_text', $invitation->event_maps_button_text) }}">
                </div>
                <div class="field">
                    <label for="countdown_title">Judul Countdown</label>
                    <input id="countdown_title" type="text" name="countdown_title" value="{{ old('countdown_title', $invitation->countdown_title) }}">
                </div>
                <div class="field">
                    <label for="countdown_target">Tanggal &amp; Jam Target Countdown</label>
                    <input id="countdown_target" type="datetime-local" name="countdown_target" value="{{ old('countdown_target', $invitation->countdown_target?->format('Y-m-d\TH:i')) }}">
                </div>
            </div>
        </div>

        {{-- TAB 4: AMPLOP, MUSIK & PENUTUP --}}
        <div class="card tab-panel" id="tab-gift">
            <h2 class="card-title">Galeri, Musik, Amplop Digital &amp; Penutup</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="gallery_title">Judul Galeri</label>
                    <input id="gallery_title" type="text" name="gallery_title" value="{{ old('gallery_title', $invitation->gallery_title) }}">
                </div>
                <div class="field">
                    <label for="youtube_url">Link Musik YouTube</label>
                    <input id="youtube_url" type="url" name="youtube_url" value="{{ old('youtube_url', $invitation->youtube_url) }}" placeholder="https://youtu.be/...">
                </div>
                <div class="field form-full">
                    <label for="gallery_quote">Quote Galeri</label>
                    <textarea id="gallery_quote" name="gallery_quote">{{ old('gallery_quote', $invitation->gallery_quote) }}</textarea>
                </div>
                <div class="field">
                    <label for="wishes_title">Judul Section Ucapan</label>
                    <input id="wishes_title" type="text" name="wishes_title" value="{{ old('wishes_title', $invitation->wishes_title) }}">
                </div>
                <div class="field">
                    <label for="wishes_subtitle">Subjudul Section Ucapan</label>
                    <input id="wishes_subtitle" type="text" name="wishes_subtitle" value="{{ old('wishes_subtitle', $invitation->wishes_subtitle) }}">
                </div>
                <div class="field form-full">
                    <label for="wishes_photo">Foto Section Ucapan (Opsional)</label>
                    <input id="wishes_photo" type="file" name="wishes_photo" accept="image/*">
                    @if ($invitation->wishes_photo)
                        <div class="img-preview">
                            <img src="{{ $invitation->mediaUrl($invitation->wishes_photo) }}" alt="Wishes">
                            <label style="font-weight:400"><input type="checkbox" name="remove_wishes_photo" value="1"> Hapus foto</label>
                        </div>
                    @endif
                </div>

                <div class="field">
                    <label for="envelope_title">Judul Amplop Digital</label>
                    <input id="envelope_title" type="text" name="envelope_title" value="{{ old('envelope_title', $invitation->envelope_title) }}">
                </div>
                <div class="field">
                    <label for="envelope_show_text">Teks Tombol Lihat Rekening</label>
                    <input id="envelope_show_text" type="text" name="envelope_show_text" value="{{ old('envelope_show_text', $invitation->envelope_show_text) }}">
                </div>
                <div class="field form-full">
                    <label for="envelope_description">Deskripsi Amplop Digital</label>
                    <textarea id="envelope_description" name="envelope_description">{{ old('envelope_description', $invitation->envelope_description) }}</textarea>
                </div>

                <div class="field">
                    <label for="bank1_name">Nama Bank 1</label>
                    <input id="bank1_name" type="text" name="bank1_name" value="{{ old('bank1_name', $invitation->bank1_name) }}" placeholder="Bank Mandiri">
                </div>
                <div class="field">
                    <label for="bank1_logo">Logo Bank 1</label>
                    <input id="bank1_logo" type="file" name="bank1_logo" accept="image/*">
                    @if ($invitation->bank1_logo)
                        <div class="img-preview">
                            <img src="{{ $invitation->mediaUrl($invitation->bank1_logo) }}" alt="Bank 1" style="object-fit:contain">
                            <label style="font-weight:400"><input type="checkbox" name="remove_bank1_logo" value="1"> Hapus logo</label>
                        </div>
                    @endif
                </div>
                <div class="field">
                    <label for="bank1_account_name">Atas Nama Bank 1</label>
                    <input id="bank1_account_name" type="text" name="bank1_account_name" value="{{ old('bank1_account_name', $invitation->bank1_account_name) }}">
                </div>
                <div class="field">
                    <label for="bank1_account_number">No. Rekening Bank 1</label>
                    <input id="bank1_account_number" type="text" name="bank1_account_number" value="{{ old('bank1_account_number', $invitation->bank1_account_number) }}">
                </div>

                <div class="field">
                    <label for="bank2_name">Nama Bank 2</label>
                    <input id="bank2_name" type="text" name="bank2_name" value="{{ old('bank2_name', $invitation->bank2_name) }}" placeholder="SeaBank / BCA">
                </div>
                <div class="field">
                    <label for="bank2_logo">Logo Bank 2</label>
                    <input id="bank2_logo" type="file" name="bank2_logo" accept="image/*">
                    @if ($invitation->bank2_logo)
                        <div class="img-preview">
                            <img src="{{ $invitation->mediaUrl($invitation->bank2_logo) }}" alt="Bank 2" style="object-fit:contain">
                            <label style="font-weight:400"><input type="checkbox" name="remove_bank2_logo" value="1"> Hapus logo</label>
                        </div>
                    @endif
                </div>
                <div class="field">
                    <label for="bank2_account_name">Atas Nama Bank 2</label>
                    <input id="bank2_account_name" type="text" name="bank2_account_name" value="{{ old('bank2_account_name', $invitation->bank2_account_name) }}">
                </div>
                <div class="field">
                    <label for="bank2_account_number">No. Rekening Bank 2</label>
                    <input id="bank2_account_number" type="text" name="bank2_account_number" value="{{ old('bank2_account_number', $invitation->bank2_account_number) }}">
                </div>

                <div class="field">
                    <label for="closing_title">Judul Penutup</label>
                    <input id="closing_title" type="text" name="closing_title" value="{{ old('closing_title', $invitation->closing_title) }}">
                </div>
                <div class="field">
                    <label for="closing_couple_name">Nama Pasangan Penutup</label>
                    <input id="closing_couple_name" type="text" name="closing_couple_name" value="{{ old('closing_couple_name', $invitation->closing_couple_name) }}">
                </div>
                <div class="field">
                    <label for="closing_badge">Badge Penutup</label>
                    <input id="closing_badge" type="text" name="closing_badge" value="{{ old('closing_badge', $invitation->closing_badge) }}">
                </div>
                <div class="field">
                    <label for="closing_watermark">Watermark Footer</label>
                    <input id="closing_watermark" type="text" name="closing_watermark" value="{{ old('closing_watermark', $invitation->closing_watermark) }}">
                </div>
                <div class="field">
                    <label for="instagram_url">Link Instagram</label>
                    <input id="instagram_url" type="url" name="instagram_url" value="{{ old('instagram_url', $invitation->instagram_url) }}">
                </div>
                <div class="field">
                    <label for="whatsapp_url">Link WhatsApp</label>
                    <input id="whatsapp_url" type="url" name="whatsapp_url" value="{{ old('whatsapp_url', $invitation->whatsapp_url) }}">
                </div>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px">
            <button type="submit" class="btn btn-gold" style="padding:12px 24px;font-size:14px">
                {{ $isEdit ? 'Simpan Perubahan Undangan' : 'Simpan & Buat Undangan' }}
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
        });
    });
</script>
@endpush
