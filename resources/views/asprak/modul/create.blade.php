@extends('layouts.asprak')

@section('title', 'Unggah Modul Praktikum')
@section('subtitle', 'Tambahkan materi modul baru untuk dipilih saat membuat sesi pertemuan')

@section('content')
    <div class="max-w-xl bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
        @if ($errors->any())
            <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('asprak.modul.store') }}" enctype="multipart/form-data" class="space-y-5 text-sm">
            @csrf

            <div>
                <label for="id_kelas" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Kelas Praktikum *</label>
                <select id="id_kelas" name="id_kelas" required
                        class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                    <option value="">-- Pilih Kelas Ampuan Aktif --</option>
                    @foreach ($kelasAktif as $k)
                        <option value="{{ $k->id_kelas }}" {{ (string) old('id_kelas') === (string) $k->id_kelas ? 'selected' : '' }}>
                            {{ $k->kode_mk }} - {{ $k->nama_kelas }} ({{ $k->mataKuliah->nama_mk ?? '' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="pertemuan_ke" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Pertemuan Ke- *</label>
                    <input type="number" id="pertemuan_ke" name="pertemuan_ke" value="{{ old('pertemuan_ke', 1) }}" min="1" max="20" required
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div class="sm:col-span-2">
                    <label for="judul_modul" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Judul Modul *</label>
                    <input type="text" id="judul_modul" name="judul_modul" value="{{ old('judul_modul') }}" required
                           placeholder="Contoh: Modul 1 - Pengenalan SQL & DDL"
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Deskripsi Singkat (Opsional)</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                          placeholder="Ringkasan materi atau capaian pembelajaran modul..."
                          class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label for="file_modul" class="block text-xs font-medium text-[#1b1b18] mb-1.5">File Modul (PDF/DOCX/PPTX/ZIP, Maks 10MB) *</label>
                <input type="file" id="file_modul" name="file_modul" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip" required
                       class="w-full px-3 py-2 text-xs rounded-md border border-[#e3e3e0] bg-[#FDFDFC]">
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                    Simpan Modul
                </button>
                <a href="{{ route('asprak.modul.index') }}" class="px-5 py-2 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection