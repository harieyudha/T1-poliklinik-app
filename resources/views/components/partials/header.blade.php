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

    {{-- User Info --}}
    <details class="relative">
        <summary class="flex items-center gap-3 list-none cursor-pointer select-none">
            <div class="text-right hidden sm:block">
                <div class="text-sm font-semibold leading-tight">
                    {{ auth()->user()->nama ?? 'Pengguna' }}
                </div>
                <div class="text-xs text-base-content/50 leading-tight">
                    {{ ucfirst(auth()->user()->role ?? 'pengguna') }}
                </div>
            </div>

            <div class="avatar">
                <div class="w-10 h-10 rounded-full bg-primary text-primary-content flex items-center justify-center">
                    <span class="text-sm font-semibold leading-none">
                        {{ strtoupper(substr(auth()->user()->nama ?? 'U', 0, 1)) }}
                    </span>
                </div>
            </div>
        </summary>

        <div class="absolute right-0 top-12 w-56 rounded-xl border border-base-300 bg-base-100 p-2 shadow-xl z-50">
            <a href="{{ route('profile.edit') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-base-content hover:bg-base-200">
                <i class="fas fa-user-gear w-4 text-center"></i>
                Profil & Ganti Password
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-error hover:bg-error/10">
                    <i class="fas fa-right-from-bracket w-4 text-center"></i>
                    Keluar
                </button>
            </form>
        </div>
    </details>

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