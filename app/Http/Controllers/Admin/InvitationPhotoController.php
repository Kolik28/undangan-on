<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationPhotoController extends Controller
{
    public function index(Invitation $invitation): View
    {
        $photosByType = $invitation->photos()
            ->get()
            ->groupBy('type');

        return view('admin.invitations.photos', [
            'invitation' => $invitation,
            'photosByType' => $photosByType,
            'types' => InvitationPhoto::TYPES,
        ]);
    }

    public function store(Request $request, Invitation $invitation): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'string', Rule::in(array_keys(InvitationPhoto::TYPES))],
            'photos' => ['required', 'array', 'min:1'],
            'photos.*' => ['required', 'image', 'max:5120'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $maxOrder = (int) $invitation->photos()
            ->where('type', $validated['type'])
            ->max('sort_order');

        foreach ($request->file('photos') as $file) {
            $maxOrder++;
            $path = $file->store("invitations/{$invitation->id}/{$validated['type']}", 'public');

            $invitation->photos()->create([
                'type' => $validated['type'],
                'file_path' => $path,
                'caption' => $validated['caption'] ?? null,
                'sort_order' => $maxOrder,
            ]);
        }

        return back()->with('success', count($request->file('photos')).' foto berhasil diunggah.');
    }

    public function destroy(Invitation $invitation, InvitationPhoto $photo): RedirectResponse
    {
        abort_unless($photo->invitation_id === $invitation->id, 404);

        Storage::disk('public')->delete($photo->file_path);
        $photo->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }
}
