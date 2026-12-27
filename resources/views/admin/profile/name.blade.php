<x-layouts.app title="Ubah Nama Admin">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Ubah Nama Admin</h1>
        <p class="mt-1 text-sm text-slate-600">Perbarui nama yang ditampilkan pada akun Admin Anda.</p>
    </div>

    <div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form action="{{ route('admin.profile.name.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="mb-1 block text-sm font-medium text-slate-700">Nama Admin</label>
                <input id="nama" name="nama" type="text" value="{{ old('nama', auth()->user()->nama) }}" required
                    class="input input-bordered w-full @error('nama') input-error @enderror">
                @error('nama')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="btn bg-[#2d4499] text-white">Simpan Nama</button>
        </form>
    </div>
</x-layouts.app>
