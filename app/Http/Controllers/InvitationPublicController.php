<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\InvitationWish;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationPublicController extends Controller
{
    public function show(Request $request, string $slug): View
    {
        $invitation = Invitation::with(['photos', 'approvedWishes'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $guestName = trim((string) $request->query('to', ''));
        if ($guestName === '') {
            $guestName = 'Tamu Undangan';
        }

        $wishes = $invitation->approvedWishes;
        $attendanceCounts = [
            'hadir' => $wishes->where('attendance', 'Hadir')->count(),
            'tidak_hadir' => $wishes->where('attendance', 'Tidak hadir')->count(),
            'masih_ragu' => $wishes->where('attendance', 'Masih Ragu')->count(),
        ];

        return view('invitasion.invitasion', compact('invitation', 'guestName', 'wishes', 'attendanceCounts'));
    }

    public function storeWish(Request $request, string $slug): JsonResponse|RedirectResponse
    {
        $invitation = Invitation::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:2', 'max:1000'],
            'attendance' => ['required', 'string', Rule::in(InvitationWish::ATTENDANCES)],
        ]);

        $wish = $invitation->wishes()->create([
            'guest_name' => $validated['guest_name'],
            'message' => $validated['message'],
            'attendance' => $validated['attendance'],
            'is_approved' => true,
        ]);

        if ($request->expectsJson()) {
            $approved = $invitation->approvedWishes()->get();

            return response()->json([
                'message' => 'Terima kasih! Ucapan dan konfirmasi kehadiran Anda telah tersimpan.',
                'wish' => [
                    'id' => $wish->id,
                    'guest_name' => $wish->guest_name,
                    'message' => $wish->message,
                    'attendance' => $wish->attendance,
                    'created_at_human' => $wish->created_at->diffForHumans(),
                ],
                'counts' => [
                    'total' => $approved->count(),
                    'hadir' => $approved->where('attendance', 'Hadir')->count(),
                    'tidak_hadir' => $approved->where('attendance', 'Tidak hadir')->count(),
                    'masih_ragu' => $approved->where('attendance', 'Masih Ragu')->count(),
                ],
            ], 201);
        }

        return back()->with('wish_success', 'Terima kasih! Ucapan Anda telah dikirim.');
    }
}
