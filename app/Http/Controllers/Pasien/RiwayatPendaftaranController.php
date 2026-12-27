<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatPendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');
        $poliId = (string) $request->query('id_poli', '');
        $tanggal = (string) $request->query('tanggal', '');

        $polis = Poli::orderBy('nama_poli')->get();

        $pendaftarans = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksa.detailPeriksas.obat',
            ])
            ->when($status === 'selesai', fn ($query) => $query->whereHas('periksa'))
            ->when($status === 'menunggu', fn ($query) => $query->whereDoesntHave('periksa'))
            ->when($poliId !== '', function ($query) use ($poliId) {
                $query->whereHas('jadwalPeriksa.dokter', fn ($dq) => $dq->where('id_poli', $poliId));
            })
            ->when($tanggal !== '', fn ($query) => $query->whereDate('tanggal_jadwal', $tanggal))
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('no_antrian', 'like', $like)
                        ->orWhere('keluhan', 'like', $like)
                        ->orWhereHas('jadwalPeriksa.dokter', function ($dq) use ($like) {
                            $dq->where('nama', 'like', $like)
                                ->orWhereHas('poli', fn ($pq) => $pq->where('nama_poli', 'like', $like));
                        });
                });
            })
            ->orderByDesc('created_at')
            ->get();

        return view('pasien.riwayat.index', compact('pendaftarans', 'polis', 'search', 'status', 'poliId', 'tanggal'));
    }

    public function show(DaftarPoli $pendaftaran)
    {
        abort_unless((int) $pendaftaran->id_pasien === (int) Auth::id(), 404);

        $pendaftaran->load([
            'jadwalPeriksa.dokter.poli',
            'periksa.detailPeriksas.obat',
        ]);

        abort_unless($pendaftaran->periksa, 404);

        return view('pasien.riwayat.show', compact('pendaftaran'));
    }
}
