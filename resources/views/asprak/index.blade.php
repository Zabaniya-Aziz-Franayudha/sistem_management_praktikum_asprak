@extends('layouts.asprak')

@section('title', 'Dashboard Asisten Praktikum')
@section('subtitle', 'Pengelolaan pertemuan praktikum, presensi praktikan, koreksi tugas, dan honorarium')

@section('content')
    <!-- Banner Identitas Asprak -->
    <div class="bg-white p-6 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <p class="text-xs text-[#706f6c]">Selamat bertugas,</p>
                <span class="text-[11px] font-medium px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">
                    Asprak Aktif
                </span>
            </div>
            <h2 class="text-lg font-semibold text-[#1b1b18] mt-1">
                {{ Auth::user()->mahasiswa->nama ?? 'Asisten Praktikum (' . Auth::user()->nim . ')' }}
            </h2>
            <p class="text-xs text-[#706f6c] mt-1">
                NIM: <span class="font-medium text-[#1b1b18]">{{ Auth::user()->nim }}</span>
                &bull; Rekening Pencairan:
                <span class="font-medium text-[#1b1b18]">
                    {{ $infoRekening ?? 'Belum dilengkapi' }}
                </span>
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="#" class="px-4 py-2 rounded-sm border border-[#19140035] hover:border-black bg-white text-[#1b1b18] text-xs font-medium">
                Catat Presensi Masuk
            </a>
            <a href="#" class="px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium">
                Input Berita Acara
            </a>
        </div>
    </div>

    <!-- Kartu Statistik Asprak -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Shift Praktikum Diampu</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h3 class="text-2xl font-semibold text-[#1b1b18]">{{ $totalShift ?? 0 }}</h3>
                <span class="text-xs text-[#706f6c]">Kelas / Shift</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Pertemuan Tervalidasi</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h3 class="text-2xl font-semibold text-[#1b1b18]">{{ $pertemuanValid ?? 0 }}</h3>
                <span class="text-xs text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">Sesi</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Tugas Perlu Dikoreksi</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h3 class="text-2xl font-semibold text-[#1b1b18]">{{ $belumDikoreksi ?? 0 }}</h3>
                <span class="text-xs text-amber-700 bg-amber-50 px-2 py-0.5 rounded">Submission</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Estimasi Honor Bulan Ini</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h3 class="text-2xl font-semibold text-[#1b1b18]">{{ $estimasiHonor ?? 'Rp 0' }}</h3>
                <span class="text-xs text-[#706f6c]">Akumulasi</span>
            </div>
        </div>
    </div>

    <!-- Dua Kolom Operasional Asprak -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri (2/3): Alur Tugas Mingguan Asprak -->
        <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-hidden">
            <div class="px-6 py-4 border-b border-[#e3e3e0] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-[#1b1b18]">Operasional Praktikum Mingguan</h3>
                    <p class="text-xs text-[#706f6c] mt-0.5">Tahapan yang dikerjakan asisten setiap sesi praktikum berlangsung.</p>
                </div>
            </div>

            <div class="divide-y divide-[#e3e3e0]">
                <div class="px-6 py-4 flex items-center justify-between hover:bg-[#FDFDFC]">
                    <div>
                        <p class="text-sm font-medium text-[#1b1b18]">1. Presensi Kehadiran Asprak &amp; Praktikan</p>
                        <p class="text-xs text-[#706f6c]">Catat jam masuk/keluar asisten serta status kehadiran mahasiswa tiap pertemuan.</p>
                    </div>
                    <a href="#" class="px-4 py-1.5 rounded-sm border border-[#19140035] hover:border-black text-xs font-medium shrink-0">
                        Buka Presensi
                    </a>
                </div>

                <div class="px-6 py-4 flex items-center justify-between hover:bg-[#FDFDFC]">
                    <div>
                        <p class="text-sm font-medium text-[#1b1b18]">2. Pengisian Berita Acara Pertemuan</p>
                        <p class="text-xs text-[#706f6c]">Catat ringkasan materi dan jalannya praktikum untuk divalidasi Dosen Koordinator.</p>
                    </div>
                    <a href="#" class="px-4 py-1.5 rounded-sm border border-[#19140035] hover:border-black text-xs font-medium shrink-0">
                        Isi Laporan
                    </a>
                </div>

                <div class="px-6 py-4 flex items-center justify-between hover:bg-[#FDFDFC]">
                    <div>
                        <p class="text-sm font-medium text-[#1b1b18]">3. Unggah Modul &amp; Buat Tugas Praktikum</p>
                        <p class="text-xs text-[#706f6c]">Bagikan file modul pertemuan dan atur tenggat pengumpulan tugas praktikan.</p>
                    </div>
                    <a href="#" class="px-4 py-1.5 rounded-sm border border-[#19140035] hover:border-black text-xs font-medium shrink-0">
                        Kelola Modul
                    </a>
                </div>

                <div class="px-6 py-4 flex items-center justify-between hover:bg-[#FDFDFC]">
                    <div>
                        <p class="text-sm font-medium text-[#1b1b18]">4. Koreksi Jawaban &amp; Input Nilai Mentah</p>
                        <p class="text-xs text-[#706f6c]">Periksa file jawaban yang dikumpulkan praktikan dan berikan catatan koreksi.</p>
                    </div>
                    <a href="#" class="px-4 py-1.5 rounded-sm border border-[#19140035] hover:border-black text-xs font-medium shrink-0">
                        Koreksi Tugas
                    </a>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan (1/3): Jadwal Shift & Status Pencairan Honor -->
        <div class="space-y-6">
            <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-hidden">
                <div class="px-6 py-4 border-b border-[#e3e3e0] flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-[#1b1b18]">Jadwal Shift Mengajar</h3>
                    <a href="#" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline">Tukar Shift</a>
                </div>
                <div class="p-6 text-center text-xs text-[#706f6c]">
                    Belum ada penugasan shift praktikum aktif pada semester ini.
                </div>
            </div>

            <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-hidden">
                <div class="px-6 py-4 border-b border-[#e3e3e0]">
                    <h3 class="text-sm font-semibold text-[#1b1b18]">Status Honorarium Terakhir</h3>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="text-[#706f6c]">Periode</span>
                        <span class="font-medium text-[#1b1b18]">{{ now()->translatedFormat('F Y') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs mb-4">
                        <span class="text-[#706f6c]">Status Pencairan</span>
                        <span class="px-2 py-0.5 rounded bg-[#f4f4f1] text-[#706f6c]">Menunggu Rekap</span>
                    </div>
                    <a href="#" class="block text-center w-full py-2 rounded-sm border border-[#19140035] hover:border-black text-xs font-medium text-[#1b1b18]">
                        Lengkapi Data Rekening
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection