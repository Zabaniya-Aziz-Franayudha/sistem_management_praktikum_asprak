@extends('layouts.dosen')

@section('title', 'Seleksi Calon Asprak')
@section('subtitle', 'Verifikasi berkas lamaran dan tetapkan kelulusan asisten praktikum')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Filter Pelamar -->
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6">
        <form method="GET" action="{{ route('dosen.seleksi-asprak.index') }}" class="flex flex-wrap items-center gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari NIM atau nama pelamar..."
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18] w-56"
            >
            <select
                name="lowongan"
                onchange="this.form.submit()"
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]"
            >
                <option value="">Semua Lowongan MK</option>
                @foreach ($lowongans as $low)
                    <option value="{{ $low->id_lowongan }}" {{ (string) request('lowongan') === (string) $low->id_lowongan ? 'selected' : '' }}>
                        {{ $low->kode_mk }} - {{ $low->mataKuliah->nama_mk ?? '' }} ({{ $low->tahunAkademik->tahun ?? '' }})
                    </option>
                @endforeach
            </select>
            <select
                name="status"
                onchange="this.form.submit()"
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]"
            >
                <option value="">Semua Status Seleksi</option>
                @foreach (['Menunggu', 'Lulus Administrasi', 'Diterima', 'Ditolak'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-3.5 py-1.5 rounded-md border border-[#e3e3e0] hover:border-black text-xs font-medium cursor-pointer">
                Filter
            </button>
            @if (request('search') || request('lowongan') || request('status'))
                <a href="{{ route('dosen.seleksi-asprak.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline ml-1">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Pelamar -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Pelamar</th>
                    <th class="py-3.5 px-5 font-semibold">Mata Kuliah Dilamar</th>
                    <th class="py-3.5 px-5 font-semibold">Berkas</th>
                    <th class="py-3.5 px-5 font-semibold">Status</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Ubah Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($seleksis as $item)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5">
                            <span class="font-semibold text-[#1b1b18] block">{{ $item->mahasiswa->nama ?? '-' }}</span>
                            <span class="text-[11px] text-[#706f6c]">
                                {{ $item->nim }} &bull; {{ $item->mahasiswa->programStudi->kode_prodi ?? '' }} ({{ $item->mahasiswa->angkatan ?? '' }})
                            </span>
                        </td>
                        <td class="py-3.5 px-5">
                            <span class="font-medium text-[#1b1b18] block">
                                {{ $item->lowonganAsprak->kode_mk ?? '-' }} &mdash; {{ $item->lowonganAsprak->mataKuliah->nama_mk ?? '-' }}
                            </span>
                            <span class="text-[11px] text-[#706f6c]">
                                Lamar: {{ $item->tanggal_lamar?->format('d M Y') }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap space-x-2">
                            <a href="{{ asset('storage/' . $item->file_cv) }}" target="_blank"
                               class="text-[#1b1b18] underline hover:text-black">CV</a>
                            <span class="text-[#e3e3e0]">|</span>
                            <a href="{{ asset('storage/' . $item->file_transkrip) }}" target="_blank"
                               class="text-[#1b1b18] underline hover:text-black">Transkrip</a>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            @php
                                $badgeClass = match($item->status_seleksi) {
                                    'Diterima'           => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                    'Ditolak'            => 'bg-red-50 text-red-700 border border-red-200',
                                    'Lulus Administrasi' => 'bg-blue-50 text-blue-700 border border-blue-200',
                                    default              => 'bg-amber-50 text-amber-800 border border-amber-200',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $badgeClass }}">
                                {{ $item->status_seleksi }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <form action="{{ route('dosen.seleksi-asprak.update', $item) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PUT')
                                <select
                                    name="status_seleksi"
                                    onchange="this.form.submit()"
                                    class="px-3 py-1.5 text-xs rounded-sm border border-[#e3e3e0] bg-white hover:border-[#1b1b18] focus:outline-none focus:border-[#1b1b18] text-[#1b1b18] font-medium cursor-pointer"
                                >
                                    @foreach (['Menunggu', 'Lulus Administrasi', 'Diterima', 'Ditolak'] as $st)
                                        <option value="{{ $st }}" {{ $item->status_seleksi === $st ? 'selected' : '' }}>
                                            {{ $st }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-[#706f6c]">
                            Belum ada pelamar asisten praktikum yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($seleksis->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $seleksis->links() }}
            </div>
        @endif
    </div>
@endsection