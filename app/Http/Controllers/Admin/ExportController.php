<?php

namespace App\Http\Controllers\Admin;

use App\Exports\TableExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function __invoke(string $dataset, string $format)
    {
        [$title, $headings, $rows] = match ($dataset) {
            'dokter' => $this->dokterData(),
            'pasien' => $this->pasienData(),
            'obat' => $this->obatData(),
            default => abort(404),
        };

        $filename = $dataset.'-'.now()->format('Ymd-His');

        if ($format === 'excel') {
            return Excel::download(new TableExport($rows, $headings), $filename.'.xlsx');
        }

        if ($format === 'pdf') {
            return Pdf::loadView('admin.exports.pdf', compact('title', 'headings', 'rows'))
                ->setPaper('a4', 'landscape')
                ->download($filename.'.pdf');
        }

        abort(404);
    }

    private function dokterData(): array
    {
        $headings = ['Nama Dokter', 'Email', 'No. KTP', 'No. HP', 'Poli'];
        $rows = User::with('poli')
            ->where('role', 'dokter')
            ->orderBy('nama')
            ->get()
            ->map(fn (User $dokter) => [
                $dokter->nama,
                $dokter->email,
                $dokter->no_ktp,
                $dokter->no_hp,
                $dokter->poli?->nama_poli,
            ])
            ->all();

        return ['Data Dokter', $headings, $rows];
    }

    private function pasienData(): array
    {
        $headings = ['No. Rekam Medis', 'Nama Pasien', 'No. KTP', 'No. HP', 'Alamat', 'Email'];
        $rows = User::where('role', 'pasien')
            ->orderBy('nama')
            ->get()
            ->map(fn (User $pasien) => [
                $pasien->no_rm,
                $pasien->nama,
                $pasien->no_ktp,
                $pasien->no_hp,
                $pasien->alamat,
                $pasien->email,
            ])
            ->all();

        return ['Data Pasien', $headings, $rows];
    }

    private function obatData(): array
    {
        $headings = ['Nama Obat', 'Kemasan', 'Stok', 'Harga (Rp)'];
        $rows = Obat::orderBy('nama_obat')
            ->get()
            ->map(fn (Obat $obat) => [
                $obat->nama_obat,
                $obat->kemasan,
                $obat->stok,
                $obat->harga,
            ])
            ->all();

        return ['Data Obat', $headings, $rows];
    }
}
