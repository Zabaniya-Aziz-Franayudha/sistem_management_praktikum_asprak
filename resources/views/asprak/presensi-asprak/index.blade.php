@extends('layouts.asprak')

@section('title', 'Presensi Asprak')
@section('subtitle', 'Catat dan pantau validasi kehadiran mengajar asisten praktikum')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Catat Presensi (1/3) -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit">
            <div class="pb-4 mb-4 border-b border-[#e3e3e0] flex items-center justify-between">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Catat Presensi Mengajar</h3>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    Tervalidasi: {{ $totalValid }} Sesi
                </span>
            </div>

            @if ($daftarPertemuan->isEmpty())
                <p class="text-xs text-[#706f6c]">
                    Belum ada sesi pertemuan pada kelas ampuan aktif Anda.
                </p>
            @else
                <form method="POST" action="{{ route('asprak.presensi-asprak.store') }}" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label for="id_pertemuan" class="block font-medium text-[#1b1b18] mb-1">Pilih Sesi Pertemuan *</label>
                        <select id="id_pertemuan" name="id_pertemuan" required
                                class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            <option value="">-- Pilih Pertemuan --</option>
                            @foreach ($daftarPertemuan as $sesi)
                                <option value="{{ $sesi->id_pertemuan }}">
                                    {{ $sesi->kelasPraktikum->kode_mk }} ({{ $sesi->kelasPraktikum->nama_kelas }}) - Pert. {{ $sesi->pertemuan_ke }}
                                    {{ $sesi->tanggal_pelaksanaan ? '[' . $sesi->tanggal_pelaksanaan->format('d/m/Y') . ']' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="jam_masuk" class="block font-medium text-[#1b1b18] mb-1">Jam Masuk *</label>
                            <input type="time" id="jam_masuk" name="jam_masuk" value="08:00" required
                                   class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                        </div>
                        <div>
                            <label for="jam_keluar" class="block font-medium text-[#1b1b18] mb-1">Jam Keluar *</label>
                            <input type="time" id="jam_keluar" name="jam_keluar" value="10:30" required
                                   class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2 px-4 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                        Simpan Presensi
                    </button>
                </form>
            @endif
        </div>

        <!-- Riwayat Presensi Mengajar (2/3) -->
        <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto h-fit">
            <div class="px-6 py-4 border-b border-[#e3e3e0]">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Riwayat Kehadiran Mengajar</h3>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold">Kelas &amp; Pertemuan</th>
                        <th class="py-3 px-5 font-semibold">Tanggal</th>
                        <th class="py-3 px-5 font-semibold">Jam Mengajar</th>
                        <th class="py-3 px-5 font-semibold">Status Validasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($riwayatPresensi as $item)
                        @php
                            $sesi = $item->pertemuanPraktikum;
                            $badge = match($item->status_validasi) {
                                'Valid'   => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                'Ditolak' => 'bg-red-50 text-red-700 border border-red-200',
                                default   => 'bg-amber-50 text-amber-800 border border-amber-200',
                            };
                        @endphp
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3.5 px-5">
                                <span class="font-semibold text-[#1b1b18] block">
                                    {{ $sesi->kelasPraktikum->kode_mk ?? '-' }} &mdash; {{ $sesi->kelasPraktikum->nama_kelas ?? '-' }}
                                </span>
                                <span class="text-[11px] text-[#706f6c]">Pertemuan ke-{{ $sesi->pertemuan_ke ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-5 text-[#1b1b18] whitespace-nowrap">
                                {{ $sesi->tanggal_pelaksanaan?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="py-3.5 px-5 text-[#706f6c] whitespace-nowrap">
                                {{ $item->jam_masuk ? substr($item->jam_masuk, 0, 5) : '--:--' }} &ndash;
                                {{ $item->jam_keluar ? substr($item->jam_keluar, 0, 5) : '--:--' }}
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $badge }}">
                                    {{ $item->status_validasi }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-[#706f6c]">
                                Belum ada riwayat presensi mengajar yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($riwayatPresensi->hasPages())
                <div class="px-5 py-3 border-t border-[#e3e3e0]">
                    {{ $riwayatPresensi->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection