<x-layouts.app title="Rekam Medis">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Rekam Medis</h1>
        <p class="mt-1 text-sm text-slate-600">Informasi nomor rekam medis dan riwayat pemeriksaan Anda.</p>
    </div>

    {{-- Kartu Nomor Rekam Medis --}}
    <div class="card border border-slate-200 bg-white shadow-sm rounded-2xl mb-6">
        <div class="card-body p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-100 text-[#2d4499]">
                    <i class="fas fa-notes-medical text-lg"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nomor Rekam Medis</p>
                    <p class="text-xs text-slate-400">Identitas medis pasien</p>
                </div>
            </div>
            <p class="text-3xl font-extrabold tracking-wide text-[#2d4499]">
                {{ $user->no_rm ?: '-' }}
            </p>
            <div class="mt-3 grid gap-2 text-sm text-slate-600 sm:grid-cols-2">
                <p>Nama: <span class="font-semibold text-slate-800">{{ $user->nama }}</span></p>
                <p>No. HP: <span class="font-semibold text-slate-800">{{ $user->no_hp ?: '-' }}</span></p>
                <p>Alamat: <span class="font-semibold text-slate-800">{{ $user->alamat ?: '-' }}</span></p>
                <p>Total Pemeriksaan: <span class="font-semibold text-slate-800">{{ $totalPemeriksaan ?? $rekamMedis->count() }}</span></p>
            </div>
        </div>
    </div>

    {{-- Daftar Riwayat Rekam Medis --}}
    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        @php
            $hasFilter = !empty($search) || !empty($poliId) || !empty($tanggal);
        @endphp
        <div class="px-6 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-bold text-slate-800">Riwayat Pemeriksaan Medis</h2>
            <form method="GET" action="{{ route('pasien.rekam-medis') }}" class="flex flex-wrap items-center gap-2">
                <label class="input input-bordered input-sm flex items-center gap-2 bg-white">
                    <i class="fas fa-magnifying-glass text-slate-400 text-xs"></i>
                    <input type="search" name="search" value="{{ $search ?? '' }}"
                        placeholder="Cari poli, dokter, atau catatan..." class="grow">
                </label>
                <select name="id_poli" class="select select-bordered select-sm bg-white">
                    <option value="">Semua Poli</option>
                    @foreach ($polis as $poli)
                        <option value="{{ $poli->id }}" @selected(($poliId ?? '') == $poli->id)>{{ $poli->nama_poli }}</option>
                    @endforeach
                </select>
                <input type="date" name="tanggal" value="{{ $tanggal ?? '' }}" class="input input-bordered input-sm bg-white" title="Filter tanggal periksa">
                <button type="submit" class="btn btn-sm bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none rounded-lg">
                    Filter
                </button>
                @if ($hasFilter)
                    <a href="{{ route('pasien.rekam-medis') }}" class="btn btn-sm btn-ghost rounded-lg">Reset</a>
                @endif
            </form>
        </div>
        <table class="table table-zebra w-full">
            <thead class="bg-slate-100 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th>Tanggal Periksa</th>
                    <th>Poli</th>
                    <th>Dokter</th>
                    <th>Catatan Dokter</th>
                    <th>Biaya</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rekamMedis as $item)
                    @php
                        $dokter = $item->jadwalPeriksa?->dokter;
                        $periksa = $item->periksa;
                    @endphp
                    <tr>
                        <td>{{ $periksa?->tgl_periksa ? \Illuminate\Support\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') : '-' }}</td>
                        <td>{{ $dokter?->poli?->nama_poli ?? '-' }}</td>
                        <td>{{ $dokter?->nama ?? '-' }}</td>
                        <td class="max-w-xs truncate">{{ $periksa?->catatan ?: 'Tidak ada catatan' }}</td>
                        <td>Rp {{ number_format($periksa?->biaya_periksa ?? 0, 0, ',', '.') }}</td>
                        <td class="text-right">
                            <a href="{{ route('pasien.riwayat.show', $item) }}"
                                class="btn btn-sm bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none rounded-lg">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-500">
                            {{ $hasFilter ? 'Rekam medis tidak ditemukan sesuai filter/pencarian.' : 'Belum ada catatan rekam medis pemeriksaan.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
