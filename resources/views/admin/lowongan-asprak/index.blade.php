@extends('layouts.admin')

@section('title', 'Lowongan Asprak')
@section('subtitle', 'Kelola pembukaan rekrutmen, kuota, dan jadwal pendaftaran asisten praktikum')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Filter & Tombol Tambah -->
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <form method="GET" action="{{ route('admin.lowongan-asprak.index') }}" class="flex flex-wrap items-center gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode atau nama MK..."
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18] w-52"
            >
            <select
                name="tahun_akademik"
                onchange="this.form.submit()"
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]"
            >
                <option value="">Semua Tahun Akademik</option>
                @foreach ($tahunAkademiks as $ta)
                    <option value="{{ $ta->id_tahun_akademik }}" {{ (string) request('tahun_akademik') === (string) $ta->id_tahun_akademik ? 'selected' : '' }}>
                        {{ $ta->tahun }} ({{ $ta->semester }})
                    </option>
                @endforeach
            </select>
            <select
                name="status"
                onchange="this.form.submit()"
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]"
            >
                <option value="">Semua Status</option>
                @foreach (['Draft', 'Dibuka', 'Ditutup'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-3.5 py-1.5 rounded-md border border-[#e3e3e0] hover:border-black text-xs font-medium cursor-pointer">
                Cari
            </button>
            @if (request('search') || request('tahun_akademik') || request('status'))
                <a href="{{ route('admin.lowongan-asprak.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline ml-1">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('admin.lowongan-asprak.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium shrink-0">
            <span>+ Buka Lowongan Baru</span>
        </a>
    </div>

    <!-- Tabel Lowongan -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Mata Kuliah</th>
                    <th class="py-3.5 px-5 font-semibold">Periode</th>
                    <th class="py-3.5 px-5 font-semibold">Jadwal Pendaftaran</th>
                    <th class="py-3.5 px-5 font-semibold">Kuota &amp; Pelamar</th>
                    <th class="py-3.5 px-5 font-semibold">Status</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($lowongans as $item)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5">
                            <span class="font-semibold text-[#1b1b18] block">
                                {{ $item->kode_mk }} &mdash; {{ $item->mataKuliah->nama_mk ?? '-' }}
                            </span>
                            <span class="text-[11px] text-[#706f6c]">
                                {{ $item->mataKuliah->programStudi->nama_prodi ?? $item->mataKuliah->kode_prodi ?? '' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-[#1b1b18] whitespace-nowrap">
                            {{ $item->tahunAkademik->tahun ?? '-' }} ({{ $item->tahunAkademik->semester ?? '-' }})
                        </td>
                        <td class="py-3.5 px-5 text-[#706f6c] whitespace-nowrap">
                            {{ $item->tanggal_buka?->format('d M Y') }} &ndash; {{ $item->tanggal_tutup?->format('d M Y') }}
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-semibold text-[#1b1b18]">{{ $item->total_pelamar }}</span>
                            <span class="text-[#706f6c]">pelamar</span>
                            <span class="mx-1 text-[#e3e3e0]">|</span>
                            <span class="text-emerald-700 font-medium">{{ $item->total_diterima }}/{{ $item->kuota }}</span>
                            <span class="text-[#706f6c]">terisi</span>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            @php
                                $badgeClass = match($item->status_lowongan) {
                                    'Dibuka'  => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                    'Ditutup' => 'bg-red-50 text-red-700 border border-red-200',
                                    default   => 'bg-[#f4f4f1] text-[#706f6c] border border-[#e3e3e0]',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $badgeClass }}">
                                {{ $item->status_lowongan }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right space-x-1.5 whitespace-nowrap">
                            @if ($item->status_lowongan !== 'Dibuka')
                                <form action="{{ route('admin.lowongan-asprak.status', $item) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status_lowongan" value="Dibuka">
                                    <button type="submit" class="px-2.5 py-1 rounded-sm border border-emerald-300 bg-emerald-50/50 text-emerald-700 hover:bg-emerald-100 font-medium cursor-pointer">
                                        Buka
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.lowongan-asprak.status', $item) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status_lowongan" value="Ditutup">
                                    <button type="submit" class="px-2.5 py-1 rounded-sm border border-amber-300 bg-amber-50/50 text-amber-800 hover:bg-amber-100 font-medium cursor-pointer">
                                        Tutup
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('admin.lowongan-asprak.edit', $item) }}"
                               class="inline-block px-3 py-1 rounded-sm border border-[#e3e3e0] hover:border-black text-[#1b1b18] font-medium">
                                Edit
                            </a>

                            <form action="{{ route('admin.lowongan-asprak.destroy', $item) }}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Hapus lowongan {{ $item->kode_mk }}?')">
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
                        <td colspan="6" class="py-8 text-center text-[#706f6c]">
                            Belum ada data lowongan asisten praktikum.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($lowongans->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $lowongans->links() }}
            </div>
        @endif
    </div>
@endsection