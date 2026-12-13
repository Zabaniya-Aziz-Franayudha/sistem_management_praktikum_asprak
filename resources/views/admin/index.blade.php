@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Ringkasan data master dan operasional laboratorium praktikum')

@section('content')
    <!-- Kartu Statistik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Program Studi</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h2 class="text-2xl font-semibold text-[#1b1b18]">{{ $totalProdi ?? 2 }}</h2>
                <span class="text-xs text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">Aktif</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Mata Kuliah Praktikum</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h2 class="text-2xl font-semibold text-[#1b1b18]">{{ $totalMk ?? 0 }}</h2>
                <span class="text-xs text-[#706f6c]">Terdaftar</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Ruang Laboratorium</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h2 class="text-2xl font-semibold text-[#1b1b18]">{{ $totalLab ?? 0 }}</h2>
                <span class="text-xs text-[#706f6c]">Ruangan</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg border border-[#e3e3e0] shadow-2xs">
            <p class="text-xs font-medium text-[#706f6c]">Total Pengguna Sistem</p>
            <div class="mt-2 flex items-baseline justify-between">
                <h2 class="text-2xl font-semibold text-[#1b1b18]">{{ $totalUsers ?? \App\Models\User::count() }}</h2>
                <span class="text-xs text-[#706f6c]">Akun</span>
            </div>
        </div>
    </div>

    <!-- Panel Akses Cepat Master Data Tahap A -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-hidden">
        <div class="px-6 py-4 border-b border-[#e3e3e0] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-semibold text-[#1b1b18]">Kelola Data Master (Tahap A)</h3>
                <p class="text-xs text-[#706f6c] mt-0.5">Lengkapi data dasar sebelum membuka lowongan asisten dan penjadwalan kelas.</p>
            </div>
        </div>

        <div class="divide-y divide-[#e3e3e0]">
            <div class="px-6 py-4 flex items-center justify-between hover:bg-[#FDFDFC]">
                <div>
                    <p class="text-sm font-medium text-[#1b1b18]">1. Program Studi</p>
                    <p class="text-xs text-[#706f6c]">Kelola kode prodi, nama program studi, dan jenjang pendidikan.</p>
                </div>
                <a href="#" class="px-4 py-1.5 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium">
                    Kelola
                </a>
            </div>

            <div class="px-6 py-4 flex items-center justify-between hover:bg-[#FDFDFC]">
                <div>
                    <p class="text-sm font-medium text-[#1b1b18]">2. Tahun Akademik</p>
                    <p class="text-xs text-[#706f6c]">Atur periode semester Ganjil/Genap yang sedang aktif berjalan.</p>
                </div>
                <a href="#" class="px-4 py-1.5 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium">
                    Kelola
                </a>
            </div>

            <div class="px-6 py-4 flex items-center justify-between hover:bg-[#FDFDFC]">
                <div>
                    <p class="text-sm font-medium text-[#1b1b18]">3. Mata Kuliah</p>
                    <p class="text-xs text-[#706f6c]">Daftar mata kuliah berpraktikum beserta SKS dan semester paket.</p>
                </div>
                <a href="#" class="px-4 py-1.5 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium">
                    Kelola
                </a>
            </div>

            <div class="px-6 py-4 flex items-center justify-between hover:bg-[#FDFDFC]">
                <div>
                    <p class="text-sm font-medium text-[#1b1b18]">4. Ruang Laboratorium</p>
                    <p class="text-xs text-[#706f6c]">Data ruangan lab komputer, lokasi gedung, dan kapasitas praktikan.</p>
                </div>
                <a href="#" class="px-4 py-1.5 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium">
                    Kelola
                </a>
            </div>

            <div class="px-6 py-4 flex items-center justify-between hover:bg-[#FDFDFC]">
                <div>
                    <p class="text-sm font-medium text-[#1b1b18]">5. Kriteria Evaluasi Kinerja</p>
                    <p class="text-xs text-[#706f6c]">Indikator penilaian kinerja asisten praktikum beserta skala maksimalnya.</p>
                </div>
                <a href="#" class="px-4 py-1.5 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium">
                    Kelola
                </a>
            </div>
        </div>
    </div>
@endsection