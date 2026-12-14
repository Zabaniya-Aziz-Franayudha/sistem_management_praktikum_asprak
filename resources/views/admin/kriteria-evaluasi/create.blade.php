@extends('layouts.admin')

@section('title', 'Tambah Kriteria Evaluasi')
@section('subtitle', 'Tambahkan indikator penilaian kinerja Asisten Praktikum')

@section('content')
    <div class="max-w-xl bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
        @if ($errors->any())
            <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.kriteria-evaluasi.store') }}" class="space-y-5 text-sm">
            @csrf

            <div>
                <label for="nama_kriteria" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Nama Kriteria *</label>
                <input type="text" id="nama_kriteria" name="nama_kriteria" value="{{ old('nama_kriteria') }}" required
                       placeholder="Contoh: Kedisiplinan & Ketepatan Waktu"
                       class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
            </div>

            <div>
                <label for="skala_maksimal" class="block text-xs font-medium text-[#1b1b18] mb-1.5">
                    Skala Skor Maksimal *
                    <span class="text-[#706f6c] font-normal">(Default: 5 untuk skala Likert 1–5)</span>
                </label>
                <input type="number" min="1" max="100" id="skala_maksimal" name="skala_maksimal"
                       value="{{ old('skala_maksimal', 5) }}" required
                       class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Deskripsi / Rubrik Penilaian (Opsional)</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                          placeholder="Contoh: Kehadiran tepat waktu pada setiap sesi shift praktikum dan ketertiban pengisian berita acara."
                          class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                    Simpan Kriteria
                </button>
                <a href="{{ route('admin.kriteria-evaluasi.index') }}" class="px-5 py-2 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection