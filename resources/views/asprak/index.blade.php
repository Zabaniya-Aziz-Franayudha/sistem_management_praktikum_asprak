@extends('layouts.asprak')

@section('title', 'Dashboard Asisten Praktikum')
@section('subtitle', 'Ringkasan jadwal mengajar, kelas ampuan, dan pengumuman terbaru')

@section('content')
    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-5">
            <span class="text-xs text-[#706f6c] block">Kelas Ampuan Aktif</span>
            <span class="text-2xl font-bold text-[#1b1b18] mt-1 block">{{ $totalKelas }}</span>
            <span class="text-[11px] text-[#706f6c] mt-1 block">
                {{ $tahunAktif ? "{$tahunAktif->tahun} ({$tahunAktif->semester})" : 'Periode Aktif' }}
            </span>
        </div>

        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-5">
            <span class="text-xs text-[#706f6c] block">Total Praktikan Dibimbing</span>
            <span class="text-2xl font-bold text-[#1b1b18] mt-1 block">{{ $totalPraktikan }}</span>
            <span class="text-[11px] text-[#706f6c] mt-1 block">Mahasiswa aktif di seluruh shift</span>
        </div>

        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-5">
            <span class="text-xs text-[#706f6c] block">Sesi Pertemuan Terlaksana</span>
            <span class="text-2xl font-bold text-[#1b1b18] mt-1 block">{{ $totalPertemuan }}</span>
            <span class="text-[11px] text-[#706f6c] mt-1 block">Akumulasi berita acara sesi</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Jadwal Kelas Ampuan (2/3) -->
        <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto h-fit">
            <div class="px-6 py-4 border-b border-[#e3e3e0] flex items-center justify-between">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Jadwal Mengajar Praktikum</h3>
                <a href="{{ route('asprak.kelas.index') }}" class="text-xs font-medium text-[#1b1b18] underline">
                    Semua Kelas &rarr;
                </a>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold">Mata Kuliah &amp; Kelas</th>
                        <th class="py-3 px-5 font-semibold">Jadwal &amp; Lab</th>
                        <th class="py-3 px-5 font-semibold">Peran</th>
                        <th class="py-3 px-5 font-semibold text-right">Praktikan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($penugasans as $tugas)
                        @php $k = $tugas->kelasPraktikum; @endphp
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3.5 px-5">
                                <a href="{{ route('asprak.kelas.show', $k) }}" class="font-semibold text-[#1b1b18] hover:underline block">
                                    {{ $k->kode_mk }} &mdash; {{ $k->nama_kelas }}
                                </a>
                                <span class="text-[11px] text-[#706f6c]">{{ $k->mataKuliah->nama_mk ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="font-medium text-[#1b1b18] block">
                                    {{ $k->hari }}, {{ substr($k->jam_mulai, 0, 5) }}&ndash;{{ substr($k->jam_selesai, 0, 5) }}
                                </span>
                                <span class="text-[11px] text-[#706f6c]">{{ $k->kode_lab }}</span>
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded text-[11px] {{ $tugas->peran_asisten === 'Koordinator Asprak' ? 'bg-[#1b1b18] text-white font-medium' : 'bg-[#f4f4f1] text-[#1b1b18] border border-[#e3e3e0]' }}">
                                    {{ $tugas->peran_asisten }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right font-semibold text-[#1b1b18] whitespace-nowrap">
                                {{ $k->peserta_praktikum_count }}/{{ $k->kuota_kelas }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-[#706f6c]">
                                Anda belum memiliki penugasan kelas praktikum aktif pada semester ini.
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