<x-layouts.app title="Riwayat Pendaftaran Poli">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Riwayat Pendaftaran Poli</h1>
            <p class="mt-1 text-sm text-slate-600">Daftar pendaftaran dan status pemeriksaan Anda, terbaru terlebih dahulu.</p>
        </div>
        <div class="rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm">
            <span class="text-slate-600">No. Rekam Medis:</span>
            <strong class="ml-1 text-[#2d4499]">{{ auth()->user()->no_rm ?: '-' }}</strong>
        </div>
    </div>

    @php
        $hasFilter = !empty($search) || !empty($status) || !empty($poliId) || !empty($tanggal);
    @endphp
    <form method="GET" action="{{ route('pasien.riwayat.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <label class="input input-bordered flex items-center gap-2 w-full sm:max-w-xs bg-white">
            <i class="fas fa-magnifying-glass text-slate-400 text-sm"></i>
            <input type="search" name="search" value="{{ $search ?? '' }}"
                placeholder="Cari poli, dokter, keluhan..." class="grow">
        </label>
        <select name="status" class="select select-bordered bg-white">
            <option value="">Semua Status</option>
            <option value="menunggu" @selected(($status ?? '') === 'menunggu')>Menunggu pemeriksaan</option>
            <option value="selesai" @selected(($status ?? '') === 'selesai')>Sudah diperiksa</option>
        </select>
        <select name="id_poli" class="select select-bordered bg-white">
            <option value="">Semua Poli</option>
            @foreach ($polis as $poli)
                <option value="{{ $poli->id }}" @selected(($poliId ?? '') == $poli->id)>{{ $poli->nama_poli }}</option>
            @endforeach
        </select>
        <input type="date" name="tanggal" value="{{ $tanggal ?? '' }}" class="input input-bordered bg-white" title="Filter tanggal jadwal">
        <button type="submit" class="btn bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none rounded-xl">
            Filter
        </button>
        @if ($hasFilter)
            <a href="{{ route('pasien.riwayat.index') }}" class="btn btn-ghost rounded-xl">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="table table-zebra w-full">
            <thead class="bg-slate-100 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th>Tanggal Jadwal</th>
                    <th>Poli</th>
                    <th>Dokter</th>
                    <th>No. Antrian</th>
                    <th>Status Pemeriksaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pendaftarans as $pendaftaran)
                    @php
                        $dokter = $pendaftaran->jadwalPeriksa?->dokter;
                        $sudahDiperiksa = $pendaftaran->periksa !== null;
                    @endphp
                    <tr>
                        <td>
                            {{ $pendaftaran->tanggal_jadwal
                                ? \Illuminate\Support\Carbon::parse($pendaftaran->tanggal_jadwal)->format('d/m/Y')
                                : $pendaftaran->created_at?->format('d/m/Y') }}
                            <div class="text-xs text-slate-500">
                                {{ $pendaftaran->jadwalPeriksa?->hari }} |
                                {{ $pendaftaran->jadwalPeriksa?->jam_mulai }}–{{ $pendaftaran->jadwalPeriksa?->jam_selesai }}
                            </div>
                        </td>
                        <td>{{ $dokter?->poli?->nama_poli ?? '-' }}</td>
                        <td>{{ $dokter?->nama ?? '-' }}</td>
                        <td>{{ $pendaftaran->no_antrian }}</td>
                        <td>
                            <span class="badge {{ $sudahDiperiksa ? 'badge-success' : 'badge-warning' }}">
                                {{ $sudahDiperiksa ? 'Sudah diperiksa' : 'Menunggu pemeriksaan' }}
                            </span>
                        </td>
                        <td>
                            @if ($sudahDiperiksa)
                                <a href="{{ route('pasien.riwayat.show', $pendaftaran) }}" target="_blank" rel="noopener"
                                    class="btn btn-sm bg-[#2d4499] text-white">
                                    Detail
                                </a>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-12 text-center text-slate-500">
                        {{ $hasFilter ? 'Data tidak ditemukan sesuai filter/pencarian.' : 'Belum ada riwayat pendaftaran.' }}
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
