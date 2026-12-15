<!-- Backdrop Mobile -->
<div id="sidebar-backdrop" class="fixed inset-0 z-20 bg-black/40 hidden lg:hidden transition-opacity"></div>

<!-- Sidebar Dosen -->
<aside id="app-sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-[#e3e3e0] transform -translate-x-full lg:translate-x-0 lg:static lg:inset-0 transition-transform duration-200 ease-in-out flex flex-col">
    <!-- Brand -->
    <div class="h-16 flex items-center justify-between px-6 border-b border-[#e3e3e0] shrink-0">
        <a href="{{ route('dosen.dashboard') }}" class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-md bg-[#1b1b18] text-white flex items-center justify-center font-semibold text-sm">
                SP
            </div>
            <div>
                <span class="font-semibold text-sm tracking-tight text-[#1b1b18] block leading-none">SIM-Praktikum</span>
                <span class="text-[11px] text-[#706f6c] block mt-0.5">Panel Dosen Koordinator</span>
            </div>
        </a>
        <button id="sidebar-close" class="lg:hidden text-[#706f6c] hover:text-[#1b1b18]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Navigasi Dosen -->
    <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-6 text-sm">
        <!-- Grup: Utama -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#706f6c]">Utama</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('dosen.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md font-medium transition-colors {{ request()->routeIs('dosen.dashboard') ? 'bg-[#1b1b18] text-white' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dosen.dashboard') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Grup: Rekrutmen Asprak -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#706f6c]">Rekrutmen Asprak</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('dosen.seleksi-asprak.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('dosen.seleksi-asprak.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dosen.seleksi-asprak.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Seleksi Asprak</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('dosen.penugasan-asprak.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('dosen.penugasan-asprak.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dosen.penugasan-asprak.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Penugasan Asprak</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Grup: Akademik Praktikum -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#706f6c]">Akademik Praktikum</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('dosen.tukar-shift.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('dosen.tukar-shift.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dosen.tukar-shift.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        <span>Tukar Shift Mahasiswa</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('dosen.validasi-pertemuan.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('dosen.validasi-pertemuan.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dosen.validasi-pertemuan.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Validasi Pertemuan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('dosen.bobot-nilai.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('dosen.bobot-nilai.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dosen.bobot-nilai.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                        </svg>
                        <span>Bobot &amp; Nilai Akhir</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('dosen.inhal-banding.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('dosen.inhal-banding.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dosen.inhal-banding.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span>Inhal &amp; Banding Nilai</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('dosen.evaluasi-asprak.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('dosen.evaluasi-asprak.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dosen.evaluasi-asprak.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        <span>Evaluasi Kinerja Asprak</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</aside>