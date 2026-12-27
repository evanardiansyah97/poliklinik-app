<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class PoliController extends Controller
{
    public function get()
    {
        $user = Auth::user();
        $polis = Poli::all();
        $jadwal = JadwalPeriksa::with('dokter', 'dokter.poli')
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get()
            ->unique(function ($item) {
                return $item->id_dokter.'|'.$item->hari.'|'.$item->jam_mulai.'|'.$item->jam_selesai;
            })
            ->values();

        return view('pasien.daftar', [
            'user' => $user,
            'polis' => $polis,
            'jadwals' => $jadwal,
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'id_poli' => 'required|exists:poli,id',
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan' => 'nullable|string',
            'id_pasien' => 'required|exists:users,id',
        ]);

        $user = Auth::user();
        if (! $user || (int) $request->id_pasien !== (int) $user->id) {
            return back()
                ->withErrors(['id_pasien' => 'Data pasien tidak valid.'])
                ->withInput();
        }

        $jadwal = JadwalPeriksa::whereKey($request->id_jadwal)
            ->whereHas('dokter', fn ($query) => $query->where('id_poli', $request->id_poli))
            ->first();

        if (! $jadwal) {
            return back()
                ->withErrors(['id_jadwal' => 'Jadwal yang dipilih tidak sesuai dengan poli yang dipilih.'])
                ->withInput();
        }

        $jumlahSudahDaftar = DaftarPoli::where('id_jadwal', $request->id_jadwal)->count();

        $pendaftaran = DaftarPoli::create([
            'id_pasien' => $user->id,
            'id_jadwal' => $request->id_jadwal,
            'tanggal_jadwal' => $this->tanggalJadwalBerikutnya($jadwal),
            'keluhan' => $request->keluhan,
            'no_antrian' => $jumlahSudahDaftar + 1,
        ]);

        return redirect()
            ->back()
            ->with('message', 'Berhasil Mendaftar ke Poli. Nomor Antrean Anda: '.$pendaftaran->no_antrian)
            ->with('no_antrian', $pendaftaran->no_antrian)
            ->with('type', 'success');
    }

    private function tanggalJadwalBerikutnya(JadwalPeriksa $jadwal): string
    {
        $hari = [
            'Senin' => Carbon::MONDAY,
            'Selasa' => Carbon::TUESDAY,
            'Rabu' => Carbon::WEDNESDAY,
            'Kamis' => Carbon::THURSDAY,
            'Jumat' => Carbon::FRIDAY,
            'Sabtu' => Carbon::SATURDAY,
            'Minggu' => Carbon::SUNDAY,
        ];

        $targetDay = $hari[$jadwal->hari] ?? null;
        abort_if($targetDay === null, 422, 'Hari jadwal tidak valid.');

        $now = Carbon::now();
        $daysUntil = ($targetDay - $now->dayOfWeekIso + 7) % 7;
        $tanggal = $now->copy()->startOfDay()->addDays($daysUntil);

        if ($daysUntil === 0 && $now->format('H:i:s') >= $jadwal->jam_selesai) {
            $tanggal->addWeek();
        }

        return $tanggal->toDateString();
    }
}
