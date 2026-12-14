@extends('layouts.admin')

@section('title', 'Kriteria Evaluasi')
@section('subtitle', 'Kelola indikator dan skala penilaian kinerja Asisten Praktikum')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Pencarian & Tombol Tambah -->
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('admin.kriteria-evaluasi.index') }}" class="flex items-center gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama kriteria atau deskripsi..."
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18] w-64"
            >
            <button type="submit" class="px-3.5 py-1.5 rounded-md border border-[#e3e3e0] hover:border-black text-xs font-medium cursor-pointer">
                Cari
            </button>
            @if (request('search'))
                <a href="{{ route('admin.kriteria-evaluasi.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline ml-1">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('admin.kriteria-evaluasi.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium shrink-0">
            <span>+ Tambah Kriteria</span>
        </a>
    </div>

    <!-- Tabel Kriteria Evaluasi -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold w-12">No</th>
                    <th class="py-3.5 px-5 font-semibold">Nama Kriteria</th>
                    <th class="py-3.5 px-5 font-semibold">Deskripsi / Indikator Penilaian</th>
                    <th class="py-3.5 px-5 font-semibold">Skala Maksimal</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($kriterias as $index => $item)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 text-[#706f6c]">{{ $kriterias->firstItem() + $index }}</td>
                        <td class="py-3.5 px-5 font-semibold text-[#1b1b18] whitespace-nowrap">{{ $item->nama_kriteria }}</td>
                        <td class="py-3.5 px-5 text-[#706f6c]">{{ $item->deskripsi ?? '-' }}</td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#f4f4f1] text-[#1b1b18] border border-[#e3e3e0]">
                                1 – {{ $item->skala_maksimal }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.kriteria-evaluasi.edit', $item) }}"
                               class="inline-block px-3 py-1 rounded-sm border border-[#e3e3e0] hover:border-black text-[#1b1b18] font-medium">
                                Edit
                            </a>
                            <form action="{{ route('admin.kriteria-evaluasi.destroy', $item) }}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Hapus kriteria evaluasi {{ $item->nama_kriteria }}?')">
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
                        <td colspan="5" class="py-8 text-center text-[#706f6c]">
                            Belum ada data kriteria evaluasi kinerja Asprak.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($kriterias->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $kriterias->links() }}
            </div>
        @endif
    </div>
@endsection