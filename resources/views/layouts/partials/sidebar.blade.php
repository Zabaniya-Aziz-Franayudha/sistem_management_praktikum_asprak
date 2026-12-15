<!-- Backdrop Mobile -->
<div id="sidebar-backdrop" class="fixed inset-0 z-20 bg-black/40 hidden lg:hidden transition-opacity"></div>

<!-- Sidebar Admin -->
<aside id="app-sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-[#e3e3e0] transform -translate-x-full lg:translate-x-0 lg:static lg:inset-0 transition-transform duration-200 ease-in-out flex flex-col">
    <!-- Brand -->
    <div class="h-16 flex items-center justify-between px-6 border-b border-[#e3e3e0] shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-md bg-[#1b1b18] text-white flex items-center justify-center font-semibold text-sm">
                SP
            </div>
            <div>
                <span class="font-semibold text-sm tracking-tight text-[#1b1b18] block leading-none">SIM-Praktikum</span>
                <span class="text-[11px] text-[#706f6c] block mt-0.5">Panel Admin / Laboran</span>
            </div>
        </a>
        <button id="sidebar-close" class="lg:hidden text-[#706f6c] hover:text-[#1b1b18]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Navigasi Admin -->
    <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-6 text-sm">
        <!-- Grup: Utama -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#706f6c]">Utama</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#1b1b18] text-white' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Grup: Master Data -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#706f6c]">Master Data</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.prodi.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.prodi.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.prodi.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Program Studi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.tahun-akademik.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.tahun-akademik.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.tahun-akademik.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Tahun Akademik</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.mata-kuliah.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.mata-kuliah.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.mata-kuliah.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span>Mata Kuliah</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.ruang-lab.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.ruang-lab.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.ruang-lab.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>Ruang Laboratorium</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.kriteria-evaluasi.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.kriteria-evaluasi.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.kriteria-evaluasi.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        <span>Kriteria Evaluasi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.pengumuman.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.pengumuman.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.pengumuman.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                        <span>Pengumuman</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Grup: Praktikum & Asprak -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#706f6c]">Praktikum &amp; Asprak</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.lowongan-asprak.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.lowongan-asprak.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.lowongan-asprak.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>Lowongan Asprak</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.kelas-praktikum.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.kelas-praktikum.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.kelas-praktikum.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Kelas &amp; Jadwal</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.honorarium.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.honorarium.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.honorarium.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span>Honorarium Asprak</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.sertifikat.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.sertifikat.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.sertifikat.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                        <span>Sertifikat Asprak</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Grup: Pengaturan -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#706f6c]">Pengaturan</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.users.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span>Manajemen Pengguna</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</aside>