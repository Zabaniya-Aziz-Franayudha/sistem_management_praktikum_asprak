@extends('layouts.mahasiswa')

@section('title', 'Nilai Praktikum')
@section('subtitle', 'Rekap nilai akhir praktikum dan rincian nilai per tugas pada setiap kelas')

@section('content')
    <div class="space-y-6">
        @forelse ($pesertaList as $peserta)
            @php
                $kelas = $peserta->kelasPraktikum;
                $na = $peserta->nilaiAkhir;
            @endphp

            <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-hidden">
                <div class="px-6 py-4 border-b border-[#e3e3e0] bg-[#FDFDFC] flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="text-[11px] text-[#706f6c] block">
                            {{ $kelas?->tahunAkademik ? "{$kelas->tahunAkademik->tahun} ({$kelas->tahunAkademik->semester})" : 'Periode Akademik' }}
                        </span>
                        <h3 class="text-sm font-semibold text-[#1b1b18]">
                            {{ $kelas?->kode_mk }} &mdash; {{ $kelas?->nama_kelas }} ({{ $kelas?->mataKuliah?->nama_mk }})
                        </h3>
                    </div>

                    <div class="flex items-center gap-4 text-xs">
                        <div class="text-right">
                            <span class="text-[11px] text-[#706f6c] block">Nilai Akhir</span>
                            <span class="font-bold text-sm text-[#1b1b18]">
                                {{ $na ? number_format($na->total_angka, 2) . " ({$na->nilai_huruf})" : 'Belum Final' }}
                            </span>
                        </div>
                        @if ($na)
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-medium {{ $na->status_kelulusan === 'Lulus' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                {{ $na->status_kelulusan }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-[#e3e3e0] text-[#706f6c] uppercase tracking-wider text-[11px]">
                                <th class="py-3 px-5 font-semibold">Judul Tugas</th>
                                <th class="py-3 px-5 font-semibold">Waktu Kumpul</th>
                                <th class="py-3 px-5 font-semibold">Nilai</th>
                                <th class="py-3 px-5 font-semibold">Catatan Koreksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#e3e3e0]">
                            @forelse ($peserta->pengumpulanTugas as $kumpul)
                                <tr class="hover:bg-[#FDFDFC]">
                                    <td class="py-3 px-5 font-medium text-[#1b1b18]">
                                        {{ $kumpul->tugasPraktikum->judul_tugas ?? '-' }}
                                    </td>
                                    <td class="py-3 px-5 text-[#706f6c] whitespace-nowrap">
                                        {{ $kumpul->waktu_kumpul?->format('d M Y, H:i') }}
                                    </td>
                                    <td class="py-3 px-5 font-semibold text-[#1b1b18] whitespace-nowrap">
                                        @if (! is_null($kumpul->nilai_mentah))
                                            {{ number_format($kumpul->nilai_mentah, 2) }} / {{ number_format($kumpul->tugasPraktikum->nilai_maksimal ?? 100, 0) }}
                                        @else
                                            <span class="text-[#706f6c] font-normal">Menunggu Koreksi</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-5 text-[#706f6c]">
                                        {{ $kumpul->catatan_koreksi ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-[#706f6c]">
                                        Belum ada tugas yang dikumpulkan pada kelas ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-8 text-center text-xs text-[#706f6c]">
                Anda belum terdaftar sebagai peserta praktikum.
            </div>
        @endforelse
    </div>
@endsection