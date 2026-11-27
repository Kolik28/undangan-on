<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationGuest;
use App\Models\InvitationPhoto;
use App\Models\InvitationWish;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $invitations = Invitation::withCount(['photos', 'guests', 'wishes'])
            ->latest()
            ->get();

        $stats = [
            'invitations' => $invitations->count(),
            'active_invitations' => $invitations->where('is_active', true)->count(),
            'photos' => InvitationPhoto::count(),
            'guests' => InvitationGuest::count(),
            'wishes' => InvitationWish::count(),
            'hadir' => InvitationWish::where('attendance', 'Hadir')->count(),
        ];

        return view('admin.dashboard', compact('invitations', 'stats'));
    }
}
