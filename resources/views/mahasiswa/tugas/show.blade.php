@extends('layouts.mahasiswa')

@section('title', 'Detail & Pengumpulan Tugas')
@section('subtitle', 'Unggah file jawaban praktikum dan lihat hasil penilaian')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    @php
        $sudahLewatTenggat = now()->greaterThan($tugasPraktikum->tenggat_waktu);
        $sudahDinilai = $pengumpulan && ! is_null($pengumpulan->nilai_mentah);
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Detail Instruksi & Hasil Koreksi (2/3) -->
        <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 space-y-5">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-[#e3e3e0]">
                <div>
                    <span class="text-xs font-semibold text-[#706f6c]">
                        {{ $tugasPraktikum->kelasPraktikum->kode_mk }} &mdash; {{ $tugasPraktikum->kelasPraktikum->nama_kelas }}
                    </span>
                    <h3 class="text-base font-semibold text-[#1b1b18] mt-0.5">{{ $tugasPraktikum->judul_tugas }}</h3>
                </div>
                <a href="{{ route('mahasiswa.tugas.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline shrink-0">
                    &larr; Daftar Tugas
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                <div>
                    <span class="text-[#706f6c] block">Tenggat Pengumpulan</span>
                    <span class="font-semibold text-[#1b1b18]">{{ $tugasPraktikum->tenggat_waktu?->format('d M Y, H:i') }}</span>
                </div>
                <div>
                    <span class="text-[#706f6c] block">Nilai Maksimal</span>
                    <span class="font-semibold text-[#1b1b18]">{{ number_format($tugasPraktikum->nilai_maksimal, 2) }}</span>
                </div>
                <div>
                    <span class="text-[#706f6c] block">Status Pengumpulan</span>
                    <span class="font-semibold text-[#1b1b18]">
                        {{ $pengumpulan ? 'Sudah Dikumpulkan' : 'Belum Dikumpulkan' }}
                    </span>
                </div>
            </div>

            <div class="text-xs">
                <span class="font-semibold text-[#1b1b18] block mb-1">Instruksi Tugas:</span>
                <div class="p-4 rounded-md bg-[#FDFDFC] border border-[#e3e3e0] text-[#1b1b18] whitespace-pre-line leading-relaxed">
                    {{ $tugasPraktikum->deskripsi ?: 'Tidak ada instruksi tambahan.' }}
                </div>
            </div>

            @if ($pengumpulan)
                <div class="p-4 rounded-md bg-[#FDFDFC] border border-[#e3e3e0] text-xs space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-semibold text-[#1b1b18]">
                            Dikumpulkan pada {{ $pengumpulan->waktu_kumpul?->format('d M Y, H:i') }}
                        </span>
                        <a href="{{ asset('storage/' . $pengumpulan->file_jawaban) }}" target="_blank"
                           class="px-3 py-1 rounded-sm border border-[#e3e3e0] hover:border-black bg-white font-medium text-[#1b1b18]">
                            Unduh File Jawaban
                        </a>
                    </div>

                    @if ($sudahDinilai)
                        <div class="pt-2 border-t border-[#e3e3e0] flex flex-wrap items-center justify-between gap-2">
                            <span class="text-[#706f6c]">Nilai Diperoleh:</span>
                            <span class="text-sm font-bold text-[#1b1b18]">
                                {{ number_format($pengumpulan->nilai_mentah, 2) }} / {{ number_format($tugasPraktikum->nilai_maksimal, 2) }}
                            </span>
                        </div>
                    @endif

                    @if ($pengumpulan->catatan_koreksi)
                        <div class="pt-2 border-t border-[#e3e3e0]">
                            <span class="font-medium text-[#1b1b18] block">Catatan Koreksi:</span>
                            <p class="text-[#706f6c] mt-0.5">{{ $pengumpulan->catatan_koreksi }}</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Form Unggah Jawaban (1/3) -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit">
            <h3 class="text-sm font-semibold text-[#1b1b18] mb-1">Unggah Jawaban</h3>
            <p class="text-xs text-[#706f6c] mb-4">Format didukung: PDF, DOCX, ZIP, RAR, atau file kode sumber (Maks 15 MB).</p>

            @if ($sudahDinilai)
                <div class="p-3.5 rounded-md bg-[#FDFDFC] border border-[#e3e3e0] text-xs text-[#706f6c]">
                    Jawaban sudah dinilai oleh Asisten Praktikum sehingga tidak dapat diperbarui lagi.
                </div>
            @elseif (! $pengumpulan && $sudahLewatTenggat)
                <div class="p-3.5 rounded-md bg-red-50 border border-red-200 text-xs text-red-700">
                    Batas waktu pengumpulan tugas telah berakhir.
                </div>
            @else
                <form method="POST" action="{{ route('mahasiswa.tugas.kumpulkan', $tugasPraktikum) }}" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label for="file_jawaban" class="block font-medium text-[#1b1b18] mb-1.5">
                            {{ $pengumpulan ? 'Pilih File Jawaban Baru *' : 'Pilih File Jawaban *' }}
                        </label>
                        <input type="file" id="file_jawaban" name="file_jawaban" required
                               class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-[#FDFDFC]">
                    </div>

                    <button type="submit" class="w-full py-2 px-4 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                        {{ $pengumpulan ? 'Perbarui File Jawaban' : 'Kumpulkan Tugas' }}
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection