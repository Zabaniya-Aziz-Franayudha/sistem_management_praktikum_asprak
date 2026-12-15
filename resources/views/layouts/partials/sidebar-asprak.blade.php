<!-- Backdrop Mobile -->
<div id="sidebar-backdrop" class="fixed inset-0 z-20 bg-black/40 hidden lg:hidden transition-opacity"></div>

<!-- Sidebar Asprak -->
<aside id="app-sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-[#e3e3e0] transform -translate-x-full lg:translate-x-0 lg:static lg:inset-0 transition-transform duration-200 ease-in-out flex flex-col">
    <!-- Brand -->
    <div class="h-16 flex items-center justify-between px-6 border-b border-[#e3e3e0] shrink-0">
        <a href="{{ route('asprak.dashboard') }}" class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-md bg-[#1b1b18] text-white flex items-center justify-center font-semibold text-sm">
                SP
            </div>
            <div>
                <span class="font-semibold text-sm tracking-tight text-[#1b1b18] block leading-none">SIM-Praktikum</span>
                <span class="text-[11px] text-[#706f6c] block mt-0.5">Panel Asisten Praktikum</span>
            </div>
        </a>
        <button id="sidebar-close" class="lg:hidden text-[#706f6c] hover:text-[#1b1b18]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Navigasi Asprak -->
    <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-6 text-sm">
        <!-- Grup: Utama -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#706f6c]">Utama</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('asprak.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md font-medium transition-colors {{ request()->routeIs('asprak.dashboard') ? 'bg-[#1b1b18] text-white' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('asprak.dashboard') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Grup: Jadwal & Kehadiran -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#706f6c]">Jadwal &amp; Kehadiran</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('asprak.kelas.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('asprak.kelas.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('asprak.kelas.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Jadwal Penugasan Shift</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('asprak.tukar-shift.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('asprak.tukar-shift.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('asprak.tukar-shift.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        <span>Pengajuan Tukar Shift</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('asprak.presensi-asprak.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('asprak.presensi-asprak.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('asprak.presensi-asprak.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Presensi Asprak</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Grup: Pelaksanaan Kelas -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#706f6c]">Pelaksanaan Kelas</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('asprak.modul.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('asprak.modul.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('asprak.modul.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span>Modul Praktikum</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('asprak.pertemuan.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('asprak.pertemuan.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('asprak.pertemuan.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Berita Acara &amp; Presensi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('asprak.tugas.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('asprak.tugas.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('asprak.tugas.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span>Tugas &amp; Koreksi Nilai</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Grup: Administrasi -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#706f6c]">Administrasi</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('asprak.honorarium.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('asprak.honorarium.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('asprak.honorarium.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span>Honorarium &amp; Rekening</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('asprak.sertifikat.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('asprak.sertifikat.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('asprak.sertifikat.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                        <span>Sertifikat Asprak</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('asprak.evaluasi.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('asprak.evaluasi.*') ? 'bg-[#1b1b18] text-white font-medium' : 'text-[#1b1b18] hover:bg-[#f4f4f1]' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('asprak.evaluasi.*') ? 'text-white' : 'text-[#706f6c]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span>Hasil Evaluasi Kinerja</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</aside>