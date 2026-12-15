<!-- Backdrop Mobile -->
<div id="sidebar-backdrop" class="fixed inset-0 z-20 bg-black/40 hidden lg:hidden transition-opacity"></div>

<!-- Sidebar Mahasiswa -->
<aside id="app-sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-[#e3e3e0] transform -translate-x-full lg:translate-x-0 lg:static lg:inset-0 transition-transform duration-200 ease-in-out flex flex-col">
    <!-- Brand -->
    <div class="h-16 flex items-center justify-between px-6 border-b border-[#e3e3e0] shrink-0">
        <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-md bg-[#1b1b18] text-white flex items-center justify-center font-semibold text-sm">
                SP
            </div>
            <div>
                <span class="font-semibold text-sm tracking-tight text-[#1b1b18] block leading-none">SIM-Praktikum</span>
                <span class="text-[11px] text-[#706f6c] block mt-0.5">Portal Mahasiswa</span>
            </div>
        </a>
        <button id="sidebar-close" class="lg:hidden text-[#706f6c] hover:text-[#1b1b18]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Navigasi Mahasiswa -->
    <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-6 text-sm">
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#706f6c]">Utama</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('mahasiswa.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md font-medium transition-colors {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-[#1b1b18] text-white' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#706f6c]">Kegiatan Praktikum</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('mahasiswa.lowongan.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('mahasiswa.lowongan.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.lowongan.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>Rekrutmen Asprak</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('mahasiswa.riwayat-nilai.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('mahasiswa.riwayat-nilai.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mahasiswa.riwayat-nilai.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Riwayat Nilai Prasyarat</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('mahasiswa.kelas-praktikum.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('mahasiswa.kelas-praktikum.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <span>Kelas Praktikum</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('mahasiswa.tukar-shift.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('mahasiswa.tukar-shift.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <span>Pengajuan Tukar Shift</span>
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#706f6c]">Rekrutmen Asprak</p>
            <ul class="space-y-1">
                <li>
                    <a href="#" class="flex items-center gap-3 px-3 py-2 rounded-md text-[#1b1b18] hover:bg-[#f4f4f1] transition-colors">
                        <svg class="w-4 h-4 shrink-0 text-[#706f6c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>Lowongan Asprak</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center gap-3 px-3 py-2 rounded-md text-[#1b1b18] hover:bg-[#f4f4f1] transition-colors">
                        <svg class="w-4 h-4 shrink-0 text-[#706f6c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                        <span>Status Lamaran Saya</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</aside>