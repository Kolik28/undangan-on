@extends('admin.layouts.app')

@section('title', 'Dashboard Overview')
@section('page-title', 'Dashboard Overview')

@section('topbar-actions')
    <a href="{{ route('admin.invitations.create') }}" class="btn btn-gold">+ Buat Undangan Baru</a>
@endsection

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Undangan</div>
            <div class="stat-value">{{ $stats['invitations'] }}</div>
            <div class="stat-sub">{{ $stats['active_invitations'] }} aktif</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Foto</div>
            <div class="stat-value">{{ $stats['photos'] }}</div>
            <div class="stat-sub">Galeri &amp; slideshow</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Daftar Tamu</div>
            <div class="stat-value">{{ $stats['guests'] }}</div>
            <div class="stat-sub">Tautan personal ?to=</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Ucapan &amp; RSVP</div>
            <div class="stat-value">{{ $stats['wishes'] }}</div>
            <div class="stat-sub">{{ $stats['hadir'] }} konfirmasi hadir</div>
        </div>
    </div>

    <div class="card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px">
            <h2 class="card-title" style="margin:0">Daftar Undangan Terbaru</h2>
            <a href="{{ route('admin.invitations.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>

        @if ($invitations->isEmpty())
            <p style="color:var(--muted)">Belum ada undangan. Klik tombol <strong>+ Buat Undangan Baru</strong> untuk memulai.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Pasangan</th>
                            <th>URL Undangan</th>
                            <th>Tanggal</th>
                            <th>Statistik</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invitations as $invitation)
                            <tr>
                                <td>
                                    <strong>{{ $invitation->couple_name }}</strong><br>
                                    <span style="font-size:12px;color:var(--muted)">{{ $invitation->groom_nickname }} &amp; {{ $invitation->bride_nickname }}</span>
                                </td>
                                <td>
                                    <a href="{{ url('/'.$invitation->slug.'?to=Tamu+Undangan') }}" target="_blank" style="color:var(--terra);font-weight:600">
                                        /{{ $invitation->slug }} ↗
                                    </a>
                                </td>
                                <td>{{ $invitation->event_date_display ?: '-' }}</td>
                                <td>
                                    <span class="badge badge-amber">{{ $invitation->photos_count }} foto</span>
                                    <span class="badge badge-gray">{{ $invitation->guests_count }} tamu</span>
                                    <span class="badge badge-green">{{ $invitation->wishes_count }} ucapan</span>
                                </td>
                                <td>
                                    @if ($invitation->is_active)
                                        <span class="badge badge-green">Aktif</span>
                                    @else
                                        <span class="badge badge-gray">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display:flex;gap:6px;flex-wrap:wrap">
                                        <a href="{{ route('admin.invitations.edit', $invitation) }}" class="btn btn-sm">Edit</a>
                                        <a href="{{ route('admin.invitations.photos.index', $invitation) }}" class="btn btn-outline btn-sm">Foto</a>
                                        <a href="{{ route('admin.invitations.guests.index', $invitation) }}" class="btn btn-outline btn-sm">Tamu</a>
                                        <a href="{{ route('admin.invitations.wishes.index', $invitation) }}" class="btn btn-outline btn-sm">Ucapan</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
