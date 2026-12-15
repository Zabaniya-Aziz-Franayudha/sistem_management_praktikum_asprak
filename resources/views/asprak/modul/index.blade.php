@extends('layouts.asprak')

@section('title', 'Modul Praktikum')
@section('subtitle', 'Kelola master modul praktikum per pertemuan sebelum digunakan pada berita acara')

@section('content')
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('asprak.modul.index') }}" class="flex items-center gap-2">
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
                <a href="{{ route('asprak.modul.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline ml-1">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('asprak.modul.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium shrink-0">
            <span>+ Unggah Modul Praktikum</span>
        </a>
    </div>

    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Kelas Praktikum</th>
                    <th class="py-3.5 px-5 font-semibold">Pertemuan</th>
                    <th class="py-3.5 px-5 font-semibold">Judul &amp; Deskripsi Modul</th>
                    <th class="py-3.5 px-5 font-semibold text-right">File &amp; Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($moduls as $modul)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-semibold text-[#1b1b18] block">
                                {{ $modul->kelasPraktikum->kode_mk ?? '-' }} &mdash; {{ $modul->kelasPraktikum->nama_kelas ?? '-' }}
                            </span>
                            <span class="text-[11px] text-[#706f6c]">{{ $modul->kelasPraktikum->mataKuliah->nama_mk ?? '-' }}</span>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#f4f4f1] text-[#1b1b18] border border-[#e3e3e0]">
                                Pertemuan {{ $modul->pertemuan_ke }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 max-w-md">
                            <span class="font-medium text-[#1b1b18] block">{{ $modul->judul_modul }}</span>
                            <span class="text-[11px] text-[#706f6c] line-clamp-1">{{ $modul->deskripsi ?? 'Tanpa deskripsi tambahan' }}</span>
                        </td>
                        <td class="py-3.5 px-5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ asset('storage/' . $modul->file_modul) }}" target="_blank"
                               class="inline-block px-3 py-1 rounded-sm border border-[#e3e3e0] hover:border-black text-[#1b1b18] font-medium">
                                Unduh / Lihat
                            </a>
                            <form action="{{ route('asprak.modul.destroy', $modul) }}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Hapus modul pertemuan ke-{{ $modul->pertemuan_ke }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded-sm border border-red-200 text-red-600 hover:bg-red-50 font-medium cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-[#706f6c]">
                            Belum ada modul praktikum yang diunggah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($moduls->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $moduls->links() }}
            </div>
        @endif
    </div>
@endsection