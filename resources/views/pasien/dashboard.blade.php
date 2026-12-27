<x-layouts.app title="Pasien Dashboard">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Halo Selamat Datang Pasien</h1>
        <p class="mt-1 text-sm text-slate-600">Pilih menu di bawah untuk mengakses layanan pendaftaran, nomor antrean, dan rekam medis Anda.</p>
    </div>

    <div class="flex flex-wrap gap-3">
        <a href="{{ route('pasien.daftar') }}" class="btn bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none rounded-xl">
            <i class="fas fa-plus"></i>
            Daftar Periksa Poli
        </a>
        <a href="{{ route('pasien.antrean') }}" class="btn btn-outline border-amber-400 text-amber-700 hover:bg-amber-50 rounded-xl">
            <i class="fas fa-ticket"></i>
            Nomor Antrean
        </a>
        <a href="{{ route('pasien.rekam-medis') }}" class="btn btn-outline border-indigo-400 text-[#2d4499] hover:bg-indigo-50 rounded-xl">
            <i class="fas fa-notes-medical"></i>
            Rekam Medis
        </a>
        <a href="{{ route('pasien.riwayat.index') }}" class="btn btn-outline border-slate-300 text-slate-700 hover:bg-slate-100 rounded-xl">
            <i class="fas fa-clock-rotate-left"></i>
            Riwayat Pendaftaran
        </a>
    </div>
</x-layouts.app>
