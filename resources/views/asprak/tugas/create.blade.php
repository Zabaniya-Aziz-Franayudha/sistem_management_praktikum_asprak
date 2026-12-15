@extends('layouts.asprak')

@section('title', 'Buat Tugas Praktikum')
@section('subtitle', 'Tambahkan instruksi tugas dan tenggat pengumpulan untuk kelas ampuan')

@section('content')
    <div class="max-w-2xl bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
        @if ($errors->any())
            <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('asprak.tugas.store') }}" class="space-y-5 text-sm">
            @csrf

            <div>
                <label for="id_kelas" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Kelas Praktikum *</label>
                <select id="id_kelas" name="id_kelas" required
                        class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                    <option value="">-- Pilih Kelas Ampuan Aktif --</option>
                    @foreach ($kelasAktif as $k)
                        <option value="{{ $k->id_kelas }}"
                                {{ (string) old('id_kelas', $selectedKelasId) === (string) $k->id_kelas ? 'selected' : '' }}>
                            {{ $k->kode_mk }} - {{ $k->nama_kelas }} ({{ $k->mataKuliah->nama_mk ?? '' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="judul_tugas" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Judul Tugas *</label>
                <input type="text" id="judul_tugas" name="judul_tugas" value="{{ old('judul_tugas') }}" required
                       placeholder="Contoh: Tugas Praktikum 1 - Query SQL Lanjutan"
                       class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tenggat_waktu" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Tenggat Waktu *</label>
                    <input type="datetime-local" id="tenggat_waktu" name="tenggat_waktu"
                           value="{{ old('tenggat_waktu', now()->addDays(7)->format('Y-m-d\TH:i')) }}" required
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div>
                    <label for="nilai_maksimal" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Nilai Maksimal *</label>
                    <input type="number" step="0.01" id="nilai_maksimal" name="nilai_maksimal"
                           value="{{ old('nilai_maksimal', '100.00') }}" min="1" max="100" required
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Instruksi / Deskripsi Tugas</label>
                <textarea id="deskripsi" name="deskripsi" rows="4"
                          placeholder="Tuliskan ketentuan pengerjaan, format file, atau kriteria penilaian..."
                          class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                    Simpan Tugas
                </button>
                <a href="{{ route('asprak.tugas.index') }}" class="px-5 py-2 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection