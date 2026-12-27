<?php

namespace Tests\Feature;

use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_update_profile_without_changing_hidden_details(): void
    {
        $patient = User::create([
            'nama' => 'Pasien Lama',
            'alamat' => 'Alamat Lama',
            'no_ktp' => '1234567890123456',
            'no_hp' => '081234567890',
            'no_rm' => '202612-001',
            'role' => 'pasien',
            'email' => 'pasien@example.com',
            'password' => 'password',
        ]);

        $this->actingAs($patient)
            ->put(route('profile.account.update'), [
                'nama' => 'Pasien Baru',
                'alamat' => 'Alamat Baru',
                'no_ktp' => '0123456789012345',
                'no_hp' => '081234567891',
                'no_rm' => 'RM-UBAH-001',
                'email' => 'pasien.baru@example.com',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success', 'Informasi profil berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id' => $patient->id,
            'nama' => 'Pasien Baru',
            'alamat' => 'Alamat Lama',
            'no_ktp' => '1234567890123456',
            'no_hp' => '081234567891',
            'no_rm' => '202612-001',
            'email' => 'pasien.baru@example.com',
            'role' => 'pasien',
        ]);

        $this->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Informasi Profil')
            ->assertDontSee('No. KTP')
            ->assertDontSee('No. Rekam Medis')
            ->assertDontSee('Alamat');
    }

    public function test_doctor_can_update_account_information_but_not_assigned_poli(): void
    {
        $assignedPoli = Poli::create(['nama_poli' => 'Poli Umum']);
        $otherPoli = Poli::create(['nama_poli' => 'Poli Anak']);
        $doctor = User::create([
            'nama' => 'Dokter Lama',
            'role' => 'dokter',
            'email' => 'dokter@example.com',
            'password' => 'password',
            'id_poli' => $assignedPoli->id,
        ]);

        $this->actingAs($doctor)
            ->put(route('profile.account.update'), [
                'nama' => 'Dokter Baru',
                'alamat' => 'Alamat Dokter',
                'no_ktp' => '1234567890123456',
                'no_hp' => '081234567890',
                'email' => 'dokter.baru@example.com',
                'id_poli' => $otherPoli->id,
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $doctor->id,
            'nama' => 'Dokter Baru',
            'email' => 'dokter.baru@example.com',
            'id_poli' => $assignedPoli->id,
        ]);

        $this->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Poli Umum')
            ->assertSee('Informasi Profil')
            ->assertDontSee('No. KTP')
            ->assertDontSee('Alamat')
            ->assertSee('href="'.route('profile.edit').'"', false)
            ->assertSee('aria-label="Buka profil"', false);
    }

    public function test_admin_can_update_account_information(): void
    {
        $admin = User::create([
            'nama' => 'Admin Lama',
            'role' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->actingAs($admin)
            ->put(route('profile.account.update'), [
                'nama' => 'Admin Baru',
                'email' => 'admin.baru@example.com',
                'no_hp' => '081234567890',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'nama' => 'Admin Baru',
            'email' => 'admin.baru@example.com',
            'role' => 'admin',
        ]);
    }
}
