@extends('layouts.dosen')

@section('title', 'Dashboard Dosen Koordinator')
@section('subtitle', 'Monitoring kelas praktikum, validasi berita acara, dan seleksi asisten')

@section('content')
    <!-- Banner Sambutan -->
    <div class="bg-white p-6 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-xs text-[#706f6c]">Selamat datang kembali,</p>
            <h2 class="text-lg font-semibold text-[#1b1b18] mt-0.5">
                {{ Auth::user()->dosenKoordinator->nama_dosen ?? Auth::user()->username }}
            </h2>
            <p class="text-xs text-[#706f6c] mt-1">
                NIP: <span class="font-medium text-[#1b1b18]">{{ Auth::user()->dosenKoordinator->nip ?? Auth::user()->username }}</span>
            </p>
        </div>
        <div class="flex gap-2">
            <a href="#" class="px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium">
                Validasi Pertemuan
            </a>
        </div>
    </div>

    <!-- Ringkasan Statistik Dosen -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Kelas Praktikum Diampu</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h3 class="text-2xl font-semibold text-[#1b1b18]">{{ $totalKelas ?? 0 }}</h3>
                <span class="text-xs text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">Semester Aktif</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Asprak Bertugas</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h3 class="text-2xl font-semibold text-[#1b1b18]">{{ $totalAsprak ?? 0 }}</h3>
                <span class="text-xs text-[#706f6c]">Asisten</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Menunggu Validasi BA</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h3 class="text-2xl font-semibold text-[#1b1b18]">{{ $pendingValidasi ?? 0 }}</h3>
                <span class="text-xs text-amber-700 bg-amber-50 px-2 py-0.5 rounded">Pertemuan</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Pelamar Asprak Baru</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h3 class="text-2xl font-semibold text-[#1b1b18]">{{ $totalPelamar ?? 0 }}</h3>
                <span class="text-xs text-[#706f6c]">Kandidat</span>
            </div>
        </div>
    </div>

    <!-- Daftar Tugas & Aktivitas Koordinator -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-hidden">
        <div class="px-6 py-4 border-b border-[#e3e3e0]">
            <h3 class="text-sm font-semibold text-[#1b1b18]">Alur Kerja Dosen Koordinator</h3>
            <p class="text-xs text-[#706f6c] mt-0.5">Kelola tahapan praktikum dari rekrutmen hingga pengesahan nilai akhir.</p>
        </div>

        <div class="divide-y divide-[#e3e3e0]">
            <div class="px-6 py-4 flex items-center justify-between hover:bg-[#FDFDFC]">
                <div>
                    <p class="text-sm font-medium text-[#1b1b18]">1. Penilaian Seleksi Calon Asprak</p>
                    <p class="text-xs text-[#706f6c]">Input nilai tes tulis, wawancara, dan catatan penguji bagi pelamar mata kuliah Anda.</p>
                </div>
                <a href="#" class="px-4 py-1.5 rounded-sm border border-[#19140035] hover:border-black text-xs font-medium">
                    Buka Seleksi
                </a>
            </div>

            <div class="px-6 py-4 flex items-center justify-between hover:bg-[#FDFDFC]">
                <div>
                    <p class="text-sm font-medium text-[#1b1b18]">2. Validasi Berita Acara &amp; Presensi Asprak</p>
                    <p class="text-xs text-[#706f6c]">Verifikasi laporan pelaksanaan pertemuan praktikum yang diisi oleh Asprak.</p>
                </div>
                <a href="#" class="px-4 py-1.5 rounded-sm border border-[#19140035] hover:border-black text-xs font-medium">
                    Validasi
                </a>
            </div>

            <div class="px-6 py-4 flex items-center justify-between hover:bg-[#FDFDFC]">
                <div>
                    <p class="text-sm font-medium text-[#1b1b18]">3. Pengaturan Bobot &amp; Pengesahan Nilai Akhir</p>
                    <p class="text-xs text-[#706f6c]">Tentukan persentase komponen nilai praktikum dan tinjau rekap nilai akhir praktikan.</p>
                </div>
                <a href="#" class="px-4 py-1.5 rounded-sm border border-[#19140035] hover:border-black text-xs font-medium">
                    Kelola Nilai
                </a>
            </div>

            <div class="px-6 py-4 flex items-center justify-between hover:bg-[#FDFDFC]">
                <div>
                    <p class="text-sm font-medium text-[#1b1b18]">4. Evaluasi Kinerja Asisten Praktikum</p>
                    <p class="text-xs text-[#706f6c]">Isi skor penilaian kinerja tiap asisten di akhir periode praktikum.</p>
                </div>
                <a href="#" class="px-4 py-1.5 rounded-sm border border-[#19140035] hover:border-black text-xs font-medium">
                    Isi Evaluasi
                </a>
            </div>
        </div>
    </div>
@endsection