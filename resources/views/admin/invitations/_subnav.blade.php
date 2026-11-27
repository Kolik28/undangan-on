@if ($invitation->exists)
    <div class="subnav">
        <a href="{{ route('admin.invitations.edit', $invitation) }}" class="{{ request()->routeIs('admin.invitations.edit') ? 'active' : '' }}">
            Detail &amp; Konten
        </a>
        <a href="{{ route('admin.invitations.photos.index', $invitation) }}" class="{{ request()->routeIs('admin.invitations.photos.*') ? 'active' : '' }}">
            Galeri &amp; Slideshow Foto
        </a>
        <a href="{{ route('admin.invitations.guests.index', $invitation) }}" class="{{ request()->routeIs('admin.invitations.guests.*') ? 'active' : '' }}">
            Daftar Tamu &amp; Link WA
        </a>
        <a href="{{ route('admin.invitations.wishes.index', $invitation) }}" class="{{ request()->routeIs('admin.invitations.wishes.*') ? 'active' : '' }}">
            Ucapan &amp; RSVP
        </a>
        <a href="{{ url('/'.$invitation->slug.'?to=Tamu+Undangan') }}" target="_blank" style="margin-left:auto;background:var(--gold);color:#142d27">
            Preview Undangan ↗
        </a>
    </div>
@endif
