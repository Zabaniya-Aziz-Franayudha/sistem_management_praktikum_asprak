@extends('layouts.asprak')

@section('title', 'Berita Acara & Presensi')
@section('subtitle', 'Kelola sesi pertemuan praktikum, berita acara pelaksanaan, dan presensi praktikan')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('asprak.pertemuan.index') }}" class="flex items-center gap-2">
            <select name="kelas" onchange="this.form.submit()"
                    class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                <option value="">Semua Kelas Ampuan</option>
                @foreach ($kelasAmpuan as $k)
                    <option value="{{ $k->id_kelas }}" {{ (string) request('kelas') === (string) $k->id_kelas ? 'selected' : '' }}>
                        {{ $k->kode_mk }} - {{ $k->nama_kelas }}
                    </option>
                @endforeach
            </select>
            @if (request('kelas'))
                <a href="{{ route('asprak.pertemuan.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline ml-1">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('asprak.pertemuan.create', request()->only('kelas')) }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium shrink-0">
            <span>+ Tambah Sesi Pertemuan</span>
        </a>
    </div>

    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Kelas &amp; Pertemuan</th>
                    <th class="py-3.5 px-5 font-semibold">Judul Modul</th>
                    <th class="py-3.5 px-5 font-semibold">Tanggal Pelaksanaan</th>
                    <th class="py-3.5 px-5 font-semibold">Presensi Praktikan</th>
                    <th class="py-3.5 px-5 font-semibold">Status Validasi</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($pertemuans as $sesi)
                    @php
                        $badgeValidasi = match($sesi->status_validasi) {
                            'Tervalidasi'       => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                            'Menunggu Validasi' => 'bg-blue-50 text-blue-700 border border-blue-200',
                            'Revisi'            => 'bg-red-50 text-red-700 border border-red-200',
                            default             => 'bg-amber-50 text-amber-800 border border-amber-200',
                        };
                    @endphp
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-semibold text-[#1b1b18] block">
                                {{ $sesi->kelasPraktikum->kode_mk ?? '-' }} &mdash; {{ $sesi->kelasPraktikum->nama_kelas ?? '-' }}
                            </span>
                            <span class="text-[11px] text-[#706f6c]">Pertemuan ke-{{ $sesi->pertemuan_ke }}</span>
                        </td>
                        <td class="py-3.5 px-5 max-w-xs">
                            <span class="font-medium text-[#1b1b18] block">{{ $sesi->judul_modul }}</span>
                            <span class="text-[11px] text-[#706f6c] line-clamp-1">{{ $sesi->berita_acara ?? 'Belum ada berita acara' }}</span>
                        </td>
                        <td class="py-3.5 px-5 text-[#1b1b18] whitespace-nowrap">
                            {{ $sesi->tanggal_pelaksanaan?->format('d M Y') ?? 'Belum dijadwalkan' }}
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-semibold text-[#1b1b18]">{{ $sesi->hadir_count }}</span>
                            <span class="text-[#706f6c]">/ {{ $sesi->presensi_praktikan_count }} Hadir</span>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $badgeValidasi }}">
                                {{ $sesi->status_validasi }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('asprak.pertemuan.show', $sesi) }}"
                               class="inline-block px-3 py-1 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium">
                                Berita Acara &amp; Presensi
                            </a>
                            @if ($sesi->status_validasi !== 'Tervalidasi')
                                <form action="{{ route('asprak.pertemuan.destroy', $sesi) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Hapus sesi pertemuan ke-{{ $sesi->pertemuan_ke }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded-sm border border-red-200 text-red-600 hover:bg-red-50 font-medium cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-[#706f6c]">
                            Belum ada sesi pertemuan praktikum.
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