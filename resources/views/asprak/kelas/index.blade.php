@extends('layouts.asprak')

@section('title', 'Kelas Ampuan')
@section('subtitle', 'Daftar seluruh kelas praktikum yang Anda ampu beserta daftar praktikan')

@section('content')
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Mata Kuliah &amp; Kelas</th>
                    <th class="py-3.5 px-5 font-semibold">Periode</th>
                    <th class="py-3.5 px-5 font-semibold">Jadwal &amp; Ruang</th>
                    <th class="py-3.5 px-5 font-semibold">Peran &amp; Status</th>
                    <th class="py-3.5 px-5 font-semibold">Praktikan</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($penugasans as $tugas)
                    @php $k = $tugas->kelasPraktikum; @endphp
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5">
                            <span class="font-semibold text-[#1b1b18] block">{{ $k->kode_mk }} &mdash; {{ $k->nama_kelas }}</span>
                            <span class="text-[11px] text-[#706f6c]">{{ $k->mataKuliah->nama_mk ?? '-' }}</span>
                        </td>
                        <td class="py-3.5 px-5 text-[#1b1b18] whitespace-nowrap">
                            {{ $k->tahunAkademik->tahun ?? '-' }} ({{ $k->tahunAkademik->semester ?? '-' }})
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-medium text-[#1b1b18] block">
                                {{ $k->hari }}, {{ substr($k->jam_mulai, 0, 5) }}&ndash;{{ substr($k->jam_selesai, 0, 5) }}
                            </span>
                            <span class="text-[11px] text-[#706f6c]">{{ $k->kode_lab }} ({{ $k->ruangLaboratorium->nama_lab ?? '-' }})</span>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-medium text-[#1b1b18] block">{{ $tugas->peran_asisten }}</span>
                            <span class="text-[11px] {{ $tugas->status_tugas === 'Aktif' ? 'text-emerald-700' : 'text-[#706f6c]' }}">
                                {{ $tugas->status_tugas }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-semibold text-[#1b1b18]">{{ $k->peserta_praktikum_count }}</span>
                            <span class="text-[#706f6c]">/ {{ $k->kuota_kelas }}</span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <a href="{{ route('asprak.kelas.show', $k) }}"
                               class="inline-block px-3.5 py-1.5 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium">
                                Detail &amp; Praktikan
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-[#706f6c]">
                            Belum ada kelas praktikum yang ditugaskan kepada Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection