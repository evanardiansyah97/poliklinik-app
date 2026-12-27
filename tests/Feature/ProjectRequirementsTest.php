<?php

namespace Tests\Feature;

use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProjectRequirementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_sees_only_own_registration_history_and_exam_details(): void
    {
        $poli = Poli::create(['nama_poli' => 'Poli Umum']);
        $dokter = User::create([
            'nama' => 'Dokter Utama',
            'role' => 'dokter',
            'email' => 'dokter@example.com',
            'password' => 'password',
            'id_poli' => $poli->id,
        ]);
        $patient = User::create([
            'nama' => 'Pasien Utama',
            'role' => 'pasien',
            'email' => 'pasien@example.com',
            'password' => 'password',
        ]);
        $anotherPatient = User::create([
            'nama' => 'Pasien Lain',
            'role' => 'pasien',
            'email' => 'lain@example.com',
            'password' => 'password',
        ]);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
        ]);
        $pendaftaran = DaftarPoli::create([
            'id_pasien' => $patient->id,
            'id_jadwal' => $jadwal->id,
            'tanggal_jadwal' => '2026-12-07',
            'no_antrian' => 3,
        ]);
        DaftarPoli::create([
            'id_pasien' => $patient->id,
            'id_jadwal' => $jadwal->id,
            'tanggal_jadwal' => '2026-12-08',
            'no_antrian' => 1,
        ]);
        $foreignRegistration = DaftarPoli::create([
            'id_pasien' => $anotherPatient->id,
            'id_jadwal' => $jadwal->id,
            'tanggal_jadwal' => '2026-12-07',
            'no_antrian' => 4,
        ]);
        $periksa = Periksa::create([
            'id_daftar_poli' => $pendaftaran->id,
            'tgl_periksa' => '2026-12-07 08:15:00',
            'catatan' => 'Istirahat yang cukup.',
            'biaya_periksa' => 175000,
        ]);
        $obat = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kemasan' => 'Tablet',
            'harga' => 25000,
        ]);
        DetailPeriksa::create([
            'id_periksa' => $periksa->id,
            'id_obat' => $obat->id,
        ]);

        $this->actingAs($patient)
            ->get(route('pasien.riwayat.index'))
            ->assertOk()
            ->assertSee('Poli Umum')
            ->assertSee('Dokter Utama')
            ->assertSee('Sudah diperiksa')
            ->assertSee('Menunggu pemeriksaan')
            ->assertSee('Detail')
            ->assertDontSee('Pasien Lain');

        $this->get(route('pasien.riwayat.show', $pendaftaran))
            ->assertOk()
            ->assertSee('Istirahat yang cukup.')
            ->assertSee('Paracetamol')
            ->assertSee('175.000');

        $this->get(route('pasien.riwayat.show', $foreignRegistration))->assertNotFound();
    }

    public function test_all_roles_can_change_password_from_profile(): void
    {
        foreach (['admin', 'dokter', 'pasien'] as $role) {
            $user = User::create([
                'nama' => ucfirst($role),
                'role' => $role,
                'email' => $role.'@example.com',
                'password' => 'old-password',
            ]);

            $profile = $this->actingAs($user)
                ->get(route('profile.edit'))
                ->assertOk()
                ->assertSee('Ganti Password');

            if ($role === 'admin') {
                $profile->assertSee('Menu Admin')
                    ->assertSee('Manajemen Dokter')
                    ->assertSee('Manajemen Pasien')
                    ->assertSee('Manajemen Obat')
                    ->assertSee(route('profile.edit'), false)
                    ->assertSee('Profil &amp; Ganti Password', false)
                    ->assertSee(route('admin.profile.name.edit'), false)
                    ->assertSee('Ubah Nama');
            } else {
                $profile->assertDontSee('Ubah Nama');
            }

            $this->put(route('profile.password.update'), [
                'current_password' => 'incorrect',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])->assertSessionHasErrors('current_password');

            $this->put(route('profile.password.update'), [
                'current_password' => 'old-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])->assertRedirect(route('profile.edit'));

            $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
        }
    }

    public function test_admin_can_change_name_from_header_menu(): void
    {
        $admin = User::create([
            'nama' => 'Admin Lama',
            'role' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.profile.name.edit'))
            ->assertOk()
            ->assertSee('value="Admin Lama"', false);

        $this->put(route('admin.profile.name.update'), ['nama' => 'Admin Klinik'])
            ->assertRedirect(route('admin.profile.name.edit'))
            ->assertSessionHas('success', 'Nama admin berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'nama' => 'Admin Klinik',
        ]);
    }

    public function test_examination_decrements_medicine_stock_and_rolls_back_if_stock_is_unavailable(): void
    {
        $poli = Poli::create(['nama_poli' => 'Poli Umum']);
        $dokter = User::create([
            'nama' => 'Dokter Utama',
            'role' => 'dokter',
            'email' => 'dokter@example.com',
            'password' => 'password',
            'id_poli' => $poli->id,
        ]);
        $pasien = User::create([
            'nama' => 'Pasien Utama',
            'role' => 'pasien',
            'email' => 'pasien@example.com',
            'password' => 'password',
        ]);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
        ]);
        $pendaftaran = DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'tanggal_jadwal' => '2026-12-07',
            'no_antrian' => 1,
        ]);
        $stokCukup = Obat::create([
            'nama_obat' => 'Obat Stok Cukup',
            'kemasan' => 'Tablet',
            'harga' => 1000,
            'stok' => 1,
        ]);
        $stokHabis = Obat::create([
            'nama_obat' => 'Obat Stok Habis',
            'kemasan' => 'Tablet',
            'harga' => 2000,
            'stok' => 0,
        ]);
        $dataPemeriksaan = [
            'id_daftar_poli' => $pendaftaran->id,
            'obat_json' => json_encode([$stokCukup->id, $stokHabis->id]),
            'catatan' => 'Pemeriksaan',
            'biaya_periksa' => 3000,
        ];

        $this->actingAs($dokter)
            ->get(route('periksa-pasien.create', $pendaftaran->id))
            ->assertOk()
            ->assertSee('Pilih Obat');

        $this->actingAs($dokter)
            ->from(route('periksa-pasien.index'))
            ->post(route('periksa-pasien.store'), $dataPemeriksaan)
            ->assertSessionHasErrors('obat_json');

        $this->assertSame(1, $stokCukup->fresh()->stok);
        $this->assertSame(0, $stokHabis->fresh()->stok);
        $this->assertDatabaseCount('periksa', 0);
        $this->assertDatabaseCount('detail_periksa', 0);

        $stokHabis->update(['stok' => 1]);

        $this->post(route('periksa-pasien.store'), $dataPemeriksaan)
            ->assertRedirect(route('periksa-pasien.index'));

        $this->assertSame(0, $stokCukup->fresh()->stok);
        $this->assertSame(0, $stokHabis->fresh()->stok);
        $this->assertDatabaseCount('periksa', 1);
        $this->assertDatabaseCount('detail_periksa', 2);

        $this->from(route('periksa-pasien.index'))
            ->post(route('periksa-pasien.store'), $dataPemeriksaan)
            ->assertSessionHasErrors('obat_json');

        $this->assertSame(0, $stokCukup->fresh()->stok);
        $this->assertSame(0, $stokHabis->fresh()->stok);
        $this->assertDatabaseCount('periksa', 1);
        $this->assertDatabaseCount('detail_periksa', 2);
    }

    public function test_admin_exports_management_data_to_pdf_and_can_manage_medicine_stock(): void
    {
        $admin = User::create([
            'nama' => 'Admin',
            'role' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->actingAs($admin);

        foreach (['dokter', 'pasien', 'obat'] as $dataset) {
            $this->get(route('admin.export', ['dataset' => $dataset, 'format' => 'excel']))
                ->assertOk()
                ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

            $this->get(route('admin.export', ['dataset' => $dataset, 'format' => 'pdf']))
                ->assertOk()
                ->assertHeader('content-type', 'application/pdf');
        }

        $this->from(route('obat.create'))
            ->post(route('obat.store'), [
                'nama_obat' => 'Stok negatif',
                'kemasan' => 'Tablet',
                'harga' => 12000,
                'stok' => -1,
            ])
            ->assertSessionHasErrors('stok');

        $this->post(route('obat.store'), [
            'nama_obat' => 'Vitamin C',
            'kemasan' => 'Tablet',
            'harga' => 12000,
            'stok' => 45,
        ])->assertRedirect(route('obat.index'));

        $obat = Obat::where('nama_obat', 'Vitamin C')->firstOrFail();
        $this->assertSame(45, $obat->stok);

        $this->get(route('obat.index'))->assertOk()->assertSee('45')->assertSee('12.000');
    }
}
