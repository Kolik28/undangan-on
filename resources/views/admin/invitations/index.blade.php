@extends('admin.layouts.app')

@section('title', 'Kelola Undangan')
@section('page-title', 'Kelola Undangan')

@section('topbar-actions')
    <a href="{{ route('admin.invitations.create') }}" class="btn btn-gold">+ Buat Undangan Baru</a>
@endsection

@section('content')
    <div class="card">
        @if ($invitations->isEmpty())
            <p style="color:var(--muted)">Belum ada undangan yang dibuat.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Pasangan</th>
                            <th>Slug</th>
                            <th>Acara</th>
                            <th>Foto / Tamu / Ucapan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invitations as $invitation)
                            <tr>
                                <td>
                                    <strong>{{ $invitation->couple_name }}</strong><br>
                                    <span style="font-size:12px;color:var(--muted)">{{ $invitation->groom_fullname }} &amp; {{ $invitation->bride_fullname }}</span>
                                </td>
                                <td>
                                    <a href="{{ url('/'.$invitation->slug.'?to=Tamu+Undangan') }}" target="_blank" style="color:var(--terra);font-weight:600">
                                        /{{ $invitation->slug }} ↗
                                    </a>
                                </td>
                                <td>{{ $invitation->event_date_display ?: '-' }}</td>
                                <td>
                                    {{ $invitation->photos_count }} foto · {{ $invitation->guests_count }} tamu · {{ $invitation->wishes_count }} ucapan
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
                                        <form method="POST" action="{{ route('admin.invitations.destroy', $invitation) }}" onsubmit="return confirm('Hapus undangan ini beserta seluruh foto dan datanya?')">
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

            <div style="margin-top:16px">
                {{ $invitations->links() }}
            </div>
        @endif
    </div>
@endsection
