@extends('layouts.asprak')

@section('title', 'Tugas & Koreksi Nilai')
@section('subtitle', 'Kelola tugas praktikum, koreksi jawaban mahasiswa, dan hitung rekap nilai akhir')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Filter & Buat Tugas -->
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('asprak.tugas.index') }}" class="flex items-center gap-2">
            <select name="kelas" onchange="this.form.submit()"
                    class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                <option value="">Semua Kelas Ampuan</option>
                @foreach ($kelasAmpuan as $k)
                    <option value="{{ $k->id_kelas }}" {{ (string) request('kelas') === (string) $k->id_kelas ? 'selected' : '' }}>
                        {{ $k->kode_mk }} - {{ $k->nama_kelas }}
                    </option>
                @endforeach
            </select>
            @if (request('kelas'))
                <a href="{{ route('asprak.tugas.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline ml-1">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('asprak.tugas.create', request()->only('kelas')) }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium shrink-0">
            <span>+ Buat Tugas Praktikum</span>
        </a>
    </div>

    <!-- Tabel Daftar Tugas -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto mb-8">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Kelas Praktikum</th>
                    <th class="py-3.5 px-5 font-semibold">Judul Tugas</th>
                    <th class="py-3.5 px-5 font-semibold">Tenggat Waktu</th>
                    <th class="py-3.5 px-5 font-semibold">Pengumpulan</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($tugass as $tugas)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-semibold text-[#1b1b18] block">
                                {{ $tugas->kelasPraktikum->kode_mk ?? '-' }} &mdash; {{ $tugas->kelasPraktikum->nama_kelas ?? '-' }}
                            </span>
                            <span class="text-[11px] text-[#706f6c]">Nilai Maks: {{ number_format($tugas->nilai_maksimal, 0) }}</span>
                        </td>
                        <td class="py-3.5 px-5 max-w-xs">
                            <span class="font-medium text-[#1b1b18] block">{{ $tugas->judul_tugas }}</span>
                            <span class="text-[11px] text-[#706f6c] line-clamp-1">{{ $tugas->deskripsi ?? 'Tanpa deskripsi' }}</span>
                        </td>
                        <td class="py-3.5 px-5 text-[#1b1b18] whitespace-nowrap">
                            {{ $tugas->tenggat_waktu?->format('d M Y, H:i') }}
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-semibold text-[#1b1b18]">{{ $tugas->pengumpulan_tugas_count }}</span>
                            <span class="text-[#706f6c]">Kumpul ({{ $tugas->terkoreksi_count }} Dinilai)</span>
                        </td>
                        <td class="py-3.5 px-5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('asprak.tugas.show', $tugas) }}"
                               class="inline-block px-3 py-1 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium">
                                Koreksi Nilai
                            </a>
                            <form action="{{ route('asprak.tugas.destroy', $tugas) }}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Hapus tugas {{ $tugas->judul_tugas }}?')">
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
                            Belum ada tugas praktikum yang dibuat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($tugass->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $tugass->links() }}
            </div>
        @endif
    </div>

    <!-- Rekap Nilai Akhir Per Kelas -->
    @if ($selectedKelasId && $rekapNilaiKelas !== null)
        @php $kelasTerpilih = $kelasAmpuan->firstWhere('id_kelas', $selectedKelasId); @endphp
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
            <div class="px-6 py-4 border-b border-[#e3e3e0] flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-semibold text-[#1b1b18]">
                        Rekap Nilai Akhir &mdash; {{ $kelasTerpilih?->kode_mk }} ({{ $kelasTerpilih?->nama_kelas }})
                    </h3>
                    <p class="text-xs text-[#706f6c] mt-0.5">
                        Kalkulasi otomatis dari kehadiran sesi dan nilai tugas praktikum sesuai komponen bobot penilaian kelas.
                    </p>
                </div>

                <form method="POST" action="{{ route('asprak.tugas.rekap-nilai', $selectedKelasId) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                        Hitung / Perbarui Nilai Akhir
                    </button>
                </form>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold">NIM</th>
                        <th class="py-3 px-5 font-semibold">Nama Praktikan</th>
                        <th class="py-3 px-5 font-semibold">Total Angka</th>
                        <th class="py-3 px-5 font-semibold">Nilai Huruf</th>
                        <th class="py-3 px-5 font-semibold">Status Kelulusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($rekapNilaiKelas as $peserta)
                        @php $na = $peserta->nilaiAkhir; @endphp
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3 px-5 font-semibold text-[#1b1b18]">{{ $peserta->nim }}</td>
                            <td class="py-3 px-5 text-[#1b1b18]">{{ $peserta->mahasiswa->nama ?? '-' }}</td>
                            <td class="py-3 px-5 font-semibold text-[#1b1b18]">
                                {{ $na ? number_format($na->total_angka, 2) : '-' }}
                            </td>
                            <td class="py-3 px-5 font-semibold text-[#1b1b18]">
                                {{ $na->nilai_huruf ?? '-' }}
                            </td>
                            <td class="py-3 px-5">
                                @if ($na)
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $na->status_kelulusan === 'Lulus' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                        {{ $na->status_kelulusan }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#f4f4f1] text-[#706f6c] border border-[#e3e3e0]">
                                        Belum Dihitung
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-7 text-center text-[#706f6c]">
                                Belum ada praktikan aktif pada kelas ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
@endsection