@extends('admin.layouts.app')

@section('title', 'Daftar Tamu: '.$invitation->couple_name)
@section('page-title', 'Tamu: '.$invitation->couple_name)

@section('topbar-actions')
    <a href="{{ route('admin.invitations.edit', $invitation) }}" class="btn btn-outline">← Kembali ke Detail</a>
@endsection

@section('content')
    @include('admin.invitations._subnav', ['invitation' => $invitation])

    <div class="form-grid" style="align-items:start">
        <div class="card">
            <h2 class="card-title">Tambah Tamu Satuan</h2>
            <form method="POST" action="{{ route('admin.invitations.guests.store', $invitation) }}">
                @csrf
                <div class="field" style="margin-bottom:12px">
                    <label for="name">Nama Tamu *</label>
                    <input id="name" type="text" name="name" required placeholder="Bapak Wayan Sudira & Keluarga">
                </div>
                <div class="field" style="margin-bottom:12px">
                    <label for="phone">No. WhatsApp (Opsional)</label>
                    <input id="phone" type="text" name="phone" placeholder="081234567890">
                </div>
                <div class="field" style="margin-bottom:16px">
                    <label for="category">Kategori (Opsional)</label>
                    <input id="category" type="text" name="category" placeholder="Keluarga / Teman Kantor / VIP">
                </div>
                <button type="submit" class="btn btn-gold">Tambah Tamu</button>
            </form>
        </div>

        <div class="card">
            <h2 class="card-title">Tambah Banyak Tamu Sekaligus</h2>
            <form method="POST" action="{{ route('admin.invitations.guests.store', $invitation) }}">
                @csrf
                <div class="field" style="margin-bottom:12px">
                    <label for="bulk_names">Daftar Nama (Satu nama per baris)</label>
                    <textarea id="bulk_names" name="bulk_names" rows="5" placeholder="Made Wirawan&#10;Kadek Sari & Pasangan&#10;Komang Budi"></textarea>
                </div>
                <div class="field" style="margin-bottom:16px">
                    <label for="bulk_category">Kategori Bersama (Opsional)</label>
                    <input id="bulk_category" type="text" name="category" placeholder="Teman Kuliah">
                </div>
                <button type="submit" class="btn">Import Daftar Nama</button>
            </form>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Daftar Tamu &amp; Tautan Undangan Personal</h2>
        @if ($guests->isEmpty())
            <p style="color:var(--muted)">Belum ada tamu yang ditambahkan.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Tamu</th>
                            <th>Kategori</th>
                            <th>Link Undangan (?to=)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($guests as $guest)
                            @php $shareUrl = $guest->shareUrl(); @endphp
                            <tr>
                                <td>
                                    <strong>{{ $guest->name }}</strong>
                                    @if ($guest->phone)
                                        <br><span style="font-size:12px;color:var(--muted)">{{ $guest->phone }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($guest->category)
                                        <span class="badge badge-amber">{{ $guest->category }}</span>
                                    @else
                                        <span style="color:var(--muted)">-</span>
                                    @endif
                                </td>
                                <td>
                                    <input type="text" readonly value="{{ $shareUrl }}" style="width:100%;max-width:320px;padding:6px 8px;border:1px solid var(--border);border-radius:4px;font-size:12px;background:#faf7f0" onclick="this.select()">
                                </td>
                                <td>
                                    <div style="display:flex;gap:6px;flex-wrap:wrap">
                                        <button type="button" class="btn btn-outline btn-sm" onclick="copyShareLink(this, @js($shareUrl))">Salin Link</button>
                                        <a href="{{ $guest->whatsappShareUrl() }}" target="_blank" class="btn btn-sm" style="background:#1e9d63">Kirim WA ↗</a>
                                        <form method="POST" action="{{ route('admin.invitations.guests.destroy', [$invitation, $guest]) }}" onsubmit="return confirm('Hapus tamu ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top:16px">{{ $guests->links() }}</div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    function copyShareLink(btn, url) {
        navigator.clipboard.writeText(url).then(() => {
            const orig = btn.textContent;
            btn.textContent = 'Tersalin!';
            setTimeout(() => btn.textContent = orig, 1500);
        });
    }
</script>
@endpush
