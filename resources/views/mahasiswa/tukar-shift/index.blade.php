@extends('layouts.mahasiswa')

@section('title', 'Pengajuan Tukar Shift')
@section('subtitle', 'Ajukan perpindahan shift praktikum pada mata kuliah yang sedang diambil')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Pengajuan (1/3) -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit">
            <h3 class="text-sm font-semibold text-[#1b1b18] mb-1">Formulir Tukar Shift</h3>
            <p class="text-xs text-[#706f6c] mb-5">Perpindahan berlaku pada mata kuliah yang sama dan memerlukan persetujuan Dosen Koordinator.</p>

            @if ($kelasDiikuti->isEmpty() || $kelasAlternatif->isEmpty())
                <div class="px-4 py-3 rounded-md bg-amber-50 border border-amber-200 text-amber-800 text-xs">
                    Belum ada kelas shift alternatif yang tersedia untuk mata kuliah yang Anda ikuti saat ini.
                </div>
            @else
                <form method="POST" action="{{ route('mahasiswa.tukar-shift.store') }}" class="space-y-4 text-sm">
                    @csrf

                    <div>
                        <label for="id_kelas_asal" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Kelas Asal (Saat Ini) *</label>
                        <select id="id_kelas_asal" name="id_kelas_asal" required
                                class="w-full px-3 py-2 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            <option value="">-- Pilih Kelas Asal --</option>
                            @foreach ($kelasDiikuti as $asal)
                                <option value="{{ $asal->id_kelas }}" data-mk="{{ $asal->kode_mk }}">
                                    {{ $asal->kode_mk }} - {{ $asal->nama_kelas }} ({{ $asal->hari }}, {{ substr($asal->jam_mulai, 0, 5) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="id_kelas_tujuan" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Kelas / Shift Tujuan *</label>
                        <select id="id_kelas_tujuan" name="id_kelas_tujuan" required
                                class="w-full px-3 py-2 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            <option value="">-- Pilih Kelas Tujuan --</option>
                            @foreach ($kelasAlternatif as $tujuan)
                                <option value="{{ $tujuan->id_kelas }}" data-mk="{{ $tujuan->kode_mk }}">
                                    {{ $tujuan->kode_mk }} - {{ $tujuan->nama_kelas }} ({{ $tujuan->hari }}, {{ substr($tujuan->jam_mulai, 0, 5) }} | Sisa: {{ max(0, $tujuan->kuota_kelas - $tujuan->peserta_praktikum_count) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="alasan" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Alasan Pertukaran Shift *</label>
                        <textarea id="alasan" name="alasan" rows="3" required
                                  placeholder="Jelaskan alasan perpindahan shift (misal: bentrok jadwal kuliah pengganti)..."
                                  class="w-full px-3 py-2 text-xs rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">{{ old('alasan') }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-2 px-4 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                        Kirim Pengajuan
                    </button>
                </form>
            @endif
        </div>

        <!-- Riwayat Pengajuan (2/3) -->
        <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto h-fit">
            <div class="px-6 py-4 border-b border-[#e3e3e0]">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Riwayat Pengajuan Tukar Shift</h3>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold">Mata Kuliah</th>
                        <th class="py-3 px-5 font-semibold">Perpindahan Shift</th>
                        <th class="py-3 px-5 font-semibold">Alasan</th>
                        <th class="py-3 px-5 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($riwayatPengajuan as $item)
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3.5 px-5">
                                <span class="font-semibold text-[#1b1b18] block">{{ $item->kelasAsal->kode_mk ?? '-' }}</span>
                                <span class="text-[11px] text-[#706f6c]">{{ $item->kelasAsal->mataKuliah->nama_mk ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-5">
                                <span class="text-[#706f6c] block">Dari: <strong class="text-[#1b1b18]">{{ $item->kelasAsal->nama_kelas ?? '-' }}</strong> ({{ $item->kelasAsal->hari ?? '' }})</span>
                                <span class="text-[#706f6c] block">Ke: <strong class="text-[#1b1b18]">{{ $item->kelasTujuan->nama_kelas ?? '-' }}</strong> ({{ $item->kelasTujuan->hari ?? '' }})</span>
                            </td>
                            <td class="py-3.5 px-5 text-[#706f6c] max-w-xs">
                                <p>{{ $item->alasan }}</p>
                                @if ($item->catatan_dosen)
                                    <p class="text-[11px] text-[#1b1b18] mt-1"><strong>Catatan Dosen:</strong> {{ $item->catatan_dosen }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                @php
                                    $badge = match($item->status_pengajuan) {
                                        'Disetujui' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                        'Ditolak'   => 'bg-red-50 text-red-700 border border-red-200',
                                        default     => 'bg-amber-50 text-amber-800 border border-amber-200',
                                    };
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $badge }}">
                                    {{ $item->status_pengajuan }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-[#706f6c]">
                                Belum ada riwayat pengajuan tukar shift.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const selectAsal = document.getElementById('id_kelas_asal');
        const selectTujuan = document.getElementById('id_kelas_tujuan');

        selectAsal?.addEventListener('change', function () {
            const selectedMk = this.options[this.selectedIndex]?.dataset.mk || '';
            selectTujuan.value = '';
            Array.from(selectTujuan.options).forEach((opt) => {
                if (!opt.value) return;
                opt.hidden = selectedMk && opt.dataset.mk !== selectedMk;
            });
        });
    </script>
@endsection