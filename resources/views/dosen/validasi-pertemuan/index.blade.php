@extends('layouts.dosen')

@section('title', 'Validasi Pertemuan & Presensi Asprak')
@section('subtitle', 'Periksa berita acara sesi praktikum dan validasi kehadiran mengajar Asisten Praktikum')

@section('content')
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('dosen.validasi-pertemuan.index') }}" class="flex flex-wrap items-center gap-2">
            <select name="kelas" onchange="this.form.submit()"
                    class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                <option value="">Semua Kelas Koordinasi</option>
                @foreach ($kelasKoordinator as $k)
                    <option value="{{ $k->id_kelas }}" {{ (string) request('kelas') === (string) $k->id_kelas ? 'selected' : '' }}>
                        {{ $k->kode_mk }} - {{ $k->nama_kelas }}
                    </option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()"
                    class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                <option value="">Semua Status</option>
                @foreach (['Menunggu Validasi', 'Tervalidasi', 'Belum Terlaksana'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>

            @if (request('kelas') || request('status'))
                <a href="{{ route('dosen.validasi-pertemuan.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline ml-1">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Kelas &amp; Sesi</th>
                    <th class="py-3.5 px-5 font-semibold">Modul &amp; Tanggal</th>
                    <th class="py-3.5 px-5 font-semibold">Kehadiran</th>
                    <th class="py-3.5 px-5 font-semibold">Status Berita Acara</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($pertemuans as $sesi)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-semibold text-[#1b1b18] block">
                                {{ $sesi->kelasPraktikum->kode_mk }} &mdash; {{ $sesi->kelasPraktikum->nama_kelas }}
                            </span>
                            <span class="text-[11px] text-[#706f6c]">Pertemuan Ke-{{ $sesi->pertemuan_ke }}</span>
                        </td>
                        <td class="py-3.5 px-5 max-w-xs">
                            <span class="font-medium text-[#1b1b18] block truncate">{{ $sesi->judul_modul }}</span>
                            <span class="text-[11px] text-[#706f6c]">
                                {{ $sesi->tanggal_pelaksanaan ? $sesi->tanggal_pelaksanaan->format('d M Y') : 'Belum dijadwalkan' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="text-[#1b1b18] block">
                                Praktikan: <strong>{{ $sesi->hadir_count }}/{{ $sesi->presensi_praktikan_count }}</strong> Hadir
                            </span>
                            <span class="text-[11px] text-[#706f6c]">
                                Asprak: {{ $sesi->presensiAsprak->count() }} log kehadiran
                            </span>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium
                                {{ $sesi->status_validasi === 'Tervalidasi' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($sesi->status_validasi === 'Menunggu Validasi' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-[#f4f4f1] text-[#706f6c] border border-[#e3e3e0]') }}">
                                {{ $sesi->status_validasi }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <a href="{{ route('dosen.validasi-pertemuan.show', $sesi) }}"
                               class="inline-block px-3 py-1 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium">
                                Periksa &amp; Validasi
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-[#706f6c]">
                            Belum ada laporan pertemuan praktikum untuk kelas Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($pertemuans->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $pertemuans->links() }}
            </div>
        @endif
    </div>
@endsection