<x-layouts.app title="Profil">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Profil</h1>
        <p class="mt-1 text-sm text-slate-600">Kelola foto profil dan password akun {{ auth()->user()->role }} Anda.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success mb-4 max-w-2xl rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-2">
    <div class="w-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-start-1 lg:row-start-1">
        <h2 class="mb-4 text-center text-lg font-bold text-slate-800">Foto Profil</h2>
        <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data" class="flex flex-col items-center space-y-4 text-center">
            @csrf

            <div class="flex flex-col items-center gap-4">
                <div class="avatar">
                    <div class="h-[124px] w-[124px] rounded-full bg-primary text-primary-content overflow-hidden">
                        @if (auth()->user()->foto)
                            @if (str_ends_with(strtolower(auth()->user()->foto), '.mp4'))
                                <video id="profile-preview-video" src="{{ asset('storage/' . auth()->user()->foto) }}" autoplay loop muted playsinline class="h-full w-full object-cover" style="object-position: {{ auth()->user()->foto_posisi ?? 'center' }}"></video>
                            @else
                                <img id="profile-preview" src="{{ asset('storage/' . auth()->user()->foto) }}" alt="Foto profil" class="h-full w-full object-cover" style="object-position: {{ auth()->user()->foto_posisi ?? 'center' }}">
                            @endif
                        @else
                            <span class="flex h-full w-full items-center justify-center text-2xl font-semibold">
                                {{ strtoupper(substr(auth()->user()->nama ?? 'U', 0, 1)) }}
                            </span>
                        @endif
                    </div>
                </div>
                <div class="w-full max-w-md">
                    <label for="foto" class="mb-1 block text-sm font-medium text-slate-700">Pilih foto / video baru</label>
                    <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp,image/gif,video/mp4"
                        class="file-input file-input-bordered w-full text-left @error('foto') file-input-error @enderror">
                    <p class="mt-1 text-xs text-slate-500">JPG, JPEG, PNG, WEBP, GIF, atau MP4. Maksimal 2 MB.</p>
                    @error('foto')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <input type="hidden" name="foto_x" id="foto-x-hidden" value="50">
            <input type="hidden" name="foto_y" id="foto-y-hidden" value="50">
            <button type="submit" class="btn self-center bg-[#2d4499] text-white">Simpan Foto</button>
        </form>

        <dialog id="photo-position-modal" class="modal">
            <div class="modal-box max-w-md">
                <h3 class="text-lg font-bold text-slate-800">Atur Posisi Foto</h3>
                <p class="mt-1 text-sm text-slate-500">Tekan dan tahan foto, lalu geser dengan kursor untuk mengatur bagian yang ditampilkan.</p>

                <div class="mt-5 flex flex-col items-center">
                    <div id="photo-drag-area" class="h-40 w-40 cursor-grab touch-none select-none overflow-hidden rounded-full border-4 border-slate-100 bg-slate-100 shadow active:cursor-grabbing">
                        <img id="modal-photo-preview" alt="Pratinjau foto profil" draggable="false"
                            class="pointer-events-none h-full w-full select-none object-cover" style="object-position: center; -webkit-user-drag: none">
                        <video id="modal-video-preview" autoplay loop muted playsinline
                            class="pointer-events-none hidden h-full w-full select-none object-cover" style="object-position: center"></video>
                    </div>
                </div>

                <div class="modal-action">
                    <button type="button" id="cancel-photo-position" class="btn btn-ghost">Batal</button>
                    <button type="button" id="save-photo-position" class="btn bg-[#2d4499] text-white">Simpan Foto</button>
                </div>
            </div>
        </dialog>

    </div>

    <div class="w-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-start-1 lg:row-start-2">
        <h2 class="mb-4 text-lg font-bold text-slate-800">Informasi Profil</h2>
        <form action="{{ route('profile.account.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="mb-1 block text-sm font-medium text-slate-700">Nama</label>
                <input id="nama" name="nama" type="text" required maxlength="255"
                    value="{{ old('nama', $user->nama) }}"
                    class="input input-bordered w-full @error('nama') input-error @enderror">
                @error('nama')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                <input id="email" name="email" type="email" required maxlength="255"
                    value="{{ old('email', $user->email) }}"
                    class="input input-bordered w-full @error('email') input-error @enderror">
                @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="no_hp" class="mb-1 block text-sm font-medium text-slate-700">No. HP</label>
                <input id="no_hp" name="no_hp" type="text" inputmode="numeric" pattern="[0-9]{12}" maxlength="12"
                    value="{{ old('no_hp', $user->no_hp) }}"
                    class="input input-bordered w-full @error('no_hp') input-error @enderror">
                @error('no_hp')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            @if ($user->role === 'dokter')
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Poli</label>
                    <input type="text" value="{{ $user->poli?->nama_poli ?? 'Belum ditetapkan' }}" disabled
                        class="input input-bordered w-full bg-slate-100">
                    <p class="mt-1 text-xs text-slate-500">Poli dokter dikelola oleh admin.</p>
                </div>
            @endif

            <button type="submit" class="btn bg-[#2d4499] text-white">Simpan Informasi</button>
        </form>
    </div>

        <div class="w-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-start-2 lg:row-start-1">
        <h2 class="mb-4 text-lg font-bold text-slate-800">Ganti Password</h2>
        <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="mb-1 block text-sm font-medium text-slate-700">Password saat ini</label>
                <input id="current_password" name="current_password" type="password" autocomplete="current-password" required
                    class="input input-bordered w-full @error('current_password') input-error @enderror">
                @error('current_password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Password baru</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required
                    class="input input-bordered w-full @error('password') input-error @enderror">
                @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="mb-1 block text-sm font-medium text-slate-700">Konfirmasi password baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                    class="input input-bordered w-full">
            </div>
            <button type="submit" class="btn bg-[#2d4499] text-white">Simpan Password</button>
        </form>
    </div>
    </div>

    @push('scripts')
    <script>
    const photoInput = document.getElementById('foto');
    let photoDrag = null;
    let photoMode = 'upload';

    function getActiveModalPreview() {
        const video = document.getElementById('modal-video-preview');
        if (video && !video.classList.contains('hidden')) {
            return video;
        }
        return document.getElementById('modal-photo-preview');
    }

    function setPhotoPosition(x, y) {
        x = Math.max(0, Math.min(100, Math.round(x)));
        y = Math.max(0, Math.min(100, Math.round(y)));

        const modalImg = document.getElementById('modal-photo-preview');
        const modalVideo = document.getElementById('modal-video-preview');
        if (modalImg) modalImg.style.objectPosition = `${x}% ${y}%`;
        if (modalVideo) modalVideo.style.objectPosition = `${x}% ${y}%`;

        document.getElementById('foto-x-hidden').value = x;
        document.getElementById('foto-y-hidden').value = y;
        const preview = document.getElementById('profile-preview');
        const previewVideo = document.getElementById('profile-preview-video');
        if (preview) preview.style.objectPosition = `${x}% ${y}%`;
        if (previewVideo) previewVideo.style.objectPosition = `${x}% ${y}%`;
    }

    photoInput?.addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (!file) {
            return;
        }

        photoMode = 'upload';
        const isVideo = file.type === 'video/mp4' || file.name.toLowerCase().endsWith('.mp4');
        const photoUrl = URL.createObjectURL(file);
        const modalImg = document.getElementById('modal-photo-preview');
        const modalVideo = document.getElementById('modal-video-preview');

        if (isVideo) {
            modalImg?.classList.add('hidden');
            if (modalVideo) {
                modalVideo.src = photoUrl;
                modalVideo.style.objectPosition = '50% 50%';
                modalVideo.classList.remove('hidden');
            }
        } else {
            modalVideo?.classList.add('hidden');
            if (modalVideo) modalVideo.removeAttribute('src');
            if (modalImg) {
                modalImg.src = photoUrl;
                modalImg.style.objectPosition = '50% 50%';
                modalImg.classList.remove('hidden');
            }
        }

        setPhotoPosition(50, 50);

        document.getElementById('photo-position-modal')?.showModal();
    });

    const dragArea = document.getElementById('photo-drag-area');
    dragArea?.addEventListener('pointerdown', (event) => {
        if (event.button !== 0) return;
        event.preventDefault();

        const preview = getActiveModalPreview();
        const position = getComputedStyle(preview).objectPosition.split(' ').map(parseFloat);

        photoDrag = {
            startClientX: event.clientX,
            startClientY: event.clientY,
            startX: position[0] || 50,
            startY: position[1] || 50,
        };

        dragArea.setPointerCapture(event.pointerId);
    });

    dragArea?.addEventListener('pointermove', (event) => {
        if (!photoDrag) return;
        event.preventDefault();

        const rect = dragArea.getBoundingClientRect();
        const preview = getActiveModalPreview();
        const mediaWidth = preview.videoWidth || preview.naturalWidth;
        const mediaHeight = preview.videoHeight || preview.naturalHeight;
        if (!mediaWidth || !mediaHeight) return;

        const scale = Math.max(
            rect.width / mediaWidth,
            rect.height / mediaHeight,
        );
        const overflowX = Math.max(0, mediaWidth * scale - rect.width);
        const overflowY = Math.max(0, mediaHeight * scale - rect.height);
        const deltaX = overflowX
            ? (event.clientX - photoDrag.startClientX) / overflowX * 100
            : 0;
        const deltaY = overflowY
            ? (event.clientY - photoDrag.startClientY) / overflowY * 100
            : 0;

        setPhotoPosition(
            photoDrag.startX - deltaX,
            photoDrag.startY - deltaY,
        );
    });

    dragArea?.addEventListener('pointerup', () => {
        photoDrag = null;
    });

    dragArea?.addEventListener('pointercancel', () => {
        photoDrag = null;
    });

    dragArea?.addEventListener('lostpointercapture', () => {
        photoDrag = null;
    });

    document.getElementById('cancel-photo-position')?.addEventListener('click', () => {
        document.getElementById('photo-position-modal').close();
        photoInput.value = '';
    });

    document.getElementById('save-photo-position')?.addEventListener('click', () => {
        document.getElementById('photo-position-modal').close();
        photoInput.closest('form').requestSubmit();
    });
</script>
    @endpush
</x-layouts.app>
