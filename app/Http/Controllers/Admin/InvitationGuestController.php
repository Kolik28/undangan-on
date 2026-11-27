<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationGuest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvitationGuestController extends Controller
{
    public function index(Invitation $invitation): View
    {
        $guests = $invitation->guests()->paginate(25);

        return view('admin.invitations.guests', compact('invitation', 'guests'));
    }

    public function store(Request $request, Invitation $invitation): RedirectResponse
    {
        if ($request->filled('bulk_names')) {
            $lines = preg_split('/\r\n|\r|\n/', $request->input('bulk_names'));
            $count = 0;

            foreach ($lines as $line) {
                $name = trim($line);
                if ($name === '') {
                    continue;
                }

                $invitation->guests()->create([
                    'name' => mb_substr($name, 0, 150),
                    'category' => $request->input('category') ?: null,
                ]);
                $count++;
            }

            return back()->with('success', "{$count} tamu berhasil ditambahkan.");
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'category' => ['nullable', 'string', 'max:60'],
        ]);

        $invitation->guests()->create($validated);

        return back()->with('success', 'Tamu undangan berhasil ditambahkan.');
    }

    public function destroy(Invitation $invitation, InvitationGuest $guest): RedirectResponse
    {
        abort_unless($guest->invitation_id === $invitation->id, 404);

        $guest->delete();

        return back()->with('success', 'Tamu berhasil dihapus.');
    }
}
