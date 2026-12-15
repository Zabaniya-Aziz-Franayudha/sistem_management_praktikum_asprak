@extends('layouts.asprak')

@section('title', 'Hasil Evaluasi Kinerja')
@section('subtitle', 'Rekap penilaian kinerja dan umpan balik dari Dosen Koordinator per kelas praktikum')

@section('content')
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-5 mb-6 flex items-center justify-between">
        <div>
            <span class="text-xs text-[#706f6c] block">Rata-Rata Skor Kinerja Keseluruhan</span>
            <span class="text-2xl font-bold text-[#1b1b18] mt-0.5 block">
                {{ $rataRataKeseluruhan ? number_format($rataRataKeseluruhan, 2) . ' / 100' : 'Belum Ada Penilaian' }}
            </span>
        </div>
        <span class="text-xs text-[#706f6c]">Total Evaluasi: <strong class="text-[#1b1b18]">{{ $evaluasis->total() }}</strong></span>
    </div>

    <div class="space-y-5">
        @forelse ($evaluasis as $eval)
            @php
                $rataKelas = $eval->detailEvaluasi->avg('skor');
            @endphp
            <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-hidden">
                <div class="px-6 py-4 border-b border-[#e3e3e0] bg-[#FDFDFC] flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="text-[11px] text-[#706f6c] block">
                            {{ $eval->tanggal_evaluasi?->format('d M Y') }} &bull; Evaluator: {{ $eval->dosenKoordinator->nama ?? $eval->nip }}
                        </span>
                        <h3 class="text-sm font-semibold text-[#1b1b18]">
                            {{ $eval->kelasPraktikum->kode_mk ?? '-' }} &mdash; {{ $eval->kelasPraktikum->nama_kelas ?? '-' }} ({{ $eval->kelasPraktikum->mataKuliah->nama_mk ?? '-' }})
                        </h3>
                    </div>

                    <div class="text-right">
                        <span class="text-[11px] text-[#706f6c] block">Rata-Rata Kelas</span>
                        <span class="text-sm font-bold text-[#1b1b18]">
                            {{ $rataKelas ? number_format($rataKelas, 2) : '-' }}
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-[#e3e3e0] text-[#706f6c] uppercase tracking-wider text-[11px]">
                                <th class="py-3 px-5 font-semibold">Kriteria Evaluasi</th>
                                <th class="py-3 px-5 font-semibold w-28">Skor</th>
                                <th class="py-3 px-5 font-semibold">Catatan Kriteria</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#e3e3e0]">
                            @foreach ($eval->detailEvaluasi as $detail)
                                <tr class="hover:bg-[#FDFDFC]">
                                    <td class="py-3 px-5 font-medium text-[#1b1b18]">
                                        {{ $detail->kriteriaEvaluasi->nama_kriteria ?? 'Kriteria #' . $detail->id_kriteria }}
                                    </td>
                                    <td class="py-3 px-5 font-semibold text-[#1b1b18]">
                                        {{ $detail->skor }}
                                    </td>
                                    <td class="py-3 px-5 text-[#706f6c]">
                                        {{ $detail->komentar ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($eval->komentar_umum)
                    <div class="px-6 py-3.5 border-t border-[#e3e3e0] bg-[#FDFDFC] text-xs">
                        <span class="font-semibold text-[#1b1b18] block mb-0.5">Komentar Umum Dosen Koordinator:</span>
                        <p class="text-[#706f6c]">{{ $eval->komentar_umum }}</p>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-8 text-center text-xs text-[#706f6c]">
                Belum ada hasil evaluasi kinerja yang masuk untuk Anda.
            </div>
        @endforelse
    </div>

    @if ($evaluasis->hasPages())
        <div class="mt-6">
            {{ $evaluasis->links() }}
        </div>
    @endif
@endsection