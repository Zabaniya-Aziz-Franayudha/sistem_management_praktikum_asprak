@extends('layouts.asprak')

@section('title', 'Pengajuan Tukar Shift')
@section('subtitle', 'Ajukan pertukaran jadwal mengajar dengan rekan Asprak pada mata kuliah yang sama')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Form Pengajuan Baru (1/3) -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit">
            <h3 class="text-sm font-semibold text-[#1b1b18] mb-1">Ajukan Tukar Shift</h3>
            <p class="text-xs text-[#706f6c] mb-4">Pilih shift kelas Anda dan rekan Asprak pengganti pada mata kuliah yang sama.</p>

            @if ($kelasSaya->isEmpty() || $kandidatPengganti->isEmpty())
                <div class="p-3.5 rounded-md bg-[#FDFDFC] border border-[#e3e3e0] text-xs text-[#706f6c]">
                    Belum tersedia rekan Asprak lain pada mata kuliah yang Anda ampu untuk pertukaran shift.
                </div>
            @else
                <form method="POST" action="{{ route('asprak.tukar-shift.store') }}" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label for="id_kelas_asal" class="block font-medium text-[#1b1b18] mb-1">Shift Kelas Asal Anda *</label>
                        <select id="id_kelas_asal" name="id_kelas_asal" required
                                class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            <option value="">-- Pilih Kelas Asal --</option>
                            @foreach ($kelasSaya as $k)
                                <option value="{{ $k->id_kelas }}" {{ (string) old('id_kelas_asal') === (string) $k->id_kelas ? 'selected' : '' }}>
                                    {{ $k->kode_mk }} - {{ $k->nama_kelas }} ({{ $k->hari }}, {{ substr($k->jam_mulai, 0, 5) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="penugasan_pengganti" class="block font-medium text-[#1b1b18] mb-1">Rekan Asprak &amp; Shift Tujuan *</label>
                        <select id="penugasan_pengganti" name="penugasan_pengganti" required
                                class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            <option value="">-- Pilih Asprak Pengganti --</option>
                            @foreach ($kandidatPengganti as $kp)
                                <option value="{{ $kp->id_penugasan }}" {{ (string) old('penugasan_pengganti') === (string) $kp->id_penugasan ? 'selected' : '' }}>
                                    {{ $kp->mahasiswa->nama ?? $kp->nim }} &mdash; {{ $kp->kelasPraktikum->kode_mk }} ({{ $kp->kelasPraktikum->nama_kelas }}, {{ $kp->kelasPraktikum->hari }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="alasan" class="block font-medium text-[#1b1b18] mb-1">Alasan Tukar Shift *</label>
                        <textarea id="alasan" name="alasan" rows="3" required
                                  placeholder="Jelaskan alasan pertukaran shift..."
                                  class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">{{ old('alasan') }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-2 px-4 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                        Kirim Pengajuan
                    </button>
                </form>
            @endif
        </div>

        <!-- Permintaan Tukar Shift Masuk (2/3) -->
        <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto h-fit">
            <div class="px-6 py-4 border-b border-[#e3e3e0]">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Permintaan Masuk dari Rekan Asprak</h3>
                <p class="text-xs text-[#706f6c] mt-0.5">Konfirmasi permintaan rekan Asprak yang mengajukan pertukaran shift dengan Anda.</p>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold">Pengaju</th>
                        <th class="py-3 px-5 font-semibold">Pertukaran Kelas</th>
                        <th class="py-3 px-5 font-semibold">Alasan</th>
                        <th class="py-3 px-5 font-semibold text-right">Status / Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($permintaanMasuk as $item)
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="font-semibold text-[#1b1b18] block">{{ $item->pengaju->nama ?? $item->nim_pengaju }}</span>
                                <span class="text-[11px] text-[#706f6c]">{{ $item->tanggal_pengajuan?->format('d M Y') }}</span>
                            </td>
                            <td class="py-3.5 px-5">
                                <span class="text-[#1b1b18] block">
                                    <strong>{{ $item->kelasAsal->nama_kelas ?? '-' }}</strong> &rarr; <strong>{{ $item->kelasTujuan->nama_kelas ?? '-' }}</strong>
                                </span>
                                <span class="text-[11px] text-[#706f6c]">{{ $item->kelasAsal->kode_mk ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-5 max-w-xs text-[#706f6c]">{{ $item->alasan }}</td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                @if ($item->status_persetujuan === 'Menunggu')
                                    <form method="POST" action="{{ route('asprak.tukar-shift.respon', $item) }}" class="inline-flex gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" name="aksi" value="Disetujui"
                                                class="px-2.5 py-1 rounded-sm bg-emerald-600 hover:bg-emerald-700 text-white font-medium cursor-pointer">
                                            Setujui
                                        </button>
                                        <button type="submit" name="aksi" value="Ditolak"
                                                class="px-2.5 py-1 rounded-sm border border-red-200 text-red-600 hover:bg-red-50 font-medium cursor-pointer">
                                            Tolak
                                        </button>
                                    </form>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $item->status_persetujuan === 'Disetujui' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                        {{ $item->status_persetujuan }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-[#706f6c]">
                                Tidak ada permintaan tukar shift yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Riwayat Pengajuan Keluar -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <div class="px-6 py-4 border-b border-[#e3e3e0]">
            <h3 class="text-sm font-semibold text-[#1b1b18]">Riwayat Pengajuan Tukar Shift Anda</h3>
        </div>

        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3 px-5 font-semibold">Tanggal</th>
                    <th class="py-3 px-5 font-semibold">Rekan Pengganti</th>
                    <th class="py-3 px-5 font-semibold">Shift Asal &rarr; Tujuan</th>
                    <th class="py-3 px-5 font-semibold">Alasan</th>
                    <th class="py-3 px-5 font-semibold text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($pengajuanSaya as $item)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 whitespace-nowrap text-[#706f6c]">
                            {{ $item->tanggal_pengajuan?->format('d M Y') }}
                        </td>
                        <td class="py-3.5 px-5 font-medium text-[#1b1b18] whitespace-nowrap">
                            {{ $item->pengganti->nama ?? $item->nim_pengganti }}
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            {{ $item->kelasAsal->kode_mk ?? '-' }} ({{ $item->kelasAsal->nama_kelas ?? '-' }} &rarr; {{ $item->kelasTujuan->nama_kelas ?? '-' }})
                        </td>
                        <td class="py-3.5 px-5 max-w-xs text-[#706f6c]">{{ $item->alasan }}</td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium
                                {{ $item->status_persetujuan === 'Disetujui' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($item->status_persetujuan === 'Ditolak' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-amber-50 text-amber-800 border border-amber-200') }}">
                                {{ $item->status_persetujuan }}
                            </span>

                            @if ($item->status_persetujuan === 'Menunggu')
                                <form action="{{ route('asprak.tukar-shift.destroy', $item) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Batalkan pengajuan tukar shift ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline font-medium cursor-pointer">
                                        Batal
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-[#706f6c]">
                            Anda belum pernah mengajukan tukar shift.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection