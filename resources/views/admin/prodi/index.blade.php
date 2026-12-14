@extends('layouts.admin')

@section('title', 'Program Studi')
@section('subtitle', 'Kelola daftar program studi penyelenggara praktikum')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Pencarian & Tombol Tambah -->
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('admin.prodi.index') }}" class="flex items-center gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode atau nama prodi..."
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18] w-64"
            >
            <button type="submit" class="px-3.5 py-1.5 rounded-md border border-[#e3e3e0] hover:border-black text-xs font-medium cursor-pointer">
                Cari
            </button>
            @if (request('search'))
                <a href="{{ route('admin.prodi.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline ml-1">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('admin.prodi.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium shrink-0">
            <span>+ Tambah Program Studi</span>
        </a>
    </div>

    <!-- Tabel Data -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Kode Prodi</th>
                    <th class="py-3.5 px-5 font-semibold">Nama Program Studi</th>
                    <th class="py-3.5 px-5 font-semibold">Jenjang</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($prodis as $item)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 font-semibold text-[#1b1b18]">{{ $item->kode_prodi }}</td>
                        <td class="py-3.5 px-5 text-[#1b1b18]">{{ $item->nama_prodi }}</td>
                        <td class="py-3.5 px-5">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#f4f4f1] text-[#1b1b18] border border-[#e3e3e0]">
                                {{ $item->jenjang }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.prodi.edit', $item) }}"
                               class="inline-block px-3 py-1 rounded-sm border border-[#e3e3e0] hover:border-black text-[#1b1b18] font-medium">
                                Edit
                            </a>
                            <form action="{{ route('admin.prodi.destroy', $item) }}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Hapus program studi {{ $item->nama_prodi }}?')">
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
                        <td colspan="4" class="py-8 text-center text-[#706f6c]">
                            Belum ada data program studi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($prodis->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $prodis->links() }}
            </div>
        @endif
    </div>
@endsection