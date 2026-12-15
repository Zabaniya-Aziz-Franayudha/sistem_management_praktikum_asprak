@extends('layouts.mahasiswa')

@section('title', 'Status Lamaran Asprak Saya')
@section('subtitle', 'Pantau perkembangan seleksi pendaftaran Asisten Praktikum yang telah Anda ajukan')

@section('content')
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Mata Kuliah Lowongan</th>
                    <th class="py-3.5 px-5 font-semibold">Tahun Akademik</th>
                    <th class="py-3.5 px-5 font-semibold">Tanggal Lamar</th>
                    <th class="py-3.5 px-5 font-semibold">Catatan Penguji</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Status Seleksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($lamarans as $lamaran)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5">
                            <span class="font-semibold text-[#1b1b18] block">
                                {{ $lamaran->lowonganAsprak->kode_mk ?? '-' }} &mdash; {{ $lamaran->lowonganAsprak->mataKuliah->nama_mk ?? '-' }}
                            </span>
                            <span class="text-[11px] text-[#706f6c]">Kuota: {{ $lamaran->lowonganAsprak->kuota ?? '-' }} Asprak</span>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap text-[#1b1b18]">
                            {{ $lamaran->lowonganAsprak->tahunAkademik ? "{$lamaran->lowonganAsprak->tahunAkademik->tahun} ({$lamaran->lowonganAsprak->tahunAkademik->semester})" : '-' }}
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap text-[#706f6c]">
                            {{ $lamaran->tanggal_lamar?->format('d M Y') ?? '-' }}
                        </td>
                        <td class="py-3.5 px-5 max-w-xs text-[#706f6c]">
                            {{ $lamaran->catatan_penguji ?? '-' }}
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium
                                {{ $lamaran->status_seleksi === 'Diterima' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($lamaran->status_seleksi === 'Ditolak' ? 'bg-red-50 text-red-700 border border-red-200' : ($lamaran->status_seleksi === 'Lulus Administrasi' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-amber-50 text-amber-800 border border-amber-200')) }}">
                                {{ $lamaran->status_seleksi }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-[#706f6c]">
                            Anda belum pernah melamar lowongan Asisten Praktikum.
                            <a href="{{ route('mahasiswa.lowongan.index') }}" class="text-[#1b1b18] font-medium underline ml-1">
                                Lihat Lowongan &rarr;
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($lamarans->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $lamarans->links() }}
            </div>
        @endif
    </div>
@endsection