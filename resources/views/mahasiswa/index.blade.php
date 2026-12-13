@extends('layouts.mahasiswa')

@section('title', 'Dashboard Mahasiswa')
@section('subtitle', 'Informasi jadwal praktikum, pengumpulan tugas, nilai, dan lowongan asisten')

@section('content')
    <!-- Identitas Mahasiswa -->
    <div class="bg-white p-6 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-xs text-[#706f6c]">Halo, Praktikan</p>
            <h2 class="text-lg font-semibold text-[#1b1b18] mt-0.5">
                {{ Auth::user()->mahasiswa->nama ?? 'Mahasiswa (' . Auth::user()->nim . ')' }}
            </h2>
            <p class="text-xs text-[#706f6c] mt-1">
                NIM: <span class="font-medium text-[#1b1b18]">{{ Auth::user()->nim }}</span>
                @if(Auth::user()->mahasiswa?->angkatan)
                    &bull; Angkatan {{ Auth::user()->mahasiswa->angkatan }}
                @endif
            </p>
        </div>
        <div class="flex gap-2">
            <a href="#" class="px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium">
                Daftar Asprak
            </a>
        </div>
    </div>

    <!-- Ringkasan Statistik Mahasiswa -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Praktikum Diikuti</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h3 class="text-2xl font-semibold text-[#1b1b18]">{{ $totalPraktikum ?? 0 }}</h3>
                <span class="text-xs text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">Aktif</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Tugas Belum Dikumpul</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h3 class="text-2xl font-semibold text-[#1b1b18]">{{ $tugasPending ?? 0 }}</h3>
                <span class="text-xs text-amber-700 bg-amber-50 px-2 py-0.5 rounded">Tenggat</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Persentase Kehadiran</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h3 class="text-2xl font-semibold text-[#1b1b18]">{{ $persenHadir ?? '0%' }}</h3>
                <span class="text-xs text-[#706f6c]">Presensi</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Lowongan Asprak Dibuka</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h3 class="text-2xl font-semibold text-[#1b1b18]">{{ $lowonganAktif ?? 0 }}</h3>
                <span class="text-xs text-[#706f6c]">Mata Kuliah</span>
            </div>
        </div>
    </div>

    <!-- Dua Kolom Konten Utama -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Jadwal Praktikum Minggu Ini -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-hidden">
            <div class="px-6 py-4 border-b border-[#e3e3e0] flex items-center justify-between">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Jadwal Shift Praktikum Saya</h3>
                <a href="#" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline">Pilih Shift</a>
            </div>
            <div class="p-6 text-center text-xs text-[#706f6c]">
                Belum ada jadwal shift praktikum yang dipilih pada semester aktif.
            </div>
        </div>

        <!-- Pengumuman & Lowongan Asprak -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-hidden">
            <div class="px-6 py-4 border-b border-[#e3e3e0] flex items-center justify-between">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Rekrutmen Asisten Praktikum</h3>
                <a href="#" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline">Lihat Semua</a>
            </div>
            <div class="p-6">
                <p class="text-xs text-[#706f6c] leading-relaxed">
                    Mahasiswa yang telah lulus mata kuliah prasyarat dengan nilai minimum yang ditentukan dapat mengajukan lamaran sebagai Asisten Praktikum dengan mengunggah CV dan Transkrip Nilai.
                </p>
                <div class="mt-4">
                    <a href="#" class="inline-block px-4 py-1.5 rounded-sm border border-[#19140035] hover:border-black text-xs font-medium text-[#1b1b18]">
                        Cek Syarat &amp; Lowongan
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection