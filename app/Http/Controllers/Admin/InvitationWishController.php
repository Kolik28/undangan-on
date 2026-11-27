<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationWish;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InvitationWishController extends Controller
{
    public function index(Invitation $invitation): View
    {
        $wishes = $invitation->wishes()->paginate(25);

        $counts = [
            'total' => $invitation->wishes()->count(),
            'hadir' => $invitation->wishes()->where('attendance', 'Hadir')->count(),
            'tidak_hadir' => $invitation->wishes()->where('attendance', 'Tidak hadir')->count(),
            'masih_ragu' => $invitation->wishes()->where('attendance', 'Masih Ragu')->count(),
        ];

        return view('admin.invitations.wishes', compact('invitation', 'wishes', 'counts'));
    }

    public function toggle(Invitation $invitation, InvitationWish $wish): RedirectResponse
    {
        abort_unless($wish->invitation_id === $invitation->id, 404);

        $wish->update(['is_approved' => ! $wish->is_approved]);

        return back()->with('success', 'Status tampil ucapan berhasil diperbarui.');
    }

    public function destroy(Invitation $invitation, InvitationWish $wish): RedirectResponse
    {
        abort_unless($wish->invitation_id === $invitation->id, 404);

        $wish->delete();

        return back()->with('success', 'Ucapan berhasil dihapus.');
    }
}
