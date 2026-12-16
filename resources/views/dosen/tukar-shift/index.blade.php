@extends('layouts.dosen')

@section('title', 'Persetujuan Tukar Shift')
@section('subtitle', 'Tinjau dan proses permohonan perpindahan shift praktikum mahasiswa')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Filter Status -->
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6">
        <form method="GET" action="{{ route('dosen.tukar-shift.index') }}" class="flex items-center gap-2">
            <select name="status" onchange="this.form.submit()"
                    class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                <option value="">Semua Status Pengajuan</option>
                @foreach (['Menunggu', 'Disetujui', 'Ditolak'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            @if (request('status'))
                <a href="{{ route('dosen.tukar-shift.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline ml-1">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Pengajuan -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Mahasiswa</th>
                    <th class="py-3.5 px-5 font-semibold">Mata Kuliah &amp; Perpindahan Shift</th>
                    <th class="py-3.5 px-5 font-semibold">Alasan</th>
                    <th class="py-3.5 px-5 font-semibold">Status</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Keputusan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($pengajuans as $item)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5">
                            <div class="flex items-center gap-1.5">
                                <span class="font-semibold text-[#1b1b18]">{{ $item->pengaju->nama ?? '-' }}</span>
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-medium {{ $item->nim_pengganti ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                    {{ $item->nim_pengganti ? 'Asprak' : 'Praktikan' }}
                                </span>
                            </div>
                            <span class="text-[11px] text-[#706f6c] block">{{ $item->nim_pengaju }}</span>
                            @if ($item->nim_pengganti)
                                <span class="text-[11px] text-[#706f6c] block mt-0.5">
                                    Pengganti: <strong class="text-[#1b1b18]">{{ $item->pengganti->nama ?? $item->nim_pengganti }}</strong>
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5">
                            <span class="font-semibold text-[#1b1b18] block">{{ $item->kelasAsal->kode_mk ?? '-' }} &mdash; {{ $item->kelasAsal->mataKuliah->nama_mk ?? '-' }}</span>
                            <span class="text-[11px] text-[#706f6c] block">
                                {{ $item->kelasAsal->nama_kelas ?? '-' }} ({{ $item->kelasAsal->hari ?? '' }})
                                &rarr;
                                <strong class="text-[#1b1b18]">{{ $item->kelasTujuan->nama_kelas ?? '-' }} ({{ $item->kelasTujuan->hari ?? '' }})</strong>
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-[#706f6c] max-w-xs">{{ $item->alasan }}</td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            @php
                                $badge = match($item->status_persetujuan) {
                                    'Disetujui' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                    'Ditolak'   => 'bg-red-50 text-red-700 border border-red-200',
                                    default     => 'bg-amber-50 text-amber-800 border border-amber-200',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $badge }}">
                                {{ $item->status_persetujuan }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            @if ($item->status_persetujuan === 'Menunggu')
                                <div class="inline-flex items-center gap-1.5">
                                    <form action="{{ route('dosen.tukar-shift.update', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_persetujuan" value="Disetujui">
                                        <button type="submit" class="px-3 py-1 rounded-sm bg-emerald-600 hover:bg-emerald-700 text-white font-medium cursor-pointer">
                                            Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('dosen.tukar-shift.update', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_persetujuan" value="Ditolak">
                                        <button type="submit" class="px-3 py-1 rounded-sm border border-red-200 text-red-600 hover:bg-red-50 font-medium cursor-pointer">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-[#706f6c]">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-[#706f6c]">
                            Belum ada pengajuan tukar shift mahasiswa.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($pengajuans->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $pengajuans->links() }}
            </div>
        @endif
    </div>
@endsection