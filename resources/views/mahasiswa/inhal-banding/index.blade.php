@extends('layouts.mahasiswa')

@section('title', 'Pengajuan Inhal & Banding Nilai')
@section('subtitle', 'Ajukan praktikum susulan (inhal) atau ajukan peninjauan ulang nilai akhir praktikum')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Form Pengajuan Inhal -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit">
            <h3 class="text-sm font-semibold text-[#1b1b18] mb-1">Ajukan Praktikum Susulan (Inhal)</h3>
            <p class="text-xs text-[#706f6c] mb-4">Pilih pertemuan praktikum yang berhalangan hadir beserta bukti izin pendukung.</p>

            @if ($pertemuans->isEmpty())
                <div class="p-3.5 rounded-md bg-[#FDFDFC] border border-[#e3e3e0] text-xs text-[#706f6c]">
                    Belum ada jadwal pertemuan pada kelas praktikum Anda.
                </div>
            @else
                <form method="POST" action="{{ route('mahasiswa.inhal-banding.inhal.store') }}" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label for="id_pertemuan" class="block font-medium text-[#1b1b18] mb-1">Kelas &amp; Pertemuan *</label>
                        <select id="id_pertemuan" name="id_pertemuan" required
                                class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            <option value="">-- Pilih Pertemuan --</option>
                            @foreach ($pertemuans as $p)
                                <option value="{{ $p->id_pertemuan }}" {{ (string) old('id_pertemuan') === (string) $p->id_pertemuan ? 'selected' : '' }}>
                                    {{ $p->kelasPraktikum->kode_mk }} ({{ $p->kelasPraktikum->nama_kelas }}) &mdash; Pertemuan Ke-{{ $p->pertemuan_ke }} ({{ $p->judul_modul }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="alasan" class="block font-medium text-[#1b1b18] mb-1">Alasan Ketidakhadiran *</label>
                        <textarea id="alasan" name="alasan" rows="3" required
                                  placeholder="Jelaskan alasan sakit/izin akademik/dispensasi..."
                                  class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">{{ old('alasan') }}</textarea>
                    </div>

                    <div>
                        <label for="file_bukti_izin" class="block font-medium text-[#1b1b18] mb-1">Bukti Izin / Surat Dokter (PDF/JPG/PNG, maks 2MB)</label>
                        <input type="file" id="file_bukti_izin" name="file_bukti_izin" accept=".pdf,.jpg,.jpeg,.png"
                               class="w-full px-3 py-1.5 rounded-md border border-[#e3e3e0] bg-[#FDFDFC]">
                    </div>

                    <button type="submit" class="w-full py-2 px-4 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                        Kirim Pengajuan Inhal
                    </button>
                </form>
            @endif
        </div>

        <!-- Form Pengajuan Banding Nilai -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit">
            <h3 class="text-sm font-semibold text-[#1b1b18] mb-1">Ajukan Banding Nilai Akhir</h3>
            <p class="text-xs text-[#706f6c] mb-4">Tersedia setelah Dosen Koordinator melakukan finalisasi nilai akhir kelas Anda.</p>

            @if ($nilaiAkhirs->isEmpty())
                <div class="p-3.5 rounded-md bg-[#FDFDFC] border border-[#e3e3e0] text-xs text-[#706f6c]">
                    Belum ada nilai akhir praktikum yang difinalisasi untuk akun Anda.
                </div>
            @else
                <form method="POST" action="{{ route('mahasiswa.inhal-banding.banding.store') }}" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label for="id_nilai_akhir" class="block font-medium text-[#1b1b18] mb-1">Mata Kuliah &amp; Nilai Akhir *</label>
                        <select id="id_nilai_akhir" name="id_nilai_akhir" required
                                class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            <option value="">-- Pilih Nilai Mata Kuliah --</option>
                            @foreach ($nilaiAkhirs as $na)
                                @php $kls = $na->pesertaPraktikum?->kelasPraktikum; @endphp
                                <option value="{{ $na->id_nilai_akhir }}" {{ (string) old('id_nilai_akhir') === (string) $na->id_nilai_akhir ? 'selected' : '' }}>
                                    {{ $kls?->kode_mk }} - {{ $kls?->nama_kelas }} (Nilai: {{ number_format($na->total_angka, 2) }} / {{ $na->nilai_huruf }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="alasan_banding" class="block font-medium text-[#1b1b18] mb-1">Rincian Alasan Banding *</label>
                        <textarea id="alasan_banding" name="alasan_banding" rows="4" required
                                  placeholder="Tuliskan komponen tugas/presensi yang menurut Anda perlu ditinjau ulang..."
                                  class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">{{ old('alasan_banding') }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-2 px-4 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                        Kirim Pengajuan Banding
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Riwayat Pengajuan Inhal -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto mb-8">
        <div class="px-6 py-4 border-b border-[#e3e3e0]">
            <h3 class="text-sm font-semibold text-[#1b1b18]">Riwayat Pengajuan Inhal Anda</h3>
        </div>

        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3 px-5 font-semibold">Tanggal</th>
                    <th class="py-3 px-5 font-semibold">Kelas &amp; Pertemuan</th>
                    <th class="py-3 px-5 font-semibold">Alasan &amp; Bukti</th>
                    <th class="py-3 px-5 font-semibold text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($riwayatInhal as $inhal)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 whitespace-nowrap text-[#706f6c]">
                            {{ $inhal->tanggal_pengajuan?->format('d M Y') }}
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-semibold text-[#1b1b18] block">
                                {{ $inhal->pertemuanPraktikum->kelasPraktikum->kode_mk ?? '-' }} &mdash; {{ $inhal->pertemuanPraktikum->kelasPraktikum->nama_kelas ?? '-' }}
                            </span>
                            <span class="text-[11px] text-[#706f6c]">Pertemuan Ke-{{ $inhal->pertemuanPraktikum->pertemuan_ke ?? '-' }}</span>
                        </td>
                        <td class="py-3.5 px-5 max-w-xs">
                            <p class="text-[#1b1b18]">{{ $inhal->alasan }}</p>
                            @if ($inhal->file_bukti_izin)
                                <a href="{{ asset('storage/' . $inhal->file_bukti_izin) }}" target="_blank" class="text-[#1b1b18] underline text-[11px]">
                                    Lihat Bukti
                                </a>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium
                                {{ $inhal->status_persetujuan === 'Disetujui' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($inhal->status_persetujuan === 'Ditolak' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-amber-50 text-amber-800 border border-amber-200') }}">
                                {{ $inhal->status_persetujuan }}
                            </span>

                            @if ($inhal->status_persetujuan === 'Menunggu')
                                <form action="{{ route('mahasiswa.inhal-banding.inhal.destroy', $inhal) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Batalkan pengajuan inhal ini?')">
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
                        <td colspan="4" class="py-7 text-center text-[#706f6c]">Belum ada riwayat pengajuan inhal.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Riwayat Banding Nilai -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <div class="px-6 py-4 border-b border-[#e3e3e0]">
            <h3 class="text-sm font-semibold text-[#1b1b18]">Riwayat Pengajuan Banding Nilai</h3>
        </div>

        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3 px-5 font-semibold">Mata Kuliah</th>
                    <th class="py-3 px-5 font-semibold">Nilai Awal</th>
                    <th class="py-3 px-5 font-semibold">Nilai Revisi</th>
                    <th class="py-3 px-5 font-semibold">Alasan Banding</th>
                    <th class="py-3 px-5 font-semibold text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($riwayatBanding as $banding)
                    @php $kls = $banding->nilaiAkhir?->pesertaPraktikum?->kelasPraktikum; @endphp
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 font-semibold text-[#1b1b18] whitespace-nowrap">
                            {{ $kls?->kode_mk ?? '-' }} &mdash; {{ $kls?->nama_kelas ?? '-' }}
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">{{ number_format($banding->nilai_awal, 2) }}</td>
                        <td class="py-3.5 px-5 font-semibold text-[#1b1b18] whitespace-nowrap">
                            {{ $banding->nilai_revisi ? number_format($banding->nilai_revisi, 2) : '-' }}
                        </td>
                        <td class="py-3.5 px-5 max-w-xs text-[#706f6c]">{{ $banding->alasan_banding }}</td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            @php
                                $badgeBanding = match($banding->status_banding) {
                                    'Disetujui' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                    'Ditolak'   => 'bg-red-50 text-red-700 border border-red-200',
                                    'Diproses'  => 'bg-blue-50 text-blue-700 border border-blue-200',
                                    default     => 'bg-amber-50 text-amber-800 border border-amber-200',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $badgeBanding }}">
                                {{ $banding->status_banding }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-7 text-center text-[#706f6c]">Belum ada riwayat pengajuan banding nilai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection