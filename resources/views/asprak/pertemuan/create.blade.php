@extends('layouts.asprak')

@section('title', 'Tambah Sesi Pertemuan')
@section('subtitle', 'Pilih modul praktikum yang sudah diunggah untuk membuka sesi pertemuan & presensi')

@section('content')
    <div class="max-w-2xl bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
        @if ($errors->any())
            <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if ($daftarModul->isEmpty())
            <div class="p-4 rounded-md bg-amber-50 border border-amber-200 text-amber-900 text-xs space-y-3">
                <p>Belum ada data <strong>Modul Praktikum</strong> pada kelas ampuan aktif Anda. Silakan unggah modul terlebih dahulu sebelum membuat sesi pertemuan.</p>
                <a href="{{ route('asprak.modul.create') }}"
                   class="inline-block px-4 py-2 rounded-sm bg-[#1b1b18] text-white font-medium">
                    + Unggah Modul Sekarang
                </a>
            </div>
        @else
            <form method="POST" action="{{ route('asprak.pertemuan.store') }}" class="space-y-5 text-sm">
                @csrf

                <div>
                    <label for="id_modul" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Pilih Modul Praktikum *</label>
                    <select id="id_modul" name="id_modul" required
                            class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        <option value="">-- Pilih Kelas &amp; Modul Pertemuan --</option>
                        @foreach ($daftarModul as $m)
                            <option value="{{ $m->id_modul }}"
                                    {{ (string) old('id_modul') === (string) $m->id_modul || (! old('id_modul') && (string) $selectedKelasId === (string) $m->id_kelas) ? 'selected' : '' }}>
                                {{ $m->kelasPraktikum->kode_mk ?? '-' }} ({{ $m->kelasPraktikum->nama_kelas ?? '-' }}) &mdash; Pertemuan {{ $m->pertemuan_ke }}: {{ $m->judul_modul }}
                            </option>
                        @endforeach
                    </select>
                    <span class="text-[11px] text-[#706f6c] mt-1 block">
                        Nomor pertemuan, judul modul, dan lampiran file akan otomatis diambil dari data Modul Praktikum terpilih.
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tanggal_pelaksanaan" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Tanggal Pelaksanaan</label>
                        <input type="date" id="tanggal_pelaksanaan" name="tanggal_pelaksanaan" value="{{ old('tanggal_pelaksanaan', now()->toDateString()) }}"
                               class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>

                    <div>
                        <label for="status_validasi" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Status Pelaksanaan *</label>
                        <select id="status_validasi" name="status_validasi" required
                                class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            <option value="Menunggu Validasi" {{ old('status_validasi', 'Menunggu Validasi') === 'Menunggu Validasi' ? 'selected' : '' }}>
                                Terlaksana (Ajukan Validasi Dosen)
                            </option>
                            <option value="Belum Terlaksana" {{ old('status_validasi') === 'Belum Terlaksana' ? 'selected' : '' }}>
                                Belum Terlaksana
                            </option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="berita_acara" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Berita Acara Praktikum</label>
                    <textarea id="berita_acara" name="berita_acara" rows="4"
                              placeholder="Catat jalannya praktikum, kendala lab, atau ringkasan evaluasi..."
                              class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">{{ old('berita_acara') }}</textarea>
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <button type="submit" class="px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                        Simpan &amp; Isi Presensi
                    </button>
                    <a href="{{ route('asprak.pertemuan.index') }}" class="px-5 py-2 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium">
                        Batal
                    </a>
                </div>
            </form>
        @endif
    </div>
@endsection