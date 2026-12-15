@extends('layouts.asprak')

@section('title', 'Detail Kelas Ampuan')
@section('subtitle', 'Informasi jadwal kelas, rekan asisten, dan daftar mahasiswa praktikan')

@section('content')
    <div class="space-y-6">
        <!-- Info Kelas -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 pb-5 border-b border-[#e3e3e0]">
                <div>
                    <span class="text-xs font-semibold text-[#706f6c]">
                        {{ $kelasPraktikum->kode_mk }} &bull; {{ $kelasPraktikum->tahunAkademik->tahun ?? '' }} ({{ $kelasPraktikum->tahunAkademik->semester ?? '' }})
                    </span>
                    <h2 class="text-lg font-semibold text-[#1b1b18] mt-0.5">
                        {{ $kelasPraktikum->mataKuliah->nama_mk ?? '-' }} &mdash; {{ $kelasPraktikum->nama_kelas }}
                    </h2>
                    <p class="text-xs text-[#706f6c] mt-1">
                        Dosen Koordinator: <strong class="text-[#1b1b18]">{{ $kelasPraktikum->dosenKoordinator->nama_dosen ?? '-' }}</strong>
                    </p>
                </div>

                <a href="{{ route('asprak.kelas.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline shrink-0">
                    &larr; Kembali ke Kelas Ampuan
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-5 text-xs">
                <div>
                    <span class="text-[#706f6c] block">Jadwal Pelaksanaan</span>
                    <span class="font-semibold text-[#1b1b18]">
                        {{ $kelasPraktikum->hari }}, {{ substr($kelasPraktikum->jam_mulai, 0, 5) }}&ndash;{{ substr($kelasPraktikum->jam_selesai, 0, 5) }}
                    </span>
                </div>
                <div>
                    <span class="text-[#706f6c] block">Ruang Laboratorium</span>
                    <span class="font-semibold text-[#1b1b18]">
                        {{ $kelasPraktikum->kode_lab }} ({{ $kelasPraktikum->ruangLaboratorium->nama_lab ?? '-' }})
                    </span>
                </div>
                <div>
                    <span class="text-[#706f6c] block">Tim Asprak Kelas Ini</span>
                    <span class="font-semibold text-[#1b1b18]">
                        {{ $kelasPraktikum->penugasanAsprak->where('status_tugas', 'Aktif')->pluck('mahasiswa.nama')->filter()->implode(', ') ?: '-' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Daftar Praktikan -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
            <div class="px-6 py-4 border-b border-[#e3e3e0] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-[#1b1b18]">Daftar Mahasiswa Praktikan</h3>
                    <p class="text-xs text-[#706f6c] mt-0.5">
                        Terdaftar: {{ $kelasPraktikum->pesertaPraktikum->count() }} dari {{ $kelasPraktikum->kuota_kelas }} kuota kelas
                    </p>
                </div>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold w-12">No</th>
                        <th class="py-3 px-5 font-semibold">NIM</th>
                        <th class="py-3 px-5 font-semibold">Nama Mahasiswa</th>
                        <th class="py-3 px-5 font-semibold">Program Studi</th>
                        <th class="py-3 px-5 font-semibold">Tanggal Daftar</th>
                        <th class="py-3 px-5 font-semibold">Status Keaktifan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($kelasPraktikum->pesertaPraktikum as $index => $peserta)
                        @php
                            $badgePeserta = match($peserta->status_keaktifan) {
                                'Lulus'             => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                'Tidak Lulus',
                                'Mengundurkan Diri' => 'bg-red-50 text-red-700 border border-red-200',
                                default             => 'bg-blue-50 text-blue-700 border border-blue-200',
                            };
                        @endphp
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3.5 px-5 text-[#706f6c]">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-5 font-semibold text-[#1b1b18]">{{ $peserta->nim }}</td>
                            <td class="py-3.5 px-5 text-[#1b1b18]">{{ $peserta->mahasiswa->nama ?? '-' }}</td>
                            <td class="py-3.5 px-5 text-[#706f6c]">
                                {{ $peserta->mahasiswa->programStudi->nama_prodi ?? $peserta->mahasiswa->kode_prodi ?? '-' }}
                            </td>
                            <td class="py-3.5 px-5 text-[#706f6c] whitespace-nowrap">
                                {{ $peserta->tanggal_daftar?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium {{ $badgePeserta }}">
                                    {{ $peserta->status_keaktifan }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-[#706f6c]">
                                Belum ada mahasiswa yang mendaftar pada kelas ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection