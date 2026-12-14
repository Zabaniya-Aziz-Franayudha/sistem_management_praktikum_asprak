@extends('layouts.admin')

@section('title', 'Mata Kuliah')
@section('subtitle', 'Kelola daftar mata kuliah praktikum beserta syarat kelulusan prasyarat')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Filter & Tombol Tambah -->
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('admin.mata-kuliah.index') }}" class="flex flex-wrap items-center gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode atau nama MK..."
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18] w-60"
            >
            <select
                name="prodi"
                onchange="this.form.submit()"
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]"
            >
                <option value="">Semua Program Studi</option>
                @foreach ($prodis as $p)
                    <option value="{{ $p->kode_prodi }}" {{ request('prodi') === $p->kode_prodi ? 'selected' : '' }}>
                        {{ $p->kode_prodi }} - {{ $p->nama_prodi }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-3.5 py-1.5 rounded-md border border-[#e3e3e0] hover:border-black text-xs font-medium cursor-pointer">
                Cari
            </button>
            @if (request('search') || request('prodi'))
                <a href="{{ route('admin.mata-kuliah.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline ml-1">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('admin.mata-kuliah.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium shrink-0">
            <span>+ Tambah Mata Kuliah</span>
        </a>
    </div>

    <!-- Tabel Mata Kuliah -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Kode MK</th>
                    <th class="py-3.5 px-5 font-semibold">Nama Mata Kuliah</th>
                    <th class="py-3.5 px-5 font-semibold">Prodi</th>
                    <th class="py-3.5 px-5 font-semibold">SKS / Smt</th>
                    <th class="py-3.5 px-5 font-semibold">Prasyarat Asprak</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($mataKuliahs as $mk)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 font-semibold text-[#1b1b18] whitespace-nowrap">{{ $mk->kode_mk }}</td>
                        <td class="py-3.5 px-5 font-medium text-[#1b1b18]">{{ $mk->nama_mk }}</td>
                        <td class="py-3.5 px-5 text-[#706f6c]">{{ $mk->programStudi->nama_prodi ?? $mk->kode_prodi }}</td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-medium text-[#1b1b18]">{{ $mk->sks }} SKS</span>
                            <span class="text-[#706f6c]">&bull; Smt {{ $mk->semester_paket }}</span>
                        </td>
                        <td class="py-3.5 px-5">
                            @if ($mk->prasyarat->isNotEmpty())
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($mk->prasyarat as $syarat)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#f4f4f1] border border-[#e3e3e0] text-[11px] text-[#1b1b18]">
                                            {{ $syarat->kode_mk_prasyarat }}
                                            <strong class="text-emerald-700">(Min {{ $syarat->nilai_minimum }})</strong>
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-[#706f6c]">Tidak ada</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.mata-kuliah.edit', $mk) }}"
                               class="inline-block px-3 py-1 rounded-sm border border-[#e3e3e0] hover:border-black text-[#1b1b18] font-medium">
                                Edit &amp; Prasyarat
                            </a>
                            <form action="{{ route('admin.mata-kuliah.destroy', $mk) }}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Hapus mata kuliah {{ $mk->nama_mk }}?')">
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
                            Belum ada data mata kuliah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($mataKuliahs->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $mataKuliahs->links() }}
            </div>
        @endif
    </div>
@endsection