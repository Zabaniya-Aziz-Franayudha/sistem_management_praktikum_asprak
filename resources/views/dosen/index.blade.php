@extends('layouts.dosen')

@section('title', 'Dashboard Dosen Koordinator')
@section('subtitle', 'Ringkasan kelas praktikum yang dikoordinasi, validasi sesi, dan antrean rekrutmen')

@section('content')
    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-5">
            <span class="text-xs text-[#706f6c] block">Kelas Koordinasi</span>
            <span class="text-2xl font-bold text-[#1b1b18] mt-1 block">{{ $kelasKoordinator->count() }}</span>
            <span class="text-[11px] text-[#706f6c] mt-1 block">
                {{ $tahunAktif ? "{$tahunAktif->tahun} ({$tahunAktif->semester})" : 'Periode Aktif' }}
            </span>
        </div>

        <a href="{{ route('dosen.validasi-pertemuan.index', ['status' => 'Menunggu Validasi']) }}"
           class="bg-white rounded-lg border border-[#e3e3e0] hover:border-[#1b1b18] shadow-2xs p-5 block transition-colors">
            <span class="text-xs text-[#706f6c] block">Validasi Berita Acara</span>
            <span class="text-2xl font-bold text-[#1b1b18] mt-1 block">{{ $menungguValidasiPertemuan }}</span>
            <span class="text-[11px] text-[#706f6c] mt-1 block">Sesi menunggu verifikasi &rarr;</span>
        </a>

        <a href="{{ route('dosen.validasi-pertemuan.index') }}"
           class="bg-white rounded-lg border border-[#e3e3e0] hover:border-[#1b1b18] shadow-2xs p-5 block transition-colors">
            <span class="text-xs text-[#706f6c] block">Presensi Mengajar Asprak</span>
            <span class="text-2xl font-bold text-[#1b1b18] mt-1 block">{{ $menungguValidasiPresensiAsprak }}</span>
            <span class="text-[11px] text-[#706f6c] mt-1 block">Log jam mengajar menunggu &rarr;</span>
        </a>

        <a href="{{ route('dosen.seleksi-asprak.index') }}"
           class="bg-white rounded-lg border border-[#e3e3e0] hover:border-[#1b1b18] shadow-2xs p-5 block transition-colors">
            <span class="text-xs text-[#706f6c] block">Antrean Seleksi Asprak</span>
            <span class="text-2xl font-bold text-[#1b1b18] mt-1 block">{{ $menungguSeleksiAsprak }}</span>
            <span class="text-[11px] text-[#706f6c] mt-1 block">Pelamar menunggu proses &rarr;</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Daftar Kelas Koordinasi (2/3) -->
        <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto h-fit">
            <div class="px-6 py-4 border-b border-[#e3e3e0] flex items-center justify-between">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Daftar Kelas Praktikum Koordinasi Anda</h3>
                <a href="{{ route('dosen.penugasan-asprak.index') }}" class="text-xs font-medium text-[#1b1b18] underline">
                    Kelola Asprak &rarr;
                </a>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold">Mata Kuliah &amp; Kelas</th>
                        <th class="py-3 px-5 font-semibold">Jadwal &amp; Lab</th>
                        <th class="py-3 px-5 font-semibold text-right">Asprak / Praktikan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($kelasKoordinator as $k)
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3.5 px-5">
                                <span class="font-semibold text-[#1b1b18] block">{{ $k->kode_mk }} &mdash; {{ $k->nama_kelas }}</span>
                                <span class="text-[11px] text-[#706f6c]">{{ $k->mataKuliah->nama_mk ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="font-medium text-[#1b1b18] block">
                                    {{ $k->hari }}, {{ substr($k->jam_mulai, 0, 5) }}&ndash;{{ substr($k->jam_selesai, 0, 5) }}
                                </span>
                                <span class="text-[11px] text-[#706f6c]">{{ $k->kode_lab }} &bull; {{ $k->pertemuan_praktikum_count }} Sesi</span>
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <span class="font-semibold text-[#1b1b18] block">{{ $k->penugasan_asprak_count }} Asprak</span>
                                <span class="text-[11px] text-[#706f6c]">{{ $k->peserta_praktikum_count }}/{{ $k->kuota_kelas }} Praktikan</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-[#706f6c]">
                                Anda belum terdaftar sebagai Dosen Koordinator pada kelas praktikum semester ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pengumuman (1/3) -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit">
            <h3 class="text-sm font-semibold text-[#1b1b18] mb-4">Pengumuman Terbaru</h3>

            <div class="space-y-4">
                @forelse ($pengumumans as $info)
                    <div class="pb-4 border-b border-[#e3e3e0] last:border-b-0 last:pb-0">
                        <span class="text-[10px] font-medium text-[#706f6c] block">
                            {{ $info->tanggal_posting?->format('d M Y') }} &bull; {{ $info->target_peran }}
                        </span>
                        <h4 class="text-xs font-semibold text-[#1b1b18] mt-0.5">{{ $info->judul }}</h4>
                        <p class="text-[11px] text-[#706f6c] mt-1 line-clamp-3">{{ $info->isi_informasi }}</p>
                    </div>
                @empty
                    <p class="text-xs text-[#706f6c]">Belum ada pengumuman terbaru.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection