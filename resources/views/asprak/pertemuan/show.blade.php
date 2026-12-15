@extends('layouts.asprak')

@section('title', 'Berita Acara & Presensi Sesi')
@section('subtitle', 'Perbarui berita acara pelaksanaan, catat jam mengajar Anda, dan isi kehadiran praktikan')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Update Berita Acara (2/3) -->
            <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6">
                <div class="flex items-start justify-between gap-4 pb-4 mb-5 border-b border-[#e3e3e0]">
                    <div>
                        <span class="text-xs font-semibold text-[#706f6c]">
                            {{ $pertemuanPraktikum->kelasPraktikum->kode_mk }} &mdash; {{ $pertemuanPraktikum->kelasPraktikum->nama_kelas }}
                        </span>
                        <h3 class="text-base font-semibold text-[#1b1b18] mt-0.5">
                            Pertemuan Ke-{{ $pertemuanPraktikum->pertemuan_ke }} &bull; Status: {{ $pertemuanPraktikum->status_validasi }}
                        </h3>
                    </div>
                    <a href="{{ route('asprak.pertemuan.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline shrink-0">
                        &larr; Daftar Pertemuan
                    </a>
                </div>

                <form method="POST" action="{{ route('asprak.pertemuan.update', $pertemuanPraktikum) }}" class="space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block font-medium text-[#1b1b18] mb-1">Modul Praktikum *</label>
                        <select name="id_modul" required
                                class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            @foreach ($daftarModulKelas as $m)
                                <option value="{{ $m->id_modul }}"
                                        {{ (string) old('id_modul', $pertemuanPraktikum->id_modul) === (string) $m->id_modul ? 'selected' : '' }}>
                                    Pertemuan {{ $m->pertemuan_ke }} &mdash; {{ $m->judul_modul }}
                                </option>
                            @endforeach
                        </select>
                        @if ($pertemuanPraktikum->file_modul)
                            <a href="{{ asset('storage/' . $pertemuanPraktikum->file_modul) }}" target="_blank"
                               class="inline-block mt-1.5 text-[#1b1b18] underline">
                                Lihat / Unduh File Modul ({{ basename($pertemuanPraktikum->file_modul) }})
                            </a>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-[#1b1b18] mb-1">Tanggal Pelaksanaan</label>
                            <input type="date" name="tanggal_pelaksanaan"
                                   value="{{ old('tanggal_pelaksanaan', $pertemuanPraktikum->tanggal_pelaksanaan?->toDateString() ?? now()->toDateString()) }}"
                                   class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                        </div>
                        <div>
                            <label class="block font-medium text-[#1b1b18] mb-1">Status Pelaksanaan *</label>
                            <select name="status_validasi" required
                                    class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                                <option value="Menunggu Validasi" {{ old('status_validasi', $pertemuanPraktikum->status_validasi) === 'Menunggu Validasi' ? 'selected' : '' }}>
                                    Terlaksana (Ajukan Validasi Dosen)
                                </option>
                                <option value="Belum Terlaksana" {{ old('status_validasi', $pertemuanPraktikum->status_validasi) === 'Belum Terlaksana' ? 'selected' : '' }}>
                                    Belum Terlaksana
                                </option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium text-[#1b1b18] mb-1">Berita Acara Pelaksanaan</label>
                        <textarea name="berita_acara" rows="3"
                                  class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">{{ old('berita_acara', $pertemuanPraktikum->berita_acara) }}</textarea>
                    </div>

                    @if ($pertemuanPraktikum->status_validasi !== 'Tervalidasi')
                        <button type="submit" class="px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                            Simpan Berita Acara
                        </button>
                    @endif
                </form>
            </div>

            <!-- Form Presensi Mengajar Asprak (1/3) -->
            <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h3 class="text-sm font-semibold text-[#1b1b18]">Presensi Mengajar Anda</h3>
                    @if ($presensiAsprakSaya)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-blue-50 text-blue-700 border border-blue-200">
                            {{ $presensiAsprakSaya->status_validasi }}
                        </span>
                    @endif
                </div>
                <p class="text-xs text-[#706f6c] mb-4">Catat jam masuk dan keluar sesi ini untuk validasi kehadiran Asprak.</p>

                <form method="POST" action="{{ route('asprak.presensi-asprak.store') }}" class="space-y-3.5 text-xs">
                    @csrf
                    <input type="hidden" name="id_pertemuan" value="{{ $pertemuanPraktikum->id_pertemuan }}">

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium text-[#1b1b18] mb-1">Jam Masuk *</label>
                            <input type="time" name="jam_masuk" required
                                   value="{{ $presensiAsprakSaya?->jam_masuk ? substr($presensiAsprakSaya->jam_masuk, 0, 5) : substr($pertemuanPraktikum->kelasPraktikum->jam_mulai, 0, 5) }}"
                                   class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                        </div>
                        <div>
                            <label class="block font-medium text-[#1b1b18] mb-1">Jam Keluar *</label>
                            <input type="time" name="jam_keluar" required
                                   value="{{ $presensiAsprakSaya?->jam_keluar ? substr($presensiAsprakSaya->jam_keluar, 0, 5) : substr($pertemuanPraktikum->kelasPraktikum->jam_selesai, 0, 5) }}"
                                   class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                        </div>
                    </div>

                    @if ($presensiAsprakSaya?->status_validasi !== 'Valid')
                        <button type="submit" class="w-full py-2 px-4 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                            {{ $presensiAsprakSaya ? 'Perbarui Presensi Asprak' : 'Simpan Presensi Asprak' }}
                        </button>
                    @endif
                </form>
            </div>
        </div>

        <!-- Tabel Presensi Praktikan -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
            <form method="POST" action="{{ route('asprak.pertemuan.presensi.store', $pertemuanPraktikum) }}">
                @csrf
                <div class="px-6 py-4 border-b border-[#e3e3e0] flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-semibold text-[#1b1b18]">Daftar Presensi Mahasiswa Praktikan</h3>
                        <p class="text-xs text-[#706f6c] mt-0.5">Tentukan status kehadiran praktikan (Hadir, Izin, Sakit, atau Alpa).</p>
                    </div>

                    @if ($pertemuanPraktikum->presensiPraktikan->isNotEmpty())
                        <button type="submit" class="px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                            Simpan Presensi Praktikan
                        </button>
                    @endif
                </div>

                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                            <th class="py-3 px-5 font-semibold w-12">No</th>
                            <th class="py-3 px-5 font-semibold">NIM</th>
                            <th class="py-3 px-5 font-semibold">Nama Praktikan</th>
                            <th class="py-3 px-5 font-semibold">Status Kehadiran</th>
                            <th class="py-3 px-5 font-semibold">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e3e3e0]">
                        @forelse ($pertemuanPraktikum->presensiPraktikan as $index => $absen)
                            <tr class="hover:bg-[#FDFDFC]">
                                <td class="py-3 px-5 text-[#706f6c]">{{ $index + 1 }}</td>
                                <td class="py-3 px-5 font-semibold text-[#1b1b18] whitespace-nowrap">
                                    {{ $absen->pesertaPraktikum->nim ?? '-' }}
                                </td>
                                <td class="py-3 px-5 text-[#1b1b18]">
                                    {{ $absen->pesertaPraktikum->mahasiswa->nama ?? '-' }}
                                </td>
                                <td class="py-3 px-5 whitespace-nowrap">
                                    <div class="flex flex-wrap items-center gap-3">
                                        @foreach (['Hadir', 'Izin', 'Sakit', 'Alpa'] as $opsi)
                                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                <input type="radio"
                                                       name="presensi[{{ $absen->id_presensi_praktikan }}][status_kehadiran]"
                                                       value="{{ $opsi }}"
                                                       {{ $absen->status_kehadiran === $opsi ? 'checked' : '' }}
                                                       class="accent-[#1b1b18]">
                                                <span>{{ $opsi }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-3 px-5">
                                    <input type="text"
                                           name="presensi[{{ $absen->id_presensi_praktikan }}][keterangan]"
                                           value="{{ $absen->keterangan }}"
                                           placeholder="Opsional..."
                                           class="w-full min-w-40 px-2.5 py-1 rounded-sm border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-[#706f6c]">
                                    Belum ada praktikan aktif yang terdaftar pada kelas ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </form>
        </div>
    </div>
@endsection