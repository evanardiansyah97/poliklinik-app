<header class="bg-base-100 border-b border-base-300 h-16 flex items-center px-6 gap-4 sticky top-0 z-30 shadow-sm">

    {{-- Mobile Hamburger --}}
    <button onclick="toggleSidebar()" class="btn btn-square btn-ghost lg:hidden">
        <i data-lucide="menu" class="w-5 h-5"></i>
    </button>

    {{-- Breadcrumb --}}
    <div class="flex-1">
        <div class="flex items-center gap-2 text-sm">
            <span class="text-base-content/50">Poliklinik</span>
            <i data-lucide="chevron-right" class="w-4 h-4 text-base-content/30"></i>
            <span class="font-semibold text-base-content">
                {{ $title ?? 'Dashboard' }}
            </span>
        </div>
    </div>

    {{-- Fullscreen --}}
    <button onclick="toggleFullscreen()" class="btn btn-square btn-ghost">
        <i id="fsIcon" class="fas fa-expand w-5 h-5"></i>
    </button>

    {{-- Profile Display --}}
    <div class="flex items-center gap-3 rounded-lg p-1">
            <div class="text-right hidden sm:block">
                <div class="text-sm font-semibold leading-tight">
                    {{ auth()->user()->nama ?? 'Pengguna' }}
                </div>
                <div class="text-xs text-base-content/50 leading-tight">
                    {{ auth()->user()->role ?? 'Admin Sistem' }}
                </div>
            </div>

            <div class="avatar">
                <div class="w-10 h-10 rounded-full bg-primary text-primary-content flex items-center justify-center overflow-hidden">
                    @if(auth()->user()->foto)
                        @if(str_ends_with(strtolower(auth()->user()->foto), '.mp4'))
                            <video src="{{ asset('storage/' . auth()->user()->foto) }}" autoplay loop muted playsinline class="h-full w-full object-cover" style="object-position: {{ auth()->user()->foto_posisi ?? 'center' }}"></video>
                        @else
                            <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="Foto profil" class="h-full w-full object-cover" style="object-position: {{ auth()->user()->foto_posisi ?? 'center' }}">
                        @endif
                    @else
                        <span class="text-sm font-semibold leading-none">
                            {{ strtoupper(substr(auth()->user()->nama ?? 'U', 0, 1)) }}
                        </span>
                    @endif
                </div>
            </div>
    </div>

</header>

<script>
    function toggleFullscreen() {
    const icon = document.getElementById('fsIcon');

    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen();
        icon.classList.remove('fa-expand');
        icon.classList.add('fa-compress');
    } else {
        document.exitFullscreen();
        icon.classList.remove('fa-compress');
        icon.classList.add('fa-expand');
    }
}
</script>