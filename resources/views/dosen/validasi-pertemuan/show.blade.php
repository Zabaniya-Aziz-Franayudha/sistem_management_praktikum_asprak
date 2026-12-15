@extends('layouts.dosen')

@section('title', 'Detail Validasi Pertemuan')
@section('subtitle', 'Verifikasi berita acara sesi praktikum, presensi Asprak, dan rekap kehadiran mahasiswa')

@section('content')
    <div class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Berita Acara & Form Validasi Sesi (2/3) -->
            <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 space-y-4">
                <div class="flex items-start justify-between gap-4 pb-4 border-b border-[#e3e3e0]">
                    <div>
                        <span class="text-xs font-semibold text-[#706f6c]">
                            {{ $pertemuanPraktikum->kelasPraktikum->kode_mk }} &mdash; {{ $pertemuanPraktikum->kelasPraktikum->nama_kelas }}
                        </span>
                        <h3 class="text-base font-semibold text-[#1b1b18] mt-0.5">
                            Pertemuan Ke-{{ $pertemuanPraktikum->pertemuan_ke }}: {{ $pertemuanPraktikum->judul_modul }}
                        </h3>
                    </div>
                    <a href="{{ route('dosen.validasi-pertemuan.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline shrink-0">
                        &larr; Kembali
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                    <div>
                        <span class="text-[#706f6c] block">Tanggal Pelaksanaan</span>
                        <span class="font-semibold text-[#1b1b18]">
                            {{ $pertemuanPraktikum->tanggal_pelaksanaan?->format('d M Y') ?? '-' }}
                        </span>
                    </div>
                    <div>
                        <span class="text-[#706f6c] block">Ruang Lab</span>
                        <span class="font-semibold text-[#1b1b18]">{{ $pertemuanPraktikum->kelasPraktikum->kode_lab ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-[#706f6c] block">File Modul</span>
                        @if ($pertemuanPraktikum->file_modul)
                            <a href="{{ asset('storage/' . $pertemuanPraktikum->file_modul) }}" target="_blank"
                               class="font-semibold text-[#1b1b18] underline">
                                Unduh Modul
                            </a>
                        @else
                            <span class="text-[#706f6c]">-</span>
                        @endif
                    </div>
                </div>

                <div class="text-xs">
                    <span class="font-semibold text-[#1b1b18] block mb-1">Berita Acara Pelaksanaan:</span>
                    <div class="p-4 rounded-md bg-[#FDFDFC] border border-[#e3e3e0] text-[#1b1b18] whitespace-pre-line leading-relaxed">
                        {{ $pertemuanPraktikum->berita_acara ?: 'Asisten Praktikum belum menuliskan catatan berita acara.' }}
                    </div>
                </div>

                <form method="POST" action="{{ route('dosen.validasi-pertemuan.update', $pertemuanPraktikum) }}"
                      class="pt-3 border-t border-[#e3e3e0] flex flex-wrap items-center justify-between gap-3 text-xs">
                    @csrf
                    @method('PATCH')
                    <div class="flex items-center gap-2">
                        <label class="font-medium text-[#1b1b18]">Status Validasi Sesi:</label>
                        <select name="status_validasi" class="px-3 py-1.5 rounded-md border border-[#e3e3e0] bg-white">
                            <option value="Tervalidasi" {{ $pertemuanPraktikum->status_validasi === 'Tervalidasi' ? 'selected' : '' }}>Tervalidasi</option>
                            <option value="Menunggu Validasi" {{ $pertemuanPraktikum->status_validasi === 'Menunggu Validasi' ? 'selected' : '' }}>Menunggu Validasi</option>
                            <option value="Belum Terlaksana" {{ $pertemuanPraktikum->status_validasi === 'Belum Terlaksana' ? 'selected' : '' }}>Belum Terlaksana</option>
                        </select>
                    </div>
                    <button type="submit" class="px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                        Simpan Validasi Sesi
                    </button>
                </form>
            </div>

            <!-- Validasi Presensi Mengajar Asprak (1/3) -->
            <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit">
                <h3 class="text-sm font-semibold text-[#1b1b18] mb-1">Presensi Mengajar Asprak</h3>
                <p class="text-xs text-[#706f6c] mb-4">Validasi jam hadir Asprak sebagai dasar perhitungan honorarium.</p>

                <div class="space-y-4">
                    @forelse ($pertemuanPraktikum->presensiAsprak as $pa)
                        <div class="p-3.5 rounded-md bg-[#FDFDFC] border border-[#e3e3e0] text-xs space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="font-semibold text-[#1b1b18] block">{{ $pa->mahasiswa->nama ?? $pa->nim }}</span>
                                    <span class="text-[11px] text-[#706f6c]">
                                        Jam: {{ substr($pa->jam_masuk, 0, 5) }} &ndash; {{ substr($pa->jam_keluar, 0, 5) }}
                                    </span>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-medium
                                    {{ $pa->status_validasi === 'Valid' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($pa->status_validasi === 'Ditolak' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-amber-50 text-amber-800 border border-amber-200') }}">
                                    {{ $pa->status_validasi }}
                                </span>
                            </div>

                            <form method="POST" action="{{ route('dosen.validasi-pertemuan.presensi-asprak', $pa) }}" class="flex gap-1.5">
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="status_validasi" value="Valid"
                                        class="flex-1 py-1.5 px-2 rounded-sm bg-emerald-600 hover:bg-emerald-700 text-white font-medium cursor-pointer">
                                    Valid
                                </button>
                                <button type="submit" name="status_validasi" value="Ditolak"
                                        class="flex-1 py-1.5 px-2 rounded-sm border border-red-200 text-red-600 hover:bg-red-50 font-medium cursor-pointer">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="text-xs text-[#706f6c]">Belum ada Asprak yang mencatat presensi pada sesi ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Rekap Presensi Praktikan (Read-only untuk Dosen) -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
            <div class="px-6 py-4 border-b border-[#e3e3e0]">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Rekap Kehadiran Mahasiswa Praktikan</h3>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold w-12">No</th>
                        <th class="py-3 px-5 font-semibold">NIM</th>
                        <th class="py-3 px-5 font-semibold">Nama Praktikan</th>
                        <th class="py-3 px-5 font-semibold">Status</th>
                        <th class="py-3 px-5 font-semibold">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($pertemuanPraktikum->presensiPraktikan as $idx => $absen)
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3 px-5 text-[#706f6c]">{{ $idx + 1 }}</td>
                            <td class="py-3 px-5 font-semibold text-[#1b1b18]">{{ $absen->pesertaPraktikum->nim ?? '-' }}</td>
                            <td class="py-3 px-5 text-[#1b1b18]">{{ $absen->pesertaPraktikum->mahasiswa->nama ?? '-' }}</td>
                            <td class="py-3 px-5">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium
                                    {{ $absen->status_kehadiran === 'Hadir' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">
                                    {{ $absen->status_kehadiran }}
                                </span>
                            </td>
                            <td class="py-3 px-5 text-[#706f6c]">{{ $absen->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-7 text-center text-[#706f6c]">Belum ada data presensi praktikan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection