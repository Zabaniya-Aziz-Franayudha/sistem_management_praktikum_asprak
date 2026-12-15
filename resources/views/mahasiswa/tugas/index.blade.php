@extends('layouts.mahasiswa')

@section('title', 'Tugas Praktikum')
@section('subtitle', 'Daftar tugas praktikum aktif pada kelas yang Anda ikuti')

@section('content')
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('mahasiswa.tugas.index') }}" class="flex items-center gap-2">
            <select name="kelas" onchange="this.form.submit()"
                    class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                <option value="">Semua Kelas Praktikum</option>
                @foreach ($pesertaAktif as $p)
                    <option value="{{ $p->id_kelas }}" {{ (string) request('kelas') === (string) $p->id_kelas ? 'selected' : '' }}>
                        {{ $p->kelasPraktikum->kode_mk ?? '-' }} - {{ $p->kelasPraktikum->nama_kelas ?? '-' }}
                    </option>
                @endforeach
            </select>
            @if (request('kelas'))
                <a href="{{ route('mahasiswa.tugas.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline ml-1">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('mahasiswa.nilai.index') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium text-[#1b1b18] shrink-0">
            Lihat Rekap Nilai &rarr;
        </a>
    </div>

    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Kelas</th>
                    <th class="py-3.5 px-5 font-semibold">Judul Tugas</th>
                    <th class="py-3.5 px-5 font-semibold">Tenggat Waktu</th>
                    <th class="py-3.5 px-5 font-semibold">Status &amp; Nilai</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($tugass as $tugas)
                    @php
                        $kumpul = $tugas->pengumpulanTugas->first();
                        $lewat = now()->greaterThan($tugas->tenggat_waktu);
                    @endphp
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-semibold text-[#1b1b18] block">
                                {{ $tugas->kelasPraktikum->kode_mk ?? '-' }} &mdash; {{ $tugas->kelasPraktikum->nama_kelas ?? '-' }}
                            </span>
                            <span class="text-[11px] text-[#706f6c]">Maks: {{ number_format($tugas->nilai_maksimal, 0) }}</span>
                        </td>
                        <td class="py-3.5 px-5 max-w-xs">
                            <span class="font-medium text-[#1b1b18] block">{{ $tugas->judul_tugas }}</span>
                            <span class="text-[11px] text-[#706f6c] line-clamp-1">{{ $tugas->deskripsi ?? 'Tanpa deskripsi' }}</span>
                        </td>
                        <td class="py-3.5 px-5 text-[#1b1b18] whitespace-nowrap">
                            {{ $tugas->tenggat_waktu?->format('d M Y, H:i') }}
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            @if ($kumpul && ! is_null($kumpul->nilai_mentah))
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#1b1b18] text-white">
                                    Dinilai: {{ number_format($kumpul->nilai_mentah, 2) }}
                                </span>
                            @elseif ($kumpul)
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Sudah Dikumpulkan
                                </span>
                            @elseif ($lewat)
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-red-50 text-red-700 border border-red-200">
                                    Tenggat Berakhir
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-800 border border-amber-200">
                                    Belum Mengumpulkan
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <a href="{{ route('mahasiswa.tugas.show', $tugas) }}"
                               class="inline-block px-3 py-1 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium">
                                Detail &amp; Kumpul
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-[#706f6c]">
                            Belum ada tugas praktikum pada kelas yang Anda ikuti.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($tugass->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $tugass->links() }}
            </div>
        @endif
    </div>
@endsection