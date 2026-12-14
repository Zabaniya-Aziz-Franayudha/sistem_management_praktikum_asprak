@extends('layouts.admin')

@section('title', 'Ruang Laboratorium')
@section('subtitle', 'Kelola daftar ruangan laboratorium komputer dan kapasitas praktikan')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Pencarian & Tombol Tambah -->
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('admin.ruang-lab.index') }}" class="flex items-center gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode, nama lab, atau lokasi..."
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18] w-64"
            >
            <button type="submit" class="px-3.5 py-1.5 rounded-md border border-[#e3e3e0] hover:border-black text-xs font-medium cursor-pointer">
                Cari
            </button>
            @if (request('search'))
                <a href="{{ route('admin.ruang-lab.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline ml-1">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('admin.ruang-lab.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium shrink-0">
            <span>+ Tambah Ruang Lab</span>
        </a>
    </div>

    <!-- Tabel Ruang Laboratorium -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Kode Lab</th>
                    <th class="py-3.5 px-5 font-semibold">Nama Laboratorium</th>
                    <th class="py-3.5 px-5 font-semibold">Kapasitas</th>
                    <th class="py-3.5 px-5 font-semibold">Lokasi / Gedung</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($ruangLabs as $lab)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 font-semibold text-[#1b1b18] whitespace-nowrap">{{ $lab->kode_lab }}</td>
                        <td class="py-3.5 px-5 font-medium text-[#1b1b18]">{{ $lab->nama_lab }}</td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#f4f4f1] text-[#1b1b18] border border-[#e3e3e0]">
                                {{ $lab->kapasitas }} Kursi
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-[#706f6c]">{{ $lab->lokasi ?? '-' }}</td>
                        <td class="py-3.5 px-5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.ruang-lab.edit', $lab) }}"
                               class="inline-block px-3 py-1 rounded-sm border border-[#e3e3e0] hover:border-black text-[#1b1b18] font-medium">
                                Edit
                            </a>
                            <form action="{{ route('admin.ruang-lab.destroy', $lab) }}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Hapus ruang laboratorium {{ $lab->nama_lab }}?')">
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
                            Belum ada data ruang laboratorium.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($ruangLabs->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $ruangLabs->links() }}
            </div>
        @endif
    </div>
@endsection