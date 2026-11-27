<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\InvitationPhoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InvitationAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_loads_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('JANJI BALI');
    }

    public function test_admin_routes_require_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@janjibali.id',
            'password' => 'password',
        ]);

        $this->post('/login', [
            'email' => 'admin@janjibali.id',
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Overview');
    }

    private function fakePng(string $name): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    public function test_admin_can_create_invitation_with_photo_uploads_and_view_public_page(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/admin/invitations', [
            'couple_name' => 'Rama & Sinta',
            'slug' => 'rama-sinta',
            'is_active' => '1',
            'hero_subtitle' => 'The Wedding Of',
            'guest_greeting' => 'Kepada Yth.',
            'open_button_text' => 'Buka Undangan',
            'opening_badge' => 'Pawiwahan',
            'groom_nickname' => 'Rama',
            'groom_fullname' => 'I Made Rama',
            'bride_nickname' => 'Sinta',
            'bride_fullname' => 'Ni Luh Sinta',
            'event_title' => 'Resepsi',
            'groom_photo' => $this->fakePng('groom.png'),
            'bride_photo' => $this->fakePng('bride.png'),
            'opening_photo' => $this->fakePng('opening.png'),
        ]);

        $invitation = Invitation::where('slug', 'rama-sinta')->firstOrFail();
        $response->assertRedirect(route('admin.invitations.edit', $invitation));

        Storage::disk('public')->assertExists($invitation->groom_photo);
        Storage::disk('public')->assertExists($invitation->bride_photo);
        Storage::disk('public')->assertExists($invitation->opening_photo);

        $this->get('/rama-sinta?to=Bapak+Wayan')
            ->assertOk()
            ->assertSee('Rama &amp; Sinta', false)
            ->assertSee('Bapak Wayan');
    }

    public function test_admin_can_upload_and_delete_gallery_photos(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $invitation = Invitation::create([
            'slug' => 'test-galeri',
            'couple_name' => 'A & B',
            'groom_nickname' => 'A',
            'groom_fullname' => 'A Full',
            'bride_nickname' => 'B',
            'bride_fullname' => 'B Full',
        ]);

        $this->actingAs($user)
            ->post(route('admin.invitations.photos.store', $invitation), [
                'type' => 'gallery',
                'photos' => [
                    $this->fakePng('g1.png'),
                    $this->fakePng('g2.png'),
                ],
            ])
            ->assertRedirect();

        $this->assertSame(2, $invitation->photos()->count());
        $photo = InvitationPhoto::first();
        Storage::disk('public')->assertExists($photo->file_path);

        $this->actingAs($user)
            ->delete(route('admin.invitations.photos.destroy', [$invitation, $photo]))
            ->assertRedirect();

        $this->assertSame(1, $invitation->photos()->count());
        Storage::disk('public')->assertMissing($photo->file_path);
    }

    public function test_admin_can_manage_guests_and_public_can_submit_wishes(): void
    {
        $user = User::factory()->create();
        $invitation = Invitation::create([
            'slug' => 'test-tamu',
            'couple_name' => 'C & D',
            'groom_nickname' => 'C',
            'groom_fullname' => 'C Full',
            'bride_nickname' => 'D',
            'bride_fullname' => 'D Full',
        ]);

        $this->actingAs($user)
            ->post(route('admin.invitations.guests.store', $invitation), [
                'bulk_names' => "Made Satu\nKadek Dua",
                'category' => 'Teman',
            ])
            ->assertRedirect();

        $this->assertSame(2, $invitation->guests()->count());

        $this->postJson(route('undangan.wishes.store', $invitation->slug), [
            'guest_name' => 'Made Satu',
            'message' => 'Selamat menempuh hidup baru!',
            'attendance' => 'Hadir',
        ])->assertCreated()
            ->assertJsonPath('counts.hadir', 1);

        $this->assertSame(1, $invitation->wishes()->count());
    }
}
