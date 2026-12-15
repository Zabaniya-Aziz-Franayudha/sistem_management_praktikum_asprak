@extends('layouts.asprak')

@section('title', 'Sertifikat Asisten Praktikum')
@section('subtitle', 'Daftar sertifikat resmi penugasan Asisten Praktikum yang telah diterbitkan')

@section('content')
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Nomor Sertifikat</th>
                    <th class="py-3.5 px-5 font-semibold">Tahun Akademik</th>
                    <th class="py-3.5 px-5 font-semibold">Tanggal Terbit</th>
                    <th class="py-3.5 px-5 font-semibold">Predikat Kinerja</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Dokumen</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($sertifikats as $sertifikat)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 font-semibold text-[#1b1b18] whitespace-nowrap">
                            {{ $sertifikat->nomor_sertifikat }}
                        </td>
                        <td class="py-3.5 px-5 text-[#1b1b18] whitespace-nowrap">
                            {{ $sertifikat->tahunAkademik ? "{$sertifikat->tahunAkademik->tahun} ({$sertifikat->tahunAkademik->semester})" : '-' }}
                        </td>
                        <td class="py-3.5 px-5 text-[#706f6c] whitespace-nowrap">
                            {{ $sertifikat->tanggal_terbit?->format('d M Y') ?? '-' }}
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#1b1b18] text-white">
                                {{ $sertifikat->predikat_kinerja ?? 'Baik' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            @if ($sertifikat->file_sertifikat)
                                <a href="{{ asset('storage/' . $sertifikat->file_sertifikat) }}" target="_blank"
                                   class="inline-block px-3 py-1 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium">
                                    Unduh Sertifikat
                                </a>
                            @else
                                <span class="text-[#706f6c]">File belum diunggah</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-[#706f6c]">
                            Belum ada sertifikat Asisten Praktikum yang diterbitkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($sertifikats->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $sertifikats->links() }}
            </div>
        @endif
    </div>
@endsection