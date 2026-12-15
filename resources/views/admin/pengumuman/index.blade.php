@extends('layouts.admin')

@section('title', 'Pengumuman')
@section('subtitle', 'Kelola informasi dan pengumuman resmi untuk Dosen, Asprak, dan Mahasiswa')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Filter & Tombol Tambah -->
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('admin.pengumuman.index') }}" class="flex flex-wrap items-center gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari judul atau isi pengumuman..."
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18] w-60"
            >
            <select
                name="target"
                onchange="this.form.submit()"
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]"
            >
                <option value="">Semua Target Peran</option>
                @foreach (['Semua', 'Dosen', 'Asprak', 'Mahasiswa'] as $roleTarget)
                    <option value="{{ $roleTarget }}" {{ request('target') === $roleTarget ? 'selected' : '' }}>
                        {{ $roleTarget }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-3.5 py-1.5 rounded-md border border-[#e3e3e0] hover:border-black text-xs font-medium cursor-pointer">
                Cari
            </button>
            @if (request('search') || request('target'))
                <a href="{{ route('admin.pengumuman.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline ml-1">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('admin.pengumuman.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium shrink-0">
            <span>+ Buat Pengumuman</span>
        </a>
    </div>

    <!-- Tabel Pengumuman -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Judul &amp; Ringkasan</th>
                    <th class="py-3.5 px-5 font-semibold">Target Peran</th>
                    <th class="py-3.5 px-5 font-semibold">Waktu Posting</th>
                    <th class="py-3.5 px-5 font-semibold">Penulis</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($pengumumans as $item)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 max-w-md">
                            <p class="font-semibold text-[#1b1b18]">{{ $item->judul }}</p>
                            <p class="text-[11px] text-[#706f6c] line-clamp-2 mt-0.5">{{ $item->isi_informasi }}</p>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            @php
                                $badgeClass = match($item->target_peran) {
                                    'Semua'     => 'bg-[#1b1b18] text-white',
                                    'Dosen'     => 'bg-blue-50 text-blue-700 border border-blue-200',
                                    'Asprak'    => 'bg-amber-50 text-amber-800 border border-amber-200',
                                    'Mahasiswa' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                    default     => 'bg-[#f4f4f1] text-[#1b1b18]',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $badgeClass }}">
                                {{ $item->target_peran }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-[#1b1b18] whitespace-nowrap">
                            {{ $item->tanggal_posting?->format('d M Y, H:i') ?? '-' }}
                        </td>
                        <td class="py-3.5 px-5 text-[#706f6c] whitespace-nowrap">
                            {{ $item->user->username ?? $item->user->email ?? 'Admin' }}
                        </td>
                        <td class="py-3.5 px-5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.pengumuman.edit', $item) }}"
                               class="inline-block px-3 py-1 rounded-sm border border-[#e3e3e0] hover:border-black text-[#1b1b18] font-medium">
                                Edit
                            </a>
                            <form action="{{ route('admin.pengumuman.destroy', $item) }}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Hapus pengumuman &quot;{{ $item->judul }}&quot;?')">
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
                            Belum ada pengumuman yang dipublikasikan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($pengumumans->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $pengumumans->links() }}
            </div>
        @endif
    </div>
@endsection