<?php

use App\Http\Controllers\Admin\AdminPoliController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Dokter\PeriksaPasienController;
use App\Http\Controllers\Dokter\RiwayatPasienController;
use App\Http\Controllers\Pasien\PoliController;
use App\Http\Controllers\Pasien\RiwayatPendaftaranController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SwaggerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/swagger', [SwaggerController::class, 'index'])->name('swagger.index');
Route::get('/swagger/openapi.json', [SwaggerController::class, 'spec'])->name('swagger.spec');
Route::redirect('/api/documentation', '/swagger');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/account', [ProfileController::class, 'updateAccount'])->name('profile.account.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('admin.dashboard');
    Route::get('/profile/name', [ProfileController::class, 'editName'])->name('admin.profile.name.edit');
    Route::put('/profile/name', [ProfileController::class, 'updateName'])->name('admin.profile.name.update');
    Route::get('/export/{dataset}/{format}', ExportController::class)
        ->whereIn('dataset', ['dokter', 'pasien', 'obat'])
        ->whereIn('format', ['excel', 'pdf'])
        ->name('admin.export');

    Route::resource('polis', AdminPoliController::class)->except('show');
    Route::resource('dokter', DokterController::class)->except('show');
    Route::resource('pasien', PasienController::class)->except('show');
    Route::resource('obat', ObatController::class);
});

Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        return view('pasien.dashboard', compact('user'));
    })->name('pasien.dashboard');

    Route::get('/antrean', function (\Illuminate\Http\Request $request) {
        $user = auth()->user();
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');
        $poliId = (string) $request->query('id_poli', '');

        $polis = \App\Models\Poli::orderBy('nama_poli')->get();

        $semuaAntrean = \App\Models\DaftarPoli::where('id_pasien', $user->id)
            ->with(['jadwalPeriksa.dokter.poli', 'periksa'])
            ->orderByDesc('created_at')
            ->get();

        $antreanAktif = $semuaAntrean->first(fn ($item) => $item->periksa === null)
            ?? $semuaAntrean->first();

        $antreans = $semuaAntrean->filter(function ($item) use ($search, $status, $poliId) {
            if ($status === 'selesai' && $item->periksa === null) {
                return false;
            }
            if ($status === 'menunggu' && $item->periksa !== null) {
                return false;
            }
            if ($poliId !== '' && (string) ($item->jadwalPeriksa?->dokter?->id_poli ?? '') !== $poliId) {
                return false;
            }
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $poli = mb_strtolower($item->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '');
                $dokter = mb_strtolower($item->jadwalPeriksa?->dokter?->nama ?? '');
                $noAntrian = (string) $item->no_antrian;

                return str_contains($poli, $needle)
                    || str_contains($dokter, $needle)
                    || str_contains($noAntrian, $needle);
            }

            return true;
        })->values();

        return view('pasien.antrean', compact('user', 'polis', 'antreanAktif', 'antreans', 'search', 'status', 'poliId'));
    })->name('pasien.antrean');

    Route::get('/rekam-medis', function (\Illuminate\Http\Request $request) {
        $user = auth()->user();
        $search = trim((string) $request->query('search', ''));
        $poliId = (string) $request->query('id_poli', '');
        $tanggal = (string) $request->query('tanggal', '');

        $polis = \App\Models\Poli::orderBy('nama_poli')->get();

        $totalPemeriksaan = \App\Models\DaftarPoli::where('id_pasien', $user->id)
            ->whereHas('periksa')
            ->count();

        $rekamMedis = \App\Models\DaftarPoli::where('id_pasien', $user->id)
            ->whereHas('periksa')
            ->with(['jadwalPeriksa.dokter.poli', 'periksa.detailPeriksas.obat'])
            ->when($poliId !== '', function ($query) use ($poliId) {
                $query->whereHas('jadwalPeriksa.dokter', fn ($dq) => $dq->where('id_poli', $poliId));
            })
            ->when($tanggal !== '', function ($query) use ($tanggal) {
                $query->whereHas('periksa', fn ($pq) => $pq->whereDate('tgl_periksa', $tanggal));
            })
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where(function ($q) use ($like) {
                    $q->whereHas('periksa', fn ($pq) => $pq->where('catatan', 'like', $like))
                        ->orWhereHas('jadwalPeriksa.dokter', function ($dq) use ($like) {
                            $dq->where('nama', 'like', $like)
                                ->orWhereHas('poli', fn ($pq) => $pq->where('nama_poli', 'like', $like));
                        });
                });
            })
            ->orderByDesc('created_at')
            ->get();

        return view('pasien.rekam-medis', compact('user', 'polis', 'rekamMedis', 'totalPemeriksaan', 'search', 'poliId', 'tanggal'));
    })->name('pasien.rekam-medis');

    Route::get('/daftar', [PoliController::class, 'get'])->name('pasien.daftar');

    Route::post('/daftar', [PoliController::class, 'submit'])
        ->name('pasien.daftar.submit');

    Route::get('/riwayat', [RiwayatPendaftaranController::class, 'index'])
        ->name('pasien.riwayat.index');

    Route::get('/riwayat/{pendaftaran}', [RiwayatPendaftaranController::class, 'show'])
        ->name('pasien.riwayat.show');
});

Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function () {
    Route::get('/dashboard', function () {
        return view('dokter.dashboard');
    })->name('dokter.dashboard');

    Route::resource('jadwal-periksa', JadwalPeriksaController::class);

    Route::get('/periksa-pasien', [PeriksaPasienController::class, 'index'])
        ->name('periksa-pasien.index');

    Route::get('/periksa-pasien/{id}', [PeriksaPasienController::class, 'create'])
        ->name('periksa-pasien.create');

    Route::post('/periksa-pasien', [PeriksaPasienController::class, 'store'])
        ->name('periksa-pasien.store');

    Route::get('/riwayat-pasien', [RiwayatPasienController::class, 'index'])
        ->name('riwayat-pasien.index');

    Route::get('/riwayat-pasien/{id}', [RiwayatPasienController::class, 'show'])
        ->name('riwayat-pasien.show');
});
