<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        $obats = Obat::all();
        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_daftar_poli' => ['required', 'integer', 'exists:daftar_poli,id'],
            'obat_json' => ['required', 'json'],
            'catatan' => ['nullable', 'string'],
            'biaya_periksa' => ['required', 'integer'],
        ]);

        $obatIds = json_decode($validated['obat_json'], true);

        if (! is_array($obatIds) || ! array_is_list($obatIds)) {
            throw ValidationException::withMessages([
                'obat_json' => 'Daftar obat tidak valid.',
            ]);
        }

        $obatValidation = Validator::make(
            ['obat_ids' => $obatIds],
            [
                'obat_ids' => ['present', 'array'],
                'obat_ids.*' => ['required', 'integer', 'distinct', 'exists:obat,id'],
            ],
        );

        if ($obatValidation->fails()) {
            throw ValidationException::withMessages([
                'obat_json' => 'Daftar obat tidak valid.',
            ]);
        }

        DB::transaction(function () use ($validated, $obatIds) {
            $obats = Obat::query()
                ->whereIn('id', $obatIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($obats->count() !== count($obatIds)) {
                throw ValidationException::withMessages([
                    'obat_json' => 'Salah satu obat yang dipilih sudah tidak tersedia.',
                ]);
            }

            $periksa = Periksa::create([
                'id_daftar_poli' => $validated['id_daftar_poli'],
                'tgl_periksa' => now(),
                'catatan' => $validated['catatan'] ?? null,
                'biaya_periksa' => $validated['biaya_periksa'] + 150000,
            ]);

            foreach ($obatIds as $idObat) {
                $obat = $obats->get($idObat);

                if (! $obat || $obat->stok < 1) {
                    $namaObat = $obat ? $obat->nama_obat : 'yang dipilih';

                    throw ValidationException::withMessages([
                        'obat_json' => "Stok obat {$namaObat} tidak mencukupi.",
                    ]);
                }

                $stokDikurangi = Obat::query()
                    ->whereKey($idObat)
                    ->where('stok', '>', 0)
                    ->decrement('stok');

                if ($stokDikurangi !== 1) {
                    throw ValidationException::withMessages([
                        'obat_json' => "Stok obat {$obat->nama_obat} tidak mencukupi.",
                    ]);
                }

                DetailPeriksa::create([
                    'id_periksa' => $periksa->id,
                    'id_obat' => $idObat,
                ]);
            }
        });

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Data periksa berhasil disimpan.');
    }
}