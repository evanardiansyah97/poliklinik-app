<x-layouts.app title="Pendaftaran Poli">
    <div class="mx-auto max-w-5xl px-4 py-8">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-slate-800">Pendaftaran Poli</h1>
            <p class="mt-2 text-sm text-slate-600">Silakan pilih poli dan jadwal yang tersedia untuk mendaftar pemeriksaan.</p>
        </div>

        @if (session('message'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                <p class="font-medium">{{ session('message') }}</p>
                @if (session('no_antrian'))
                    <div class="mt-2 flex flex-wrap gap-4 text-xs">
                        <span>No. Rekam Medis: <strong>{{ $user->no_rm ?? '-' }}</strong></span>
                        <span>No. Antrean: <strong class="text-base">{{ session('no_antrian') }}</strong></span>
                    </div>
                @endif
            </div>
        @endif

        @if (isset($errors) && $errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('pasien.daftar.submit') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            <input type="hidden" name="id_pasien" value="{{ $user->id }}">

            <div class="grid gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="no_rm" class="mb-2 block text-sm font-medium text-slate-700">Nomor Rekam Medis</label>
                    <input id="no_rm" type="text" value="{{ $user->no_rm ?? '' }}" readonly class="w-full rounded-xl border border-slate-300 bg-slate-100 px-3 py-2.5 text-slate-800 focus:outline-none" placeholder="Nomor Rekam Medis">
                </div>

                <div>
                    <label for="id_poli" class="mb-2 block text-sm font-medium text-slate-700">Pilih Poli</label>
                    <select id="id_poli" name="id_poli" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200" required>
                        <option value="">-- Pilih Poli --</option>
                        @foreach ($polis as $poli)
                            <option value="{{ $poli->id }}" @selected(old('id_poli') == $poli->id)>{{ $poli->nama_poli }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="id_jadwal" class="mb-2 block text-sm font-medium text-slate-700">Jadwal Praktik</label>
                    <select id="id_jadwal" name="id_jadwal" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200" required>
                        <option value="">-- Pilih Jadwal --</option>
                        @foreach ($jadwals as $jadwal)
                            <option value="{{ $jadwal->id }}" data-poli-id="{{ $jadwal->dokter->id_poli ?? '' }}">
                                {{ $jadwal->hari }} | {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
                                @if ($jadwal->dokter)
                                    | {{ $jadwal->dokter->nama }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <p id="jadwal-kosong" class="mt-2 hidden text-sm text-amber-700">
                        Belum ada jadwal praktik untuk poli ini.
                    </p>
                </div>
            </div>

            <div class="mt-5">
                <label for="keluhan" class="mb-2 block text-sm font-medium text-slate-700">Keluhan</label>
                <textarea id="keluhan" name="keluhan" rows="4" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200" placeholder="Tuliskan keluhan Anda"></textarea>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-500">
                    Daftar Sekarang
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const poliSelect = document.getElementById('id_poli');
                const jadwalSelect = document.getElementById('id_jadwal');
                const jadwalKosong = document.getElementById('jadwal-kosong');
                const jadwalOptions = Array.from(jadwalSelect.querySelectorAll('option[data-poli-id]'))
                    .map((option) => option.cloneNode(true));

                function filterJadwalByPoli() {
                    const selectedPoli = poliSelect.value;
                    const selectedJadwal = jadwalSelect.value;
                    const filteredOptions = jadwalOptions.filter((option) => option.dataset.poliId === selectedPoli);

                    jadwalSelect.replaceChildren(new Option('-- Pilih Jadwal --', ''));
                    filteredOptions.forEach((option) => jadwalSelect.add(option));
                    jadwalSelect.value = filteredOptions.some((option) => option.value === selectedJadwal)
                        ? selectedJadwal
                        : '';
                    jadwalKosong.classList.toggle('hidden', selectedPoli === '' || filteredOptions.length > 0);
                }

                poliSelect.addEventListener('change', filterJadwalByPoli);
                filterJadwalByPoli();
            });
        </script>
    @endpush
</x-layouts.app>
