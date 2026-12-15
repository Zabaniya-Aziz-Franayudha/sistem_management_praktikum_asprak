@extends('layouts.admin')

@section('title', 'Buat Pengumuman')
@section('subtitle', 'Publikasikan informasi terbaru ke dashboard pengguna')

@section('content')
    <div class="max-w-2xl bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
        @if ($errors->any())
            <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.pengumuman.store') }}" class="space-y-5 text-sm">
            @csrf

            <div>
                <label for="judul" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Judul Pengumuman *</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required
                       placeholder="Contoh: Pembukaan Pendaftaran Asisten Praktikum Semester Ganjil 2026/2027"
                       class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="target_peran" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Target Penerima *</label>
                    <select id="target_peran" name="target_peran" required
                            class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        @foreach (['Semua', 'Dosen', 'Asprak', 'Mahasiswa'] as $target)
                            <option value="{{ $target }}" {{ old('target_peran', 'Semua') === $target ? 'selected' : '' }}>
                                {{ $target === 'Semua' ? 'Semua Pengguna' : $target }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tanggal_posting" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Tanggal &amp; Waktu Posting *</label>
                    <input type="datetime-local" id="tanggal_posting" name="tanggal_posting"
                           value="{{ old('tanggal_posting', now()->format('Y-m-d\TH:i')) }}" required
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>
            </div>

            <div>
                <label for="isi_informasi" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Isi Informasi *</label>
                <textarea id="isi_informasi" name="isi_informasi" rows="6" required
                          placeholder="Tuliskan rincian pengumuman, jadwal penting, atau instruksi untuk pengguna..."
                          class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">{{ old('isi_informasi') }}</textarea>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                    Publikasikan
                </button>
                <a href="{{ route('admin.pengumuman.index') }}" class="px-5 py-2 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection