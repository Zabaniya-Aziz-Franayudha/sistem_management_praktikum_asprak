@extends('layouts.dosen')

@section('title', 'Pengajuan Inhal & Banding Nilai')
@section('subtitle', 'Verifikasi permohonan praktikum susulan (inhal) dan pengajuan banding nilai akhir mahasiswa')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="space-y-8">
        <!-- Daftar Pengajuan Inhal -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
            <div class="px-6 py-4 border-b border-[#e3e3e0]">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Pengajuan Praktikum Susulan (Inhal)</h3>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold">Mahasiswa</th>
                        <th class="py-3 px-5 font-semibold">Kelas &amp; Pertemuan</th>
                        <th class="py-3 px-5 font-semibold">Alasan &amp; Bukti</th>
                        <th class="py-3 px-5 font-semibold text-right">Status / Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($pengajuanInhals as $inhal)
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="font-semibold text-[#1b1b18] block">{{ $inhal->mahasiswa->nama ?? $inhal->nim }}</span>
                                <span class="text-[11px] text-[#706f6c]">{{ $inhal->nim }} &bull; {{ $inhal->tanggal_pengajuan?->format('d M Y') }}</span>
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="font-medium text-[#1b1b18] block">
                                    {{ $inhal->pertemuanPraktikum->kelasPraktikum->kode_mk ?? '-' }} &mdash; {{ $inhal->pertemuanPraktikum->kelasPraktikum->nama_kelas ?? '-' }}
                                </span>
                                <span class="text-[11px] text-[#706f6c]">Pertemuan Ke-{{ $inhal->pertemuanPraktikum->pertemuan_ke ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-5 max-w-xs">
                                <p class="text-[#1b1b18]">{{ $inhal->alasan }}</p>
                                @if ($inhal->file_bukti_izin)
                                    <a href="{{ asset('storage/' . $inhal->file_bukti_izin) }}" target="_blank" class="text-[#1b1b18] underline text-[11px]">
                                        Lihat Bukti Izin
                                    </a>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                @if ($inhal->status_persetujuan === 'Menunggu')
                                    <form method="POST" action="{{ route('dosen.inhal-banding.inhal', $inhal) }}" class="inline-flex gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" name="status_persetujuan" value="Disetujui"
                                                class="px-2.5 py-1 rounded-sm bg-emerald-600 hover:bg-emerald-700 text-white font-medium cursor-pointer">
                                            Setujui
                                        </button>
                                        <button type="submit" name="status_persetujuan" value="Ditolak"
                                                class="px-2.5 py-1 rounded-sm border border-red-200 text-red-600 hover:bg-red-50 font-medium cursor-pointer">
                                            Tolak
                                        </button>
                                    </form>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $inhal->status_persetujuan === 'Disetujui' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                        {{ $inhal->status_persetujuan }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-7 text-center text-[#706f6c]">Belum ada pengajuan inhal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Daftar Banding Nilai -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
            <div class="px-6 py-4 border-b border-[#e3e3e0]">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Pengajuan Banding Nilai Akhir</h3>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold">Mahasiswa &amp; Kelas</th>
                        <th class="py-3 px-5 font-semibold">Nilai Awal</th>
                        <th class="py-3 px-5 font-semibold">Alasan Banding</th>
                        <th class="py-3 px-5 font-semibold text-right">Keputusan / Nilai Revisi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($bandingNilais as $banding)
                        @php $peserta = $banding->nilaiAkhir?->pesertaPraktikum; @endphp
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="font-semibold text-[#1b1b18] block">{{ $peserta?->mahasiswa?->nama ?? '-' }}</span>
                                <span class="text-[11px] text-[#706f6c]">
                                    {{ $peserta?->kelasPraktikum?->kode_mk ?? '-' }} &mdash; {{ $peserta?->kelasPraktikum?->nama_kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 font-semibold text-[#1b1b18] whitespace-nowrap">
                                {{ number_format($banding->nilai_awal, 2) }}
                            </td>
                            <td class="py-3.5 px-5 max-w-xs text-[#706f6c]">
                                {{ $banding->alasan_banding }}
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                @if (in_array($banding->status_banding, ['Diajukan', 'Diproses']))
                                    <form method="POST" action="{{ route('dosen.inhal-banding.banding', $banding) }}" class="inline-flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" step="0.01" min="0" max="100" name="nilai_revisi"
                                               placeholder="Nilai baru"
                                               class="w-24 px-2 py-1 rounded-sm border border-[#e3e3e0] text-right">
                                        <button type="submit" name="status_banding" value="Disetujui"
                                                class="px-2.5 py-1 rounded-sm bg-emerald-600 hover:bg-emerald-700 text-white font-medium cursor-pointer">
                                            Setujui
                                        </button>
                                        <button type="submit" name="status_banding" value="Ditolak"
                                                class="px-2.5 py-1 rounded-sm border border-red-200 text-red-600 hover:bg-red-50 font-medium cursor-pointer">
                                            Tolak
                                        </button>
                                    </form>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $banding->status_banding === 'Disetujui' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                        {{ $banding->status_banding }}
                                        {{ $banding->nilai_revisi ? '(' . number_format($banding->nilai_revisi, 2) . ')' : '' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-7 text-center text-[#706f6c]">Belum ada pengajuan banding nilai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection