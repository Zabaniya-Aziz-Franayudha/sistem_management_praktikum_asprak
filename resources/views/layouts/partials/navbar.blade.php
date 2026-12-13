<header class="h-16 bg-white border-b border-[#e3e3e0] px-6 flex items-center justify-between sticky top-0 z-10">
    <div class="flex items-center gap-3">
        <!-- Tombol Hamburger Mobile -->
        <button id="sidebar-open" type="button" class="lg:hidden p-1.5 rounded-md border border-[#e3e3e0] text-[#1b1b18] hover:bg-[#f4f4f1]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <div>
            <h1 class="text-base font-semibold text-[#1b1b18] leading-tight">
                @yield('title', 'Dashboard Admin')
            </h1>
            <p class="text-xs text-[#706f6c] hidden sm:block">
                @yield('subtitle', 'Sistem Manajemen Praktikum & Asisten Praktikum')
            </p>
        </div>
    </div>

    <!-- Kanan: Info User & Logout -->
    <div class="flex items-center gap-4">
        <div class="hidden md:flex items-center gap-2 px-3 py-1 rounded-full bg-[#f4f4f1] border border-[#e3e3e0] text-xs text-[#1b1b18]">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            <span>Role: <strong class="capitalize">{{ Auth::user()->role->nama_role ?? 'Admin' }}</strong></span>
        </div>

        <div class="text-right hidden sm:block">
            <p class="text-xs font-medium text-[#1b1b18]">
                {{ Auth::user()->username ?? Auth::user()->nim ?? 'Administrator' }}
            </p>
            <p class="text-[11px] text-[#706f6c]">
                {{ Auth::user()->email ?? 'admin.lab@upi.edu' }}
            </p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-sm border border-[#19140035] hover:border-black bg-white hover:bg-[#1b1b18] text-[#1b1b18] hover:text-white text-xs font-medium transition-colors cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</header>