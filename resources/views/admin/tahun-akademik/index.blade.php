@extends('layouts.admin')

@section('title', 'Tahun Akademik')
@section('subtitle', 'Kelola periode tahun ajaran dan semester berjalan')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Header Aksi -->
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex items-center justify-between gap-4">
        <p class="text-xs text-[#706f6c]">
            Hanya satu periode yang dapat berstatus <span class="font-semibold text-[#1b1b18]">Aktif</span> sebagai acuan jadwal &amp; lowongan praktikum.
        </p>

        <a href="{{ route('admin.tahun-akademik.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium shrink-0">
            <span>+ Tambah Tahun Akademik</span>
        </a>
    </div>

    <!-- Tabel Data -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Tahun Ajaran</th>
                    <th class="py-3.5 px-5 font-semibold">Semester</th>
                    <th class="py-3.5 px-5 font-semibold">Status</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($tahunAkademiks as $ta)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 font-semibold text-[#1b1b18]">{{ $ta->tahun }}</td>
                        <td class="py-3.5 px-5 text-[#1b1b18]">{{ $ta->semester }}</td>
                        <td class="py-3.5 px-5">
                            @if ($ta->status_aktif)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif Berjalan
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#f4f4f1] text-[#706f6c]">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-right space-x-2 whitespace-nowrap">
                            @if (! $ta->status_aktif)
                                <form action="{{ route('admin.tahun-akademik.aktifkan', $ta) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1 rounded-sm border border-emerald-300 bg-emerald-50/50 text-emerald-700 hover:bg-emerald-100 font-medium cursor-pointer">
                                        Aktifkan
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('admin.tahun-akademik.edit', $ta) }}"
                               class="inline-block px-3 py-1 rounded-sm border border-[#e3e3e0] hover:border-black text-[#1b1b18] font-medium">
                                Edit
                            </a>

                            @if (! $ta->status_aktif)
                                <form action="{{ route('admin.tahun-akademik.destroy', $ta) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Hapus tahun akademik {{ $ta->tahun }} ({{ $ta->semester }})?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded-sm border border-red-200 text-red-600 hover:bg-red-50 font-medium cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-[#706f6c]">
                            Belum ada data tahun akademik.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($tahunAkademiks->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $tahunAkademiks->links() }}
            </div>
        @endif
    </div>
@endsection