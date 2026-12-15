@extends('layouts.mahasiswa')

@section('title', 'Rekrutmen Asisten Praktikum')
@section('subtitle', 'Daftar lowongan asisten praktikum aktif dan pantau status seleksi lamaran Anda')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Status Lamaran Saya (Jika Sudah Pernah Melamar) -->
    @if ($riwayatLamaran->isNotEmpty())
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto mb-8">
            <div class="px-6 py-4 border-b border-[#e3e3e0]">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Status Lamaran Saya</h3>
            </div>
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold">Mata Kuliah</th>
                        <th class="py-3 px-5 font-semibold">Tanggal Lamar</th>
                        <th class="py-3 px-5 font-semibold">Nilai Seleksi</th>
                        <th class="py-3 px-5 font-semibold">Status</th>
                        <th class="py-3 px-5 font-semibold text-right">Berkas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @foreach ($riwayatLamaran as $lamaran)
                        <tr>
                            <td class="py-3.5 px-5">
                                <span class="font-semibold text-[#1b1b18] block">
                                    {{ $lamaran->lowonganAsprak->kode_mk ?? '-' }} &mdash; {{ $lamaran->lowonganAsprak->mataKuliah->nama_mk ?? '-' }}
                                </span>
                                <span class="text-[11px] text-[#706f6c]">
                                    {{ $lamaran->lowonganAsprak->tahunAkademik->tahun ?? '' }} ({{ $lamaran->lowonganAsprak->tahunAkademik->semester ?? '' }})
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-[#706f6c]">{{ $lamaran->tanggal_lamar?->format('d M Y') }}</td>
                            <td class="py-3.5 px-5 text-[#1b1b18]">
                                @if ($lamaran->nilai_akhir !== null)
                                    <span class="font-semibold">{{ number_format($lamaran->nilai_akhir, 2) }}</span>
                                    <span class="text-[11px] text-[#706f6c] block">
                                        Tulis: {{ $lamaran->nilai_tes_tulis ?? '-' }} | Wawancara: {{ $lamaran->nilai_wawancara ?? '-' }}
                                    </span>
                                @else
                                    <span class="text-[#706f6c]">Belum dinilai</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5">
                                @php
                                    $statusBadge = match($lamaran->status_seleksi) {
                                        'Diterima'           => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                        'Ditolak'            => 'bg-red-50 text-red-700 border border-red-200',
                                        'Lulus Administrasi' => 'bg-blue-50 text-blue-700 border border-blue-200',
                                        default              => 'bg-amber-50 text-amber-800 border border-amber-200',
                                    };
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $statusBadge }}">
                                    {{ $lamaran->status_seleksi }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ asset('storage/' . $lamaran->file_cv) }}" target="_blank"
                                   class="text-[#1b1b18] underline hover:text-black">CV</a>
                                <span class="text-[#e3e3e0]">|</span>
                                <a href="{{ asset('storage/' . $lamaran->file_transkrip) }}" target="_blank"
                                   class="text-[#1b1b18] underline hover:text-black">Transkrip</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Daftar Lowongan Dibuka -->
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h3 class="text-sm font-semibold text-[#1b1b18]">Lowongan Asisten Praktikum Dibuka</h3>
            <p class="text-xs text-[#706f6c]">Pastikan Anda sudah melengkapi <a href="{{ route('mahasiswa.riwayat-nilai.index') }}" class="underline text-[#1b1b18]">Riwayat Nilai Prasyarat</a> sebelum mendaftar.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse ($lowongans as $item)
            <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#706f6c]">
                                {{ $item->kode_mk }} &bull; {{ $item->tahunAkademik->tahun ?? '' }} ({{ $item->tahunAkademik->semester ?? '' }})
                            </span>
                            <h4 class="text-base font-semibold text-[#1b1b18] mt-1">
                                {{ $item->mataKuliah->nama_mk ?? '-' }}
                            </h4>
                        </div>

                        @if ($item->lamaran_saya)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-blue-50 text-blue-700 border border-blue-200 shrink-0">
                                Sudah Melamar
                            </span>
                        @elseif ($item->memenuhi_syarat)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                                Memenuhi Syarat
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-800 border border-amber-200 shrink-0">
                                Syarat Belum Terpenuhi
                            </span>
                        @endif
                    </div>

                    <div class="mt-4 pt-4 border-t border-[#e3e3e0] grid grid-cols-2 gap-3 text-xs">
                        <div>
                            <span class="text-[#706f6c] block">Kuota Kebutuhan</span>
                            <span class="font-medium text-[#1b1b18]">{{ $item->kuota }} Asisten ({{ $item->total_pelamar }} pelamar)</span>
                        </div>
                        <div>
                            <span class="text-[#706f6c] block">Batas Pendaftaran</span>
                            <span class="font-medium text-[#1b1b18]">{{ $item->tanggal_tutup?->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-t border-[#e3e3e0] flex items-center justify-between">
                    <span class="text-[11px] text-[#706f6c]">
                        {{ $item->mataKuliah->prasyarat->count() }} mata kuliah prasyarat
                    </span>

                    <a href="{{ route('mahasiswa.lowongan.show', $item) }}"
                       class="px-4 py-2 rounded-sm {{ $item->lamaran_saya ? 'border border-[#e3e3e0] text-[#1b1b18] hover:border-black' : 'bg-[#1b1b18] hover:bg-black text-white' }} text-xs font-medium">
                        {{ $item->lamaran_saya ? 'Lihat Detail Lamaran' : 'Detail & Lamar' }}
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-lg border border-[#e3e3e0] p-10 text-center text-xs text-[#706f6c]">
                Saat ini belum ada lowongan asisten praktikum yang dibuka.
            </div>
        @endforelse
    </div>
@endsection