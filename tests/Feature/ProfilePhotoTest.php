<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_upload_profile_photo(): void
    {
        Storage::fake('public');

        $user = User::create([
            'nama' => 'Pasien Foto',
            'role' => 'pasien',
            'email' => 'foto@example.com',
            'password' => 'password',
        ]);

        $jpeg = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $file = UploadedFile::fake()->createWithContent('profil.png', $jpeg)->mimeType('image/png');

        $this->actingAs($user)
            ->post(route('profile.photo.update'), ['foto' => $file])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success', 'Foto profil berhasil diperbarui.');

        $user->refresh();
        $this->assertNotNull($user->foto);
        Storage::disk('public')->assertExists($user->foto);
    }

    public function test_profile_photo_editor_uses_a_draggable_popup(): void
    {
        $user = User::create([
            'nama' => 'Pasien Geser',
            'role' => 'pasien',
            'email' => 'geser@example.com',
            'password' => 'password',
            'foto' => 'profile-photos/contoh.png',
        ]);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Atur Posisi Foto')
            ->assertSee('photo-drag-area', false)
            ->assertDontSee('Geser Posisi Foto');
    }

    public function test_user_can_upload_profile_photo_with_position(): void
    {
        Storage::fake('public');

        $user = User::create([
            'nama' => 'Pasien Foto Posisi',
            'role' => 'pasien',
            'email' => 'foto.posisi@example.com',
            'password' => 'password',
        ]);

        $jpeg = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $file = UploadedFile::fake()->createWithContent('profil.jpg', $jpeg)->mimeType('image/jpeg');

        $this->actingAs($user)
            ->post(route('profile.photo.update'), [
                'foto' => $file,
                'foto_x' => 75,
                'foto_y' => 30,
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertSame('75% 30%', $user->fresh()->foto_posisi);
    }

}
