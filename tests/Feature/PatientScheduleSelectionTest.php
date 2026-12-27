<?php

namespace Tests\Feature;

use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PatientScheduleSelectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_sees_schedules_for_selected_poli_and_cannot_submit_another_polis_schedule(): void
    {
        Carbon::setTestNow('2026-12-01 10:00:00');

        $poli = Poli::create(['nama_poli' => 'Poli Umum']);
        $poliLain = Poli::create(['nama_poli' => 'Poli Gigi']);
        $dokter = User::create([
            'nama' => 'Dokter Umum',
            'role' => 'dokter',
            'email' => 'dokter@example.com',
            'password' => 'password',
            'id_poli' => $poli->id,
        ]);
        $pasien = User::create([
            'nama' => 'Pasien',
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

        $this->actingAs($pasien)
            ->get(route('pasien.daftar'))
            ->assertOk()
            ->assertSee('data-poli-id="'.$poli->id.'"', false)
            ->assertSee('Senin | 08:00 - 12:00');

        $this->post(route('pasien.daftar.submit'), [
            'id_pasien' => $pasien->id,
            'id_poli' => $poliLain->id,
            'id_jadwal' => $jadwal->id,
        ])
            ->assertRedirect()
            ->assertSessionHasErrors('id_jadwal');

        $this->post(route('pasien.daftar.submit'), [
            'id_pasien' => $pasien->id,
            'id_poli' => $poli->id,
            'id_jadwal' => $jadwal->id,
        ])
            ->assertRedirect()
            ->assertSessionHas('message');

        $this->assertSame(1, DaftarPoli::where('id_jadwal', $jadwal->id)->count());
        $this->assertSame(
            '2026-12-07',
            DaftarPoli::where('id_jadwal', $jadwal->id)->value('tanggal_jadwal')->toDateString()
        );

        Carbon::setTestNow();
    }
}
