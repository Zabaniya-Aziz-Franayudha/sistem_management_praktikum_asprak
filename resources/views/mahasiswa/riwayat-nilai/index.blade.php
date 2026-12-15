@extends('layouts.mahasiswa')

@section('title', 'Riwayat Nilai Prasyarat')
@section('subtitle', 'Catat nilai mata kuliah yang telah ditempuh sebagai syarat pendaftaran asisten praktikum')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Input Nilai (1/3) -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit">
            <h3 class="text-sm font-semibold text-[#1b1b18] mb-1">Tambah Riwayat Nilai</h3>
            <p class="text-xs text-[#706f6c] mb-5">Sesuaikan dengan Kartu Hasil Studi (KHS) atau transkrip resmi.</p>

            <form method="POST" action="{{ route('mahasiswa.riwayat-nilai.store') }}" class="space-y-4 text-sm">
                @csrf

                <div>
                    <label for="kode_mk" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Mata Kuliah *</label>
                    <select id="kode_mk" name="kode_mk" required
                            class="w-full px-3 py-2 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach ($mataKuliahs as $mk)
                            <option value="{{ $mk->kode_mk }}" {{ old('kode_mk') === $mk->kode_mk ? 'selected' : '' }}>
                                {{ $mk->kode_mk }} - {{ $mk->nama_mk }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="nilai_huruf" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Nilai Huruf *</label>
                    <select id="nilai_huruf" name="nilai_huruf" required
                            class="w-full px-3 py-2 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        @foreach (['A' => 'A (4.00)', 'AB' => 'AB (3.50)', 'B' => 'B (3.00)', 'BC' => 'BC (2.50)', 'C' => 'C (2.00)', 'D' => 'D (1.00)', 'E' => 'E (0.00)'] as $huruf => $label)
                            <option value="{{ $huruf }}" {{ old('nilai_huruf', 'A') === $huruf ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="semester_ambil" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Semester Pengambilan *</label>
                    <input type="text" id="semester_ambil" name="semester_ambil"
                           value="{{ old('semester_ambil', '2025/2026 Ganjil') }}" required
                           placeholder="Contoh: 2025/2026 Ganjil"
                           class="w-full px-3 py-2 text-xs rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <button type="submit" class="w-full py-2 px-4 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                    Simpan Nilai
                </button>
            </form>
        </div>

        <!-- Tabel Riwayat Nilai (2/3) -->
        <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto h-fit">
            <div class="px-6 py-4 border-b border-[#e3e3e0] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-[#1b1b18]">Daftar Nilai Tersimpan</h3>
                    <p class="text-xs text-[#706f6c] mt-0.5">Digunakan otomatis untuk memverifikasi syarat lowongan Asprak.</p>
                </div>
                <a href="{{ route('mahasiswa.lowongan.index') }}" class="text-xs font-medium text-[#1b1b18] underline">
                    Lihat Lowongan &rarr;
                </a>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold">Mata Kuliah</th>
                        <th class="py-3 px-5 font-semibold">Semester Ambil</th>
                        <th class="py-3 px-5 font-semibold">Nilai</th>
                        <th class="py-3 px-5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($riwayatNilais as $nilai)
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3.5 px-5">
                                <span class="font-semibold text-[#1b1b18] block">{{ $nilai->kode_mk }}</span>
                                <span class="text-[#706f6c]">{{ $nilai->mataKuliah->nama_mk ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-5 text-[#1b1b18]">{{ $nilai->semester_ambil }}</td>
                            <td class="py-3.5 px-5">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $nilai->nilai_huruf }} ({{ number_format($nilai->nilai_angka, 2) }})
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <form action="{{ route('mahasiswa.riwayat-nilai.destroy', $nilai) }}" method="POST"
                                      onsubmit="return confirm('Hapus riwayat nilai {{ $nilai->kode_mk }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline font-medium cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-[#706f6c]">
                                Belum ada riwayat nilai mata kuliah yang dicatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection