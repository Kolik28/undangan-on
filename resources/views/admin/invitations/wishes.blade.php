@extends('admin.layouts.app')

@section('title', 'Ucapan & RSVP: '.$invitation->couple_name)
@section('page-title', 'Ucapan & RSVP: '.$invitation->couple_name)

@section('topbar-actions')
    <a href="{{ route('admin.invitations.edit', $invitation) }}" class="btn btn-outline">← Kembali ke Detail</a>
@endsection

@section('content')
    @include('admin.invitations._subnav', ['invitation' => $invitation])

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Ucapan</div>
            <div class="stat-value">{{ $counts['total'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Hadir</div>
            <div class="stat-value" style="color:#1a6339">{{ $counts['hadir'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Tidak Hadir</div>
            <div class="stat-value" style="color:#993224">{{ $counts['tidak_hadir'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Masih Ragu</div>
            <div class="stat-value" style="color:#8c5e14">{{ $counts['masih_ragu'] }}</div>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Daftar Ucapan Tamu</h2>
        @if ($wishes->isEmpty())
            <p style="color:var(--muted)">Belum ada ucapan yang masuk dari halaman undangan.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Ucapan</th>
                            <th>Kehadiran</th>
                            <th>Status</th>
                            <th>Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($wishes as $wish)
                            <tr>
                                <td><strong>{{ $wish->guest_name }}</strong></td>
                                <td style="max-width:360px">{{ $wish->message }}</td>
                                <td>
                                    @if ($wish->attendance === 'Hadir')
                                        <span class="badge badge-green">Hadir</span>
                                    @elseif ($wish->attendance === 'Tidak hadir')
                                        <span class="badge badge-red">Tidak hadir</span>
                                    @else
                                        <span class="badge badge-amber">Masih Ragu</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $wish->is_approved ? 'badge-green' : 'badge-gray' }}">
                                        {{ $wish->is_approved ? 'Tampil' : 'Disembunyikan' }}
                                    </span>
                                </td>
                                <td style="font-size:12px;color:var(--muted)">{{ $wish->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <div style="display:flex;gap:6px">
                                        <form method="POST" action="{{ route('admin.invitations.wishes.toggle', [$invitation, $wish]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-outline btn-sm">
                                                {{ $wish->is_approved ? 'Sembunyikan' : 'Tampilkan' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.invitations.wishes.destroy', [$invitation, $wish]) }}" onsubmit="return confirm('Hapus ucapan ini?')">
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
            <div style="margin-top:16px">{{ $wishes->links() }}</div>
        @endif
    </div>
@endsection
