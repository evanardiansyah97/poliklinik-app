<x-layouts.app title="Detail Pemeriksaan">
    @php
        $jadwal = $pendaftaran->jadwalPeriksa;
        $dokter = $jadwal?->dokter;
        $periksa = $pendaftaran->periksa;
    @endphp

    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('pasien.riwayat.index') }}" class="btn btn-ghost btn-sm">Kembali ke riwayat</a>
        <h1 class="text-2xl font-bold text-slate-800">Detail Pemeriksaan</h1>
    </div>

    <div class="mb-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-bold text-slate-800">Informasi Pendaftaran</h2>
        <dl class="grid gap-3 text-sm sm:grid-cols-2">
            <div><dt class="text-slate-500">Poli</dt><dd class="font-semibold">{{ $dokter?->poli?->nama_poli ?? '-' }}</dd></div>
            <div><dt class="text-slate-500">Dokter</dt><dd class="font-semibold">{{ $dokter?->nama ?? '-' }}</dd></div>
            <div><dt class="text-slate-500">Tanggal jadwal</dt><dd>{{ $pendaftaran->tanggal_jadwal
                ? \Illuminate\Support\Carbon::parse($pendaftaran->tanggal_jadwal)->format('d/m/Y')
                : $pendaftaran->created_at?->format('d/m/Y') }}</dd></div>
            <div><dt class="text-slate-500">Nomor antrian</dt><dd>{{ $pendaftaran->no_antrian }}</dd></div>
            <div><dt class="text-slate-500">Tanggal diperiksa</dt><dd>{{ \Illuminate\Support\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') }}</dd></div>
        </dl>
    </div>

    <div class="mb-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-3 font-bold text-slate-800">Catatan Dokter</h2>
        <p class="whitespace-pre-line text-sm text-slate-700">{{ $periksa->catatan ?: 'Tidak ada catatan.' }}</p>
    </div>

    <div class="mb-5 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <h2 class="px-6 pt-5 font-bold text-slate-800">Daftar Obat</h2>
        <table class="table w-full">
            <thead><tr><th>Nama Obat</th><th>Kemasan</th><th class="text-right">Harga</th></tr></thead>
            <tbody>
                @forelse ($periksa->detailPeriksas as $detail)
                    <tr>
                        <td>{{ $detail->obat?->nama_obat ?? '-' }}</td>
                        <td>{{ $detail->obat?->kemasan ?? '-' }}</td>
                        <td class="text-right">Rp {{ number_format($detail->obat?->harga ?? 0, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-slate-500">Tidak ada obat yang diresepkan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between rounded-2xl bg-indigo-50 p-6">
        <span class="font-bold text-slate-700">Total Biaya</span>
        <span class="text-xl font-bold text-[#2d4499]">Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}</span>
    </div>
</x-layouts.app>
