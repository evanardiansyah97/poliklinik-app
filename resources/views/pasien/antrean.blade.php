<x-layouts.app title="Nomor Antrean">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Nomor Antrean</h1>
            <p class="mt-1 text-sm text-slate-600">Pantau nomor antrean pendaftaran poli Anda.</p>
        </div>
        <div class="rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm">
            <span class="text-slate-600">No. Rekam Medis:</span>
            <strong class="ml-1 text-[#2d4499]">{{ $user->no_rm ?: '-' }}</strong>
        </div>
    </div>

    {{-- Kartu Nomor Antrean Utama --}}
    <div class="card border border-slate-200 bg-white shadow-sm rounded-2xl mb-6">
        <div class="card-body p-6">
            <div class="flex items-center justify-between gap-3 mb-3">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <i class="fas fa-ticket text-lg"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nomor Antrean</p>
                        <p class="text-xs text-slate-400">Pendaftaran terbaru</p>
                    </div>
                </div>

                @if ($antreanAktif)
                    <span class="badge {{ $antreanAktif->periksa ? 'badge-success' : 'badge-warning' }}">
                        {{ $antreanAktif->periksa ? 'Sudah diperiksa' : 'Menunggu pemeriksaan' }}
                    </span>
                @endif
            </div>

            @if ($antreanAktif)
                <p class="text-4xl font-extrabold text-amber-700">
                    {{ $antreanAktif->no_antrian }}
                </p>
                <div class="mt-3 space-y-1 text-sm text-slate-600">
                    <p>
                        Poli: <span class="font-semibold text-slate-800">{{ $antreanAktif->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}</span>
                    </p>
                    <p>
                        Dokter: <span class="font-semibold text-slate-800">{{ $antreanAktif->jadwalPeriksa?->dokter?->nama ?? '-' }}</span>
                    </p>
                    <p>
                        Jadwal:
                        <span class="font-semibold text-slate-800">
                            {{ $antreanAktif->tanggal_jadwal
                                ? \Illuminate\Support\Carbon::parse($antreanAktif->tanggal_jadwal)->format('d/m/Y')
                                : $antreanAktif->created_at?->format('d/m/Y') }}
                        </span>
                        ({{ $antreanAktif->jadwalPeriksa?->hari }} {{ $antreanAktif->jadwalPeriksa?->jam_mulai }}–{{ $antreanAktif->jadwalPeriksa?->jam_selesai }})
                    </p>
                </div>
            @else
                <p class="text-lg font-semibold text-slate-400">Belum ada antrean</p>
                <p class="mt-1 text-sm text-slate-500">Silakan mendaftar poli untuk mendapatkan nomor antrean.</p>
                <div class="mt-4">
                    <a href="{{ route('pasien.daftar') }}" class="btn btn-sm bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none rounded-xl">
                        <i class="fas fa-plus"></i>
                        Daftar Periksa Poli
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Daftar Semua Antrean Pasien --}}
    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        @php
            $hasFilter = !empty($search) || !empty($status) || !empty($poliId);
        @endphp
        <div class="px-6 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-bold text-slate-800">Daftar Antrean Saya</h2>
            <form method="GET" action="{{ route('pasien.antrean') }}" class="flex flex-wrap items-center gap-2">
                <label class="input input-bordered input-sm flex items-center gap-2 bg-white">
                    <i class="fas fa-magnifying-glass text-slate-400 text-xs"></i>
                    <input type="search" name="search" value="{{ $search ?? '' }}"
                        placeholder="Cari poli, dokter, no. antrean..." class="grow">
                </label>
                <select name="status" class="select select-bordered select-sm bg-white">
                    <option value="">Semua Status</option>
                    <option value="menunggu" @selected(($status ?? '') === 'menunggu')>Menunggu</option>
                    <option value="selesai" @selected(($status ?? '') === 'selesai')>Sudah diperiksa</option>
                </select>
                <select name="id_poli" class="select select-bordered select-sm bg-white">
                    <option value="">Semua Poli</option>
                    @foreach ($polis as $poli)
                        <option value="{{ $poli->id }}" @selected(($poliId ?? '') == $poli->id)>{{ $poli->nama_poli }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none rounded-lg">
                    Filter
                </button>
                @if ($hasFilter)
                    <a href="{{ route('pasien.antrean') }}" class="btn btn-sm btn-ghost rounded-lg">Reset</a>
                @endif
            </form>
        </div>
        <table class="table table-zebra w-full">
            <thead class="bg-slate-100 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th>No. Antrean</th>
                    <th>Poli</th>
                    <th>Dokter</th>
                    <th>Jadwal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($antreans as $item)
                    @php
                        $dokter = $item->jadwalPeriksa?->dokter;
                        $sudahDiperiksa = $item->periksa !== null;
                    @endphp
                    <tr>
                        <td class="font-bold text-amber-700">{{ $item->no_antrian }}</td>
                        <td>{{ $dokter?->poli?->nama_poli ?? '-' }}</td>
                        <td>{{ $dokter?->nama ?? '-' }}</td>
                        <td>
                            {{ $item->tanggal_jadwal
                                ? \Illuminate\Support\Carbon::parse($item->tanggal_jadwal)->format('d/m/Y')
                                : $item->created_at?->format('d/m/Y') }}
                            <div class="text-xs text-slate-500">
                                {{ $item->jadwalPeriksa?->hari }} {{ $item->jadwalPeriksa?->jam_mulai }}–{{ $item->jadwalPeriksa?->jam_selesai }}
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $sudahDiperiksa ? 'badge-success' : 'badge-warning' }}">
                                {{ $sudahDiperiksa ? 'Sudah diperiksa' : 'Menunggu pemeriksaan' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-slate-500">
                            {{ $hasFilter ? 'Antrean tidak ditemukan sesuai filter/pencarian.' : 'Belum ada nomor antrean.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
