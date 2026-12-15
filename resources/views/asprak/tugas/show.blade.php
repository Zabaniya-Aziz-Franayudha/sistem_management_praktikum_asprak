@extends('layouts.asprak')

@section('title', 'Koreksi Tugas Praktikum')
@section('subtitle', 'Perbarui detail tugas dan input nilai serta catatan koreksi mahasiswa')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="space-y-6">
        <!-- Edit Detail Tugas -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6">
            <div class="flex items-start justify-between gap-4 pb-4 mb-5 border-b border-[#e3e3e0]">
                <div>
                    <span class="text-xs font-semibold text-[#706f6c]">
                        {{ $tugasPraktikum->kelasPraktikum->kode_mk }} &mdash; {{ $tugasPraktikum->kelasPraktikum->nama_kelas }}
                    </span>
                    <h3 class="text-base font-semibold text-[#1b1b18] mt-0.5">{{ $tugasPraktikum->judul_tugas }}</h3>
                </div>
                <a href="{{ route('asprak.tugas.index', ['kelas' => $tugasPraktikum->id_kelas]) }}"
                   class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline shrink-0">
                    &larr; Kembali ke Daftar Tugas
                </a>
            </div>

            <form method="POST" action="{{ route('asprak.tugas.update', $tugasPraktikum) }}" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block font-medium text-[#1b1b18] mb-1">Judul Tugas *</label>
                        <input type="text" name="judul_tugas" value="{{ old('judul_tugas', $tugasPraktikum->judul_tugas) }}" required
                               class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>
                    <div>
                        <label class="block font-medium text-[#1b1b18] mb-1">Nilai Maksimal *</label>
                        <input type="number" step="0.01" name="nilai_maksimal"
                               value="{{ old('nilai_maksimal', $tugasPraktikum->nilai_maksimal) }}" min="1" max="100" required
                               class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium text-[#1b1b18] mb-1">Tenggat Waktu *</label>
                        <input type="datetime-local" name="tenggat_waktu"
                               value="{{ old('tenggat_waktu', $tugasPraktikum->tenggat_waktu?->format('Y-m-d\TH:i')) }}" required
                               class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-[#1b1b18] mb-1">Deskripsi Tugas</label>
                    <textarea name="deskripsi" rows="2"
                              class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">{{ old('deskripsi', $tugasPraktikum->deskripsi) }}</textarea>
                </div>

                <button type="submit" class="px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                    Perbarui Tugas
                </button>
            </form>
        </div>

        <!-- Tabel Koreksi Jawaban Praktikan -->
        @php $adaPengumpulan = $pesertaAktif->contains(fn ($p) => $p->pengumpulanTugas->isNotEmpty()); @endphp
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
            <form method="POST" action="{{ route('asprak.tugas.koreksi.store', $tugasPraktikum) }}">
                @csrf
                <div class="px-6 py-4 border-b border-[#e3e3e0] flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-semibold text-[#1b1b18]">Daftar Pengumpulan &amp; Koreksi Nilai</h3>
                        <p class="text-xs text-[#706f6c] mt-0.5">Nilai maksimal tugas: {{ number_format($tugasPraktikum->nilai_maksimal, 2) }}</p>
                    </div>

                    @if ($adaPengumpulan)
                        <button type="submit" class="px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                            Simpan Semua Nilai
                        </button>
                    @endif
                </div>

                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                            <th class="py-3 px-5 font-semibold">NIM &amp; Nama</th>
                            <th class="py-3 px-5 font-semibold">Waktu Kumpul &amp; File</th>
                            <th class="py-3 px-5 font-semibold">Nilai Mentah</th>
                            <th class="py-3 px-5 font-semibold">Catatan Koreksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e3e3e0]">
                        @forelse ($pesertaAktif as $peserta)
                            @php $kumpul = $peserta->pengumpulanTugas->first(); @endphp
                            <tr class="hover:bg-[#FDFDFC]">
                                <td class="py-3 px-5 whitespace-nowrap">
                                    <span class="font-semibold text-[#1b1b18] block">{{ $peserta->nim }}</span>
                                    <span class="text-[11px] text-[#706f6c]">{{ $peserta->mahasiswa->nama ?? '-' }}</span>
                                </td>
                                <td class="py-3 px-5 whitespace-nowrap">
                                    @if ($kumpul)
                                        <span class="text-[#1b1b18] block">{{ $kumpul->waktu_kumpul?->format('d M Y, H:i') }}</span>
                                        <a href="{{ asset('storage/' . $kumpul->file_jawaban) }}" target="_blank"
                                           class="text-[#1b1b18] underline text-[11px]">
                                            Unduh Jawaban
                                        </a>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[11px] bg-[#f4f4f1] text-[#706f6c] border border-[#e3e3e0]">
                                            Belum Mengumpulkan
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-5 whitespace-nowrap">
                                    @if ($kumpul)
                                        <input type="number" step="0.01" min="0" max="{{ $tugasPraktikum->nilai_maksimal }}"
                                               name="koreksi[{{ $kumpul->id_pengumpulan }}][nilai_mentah]"
                                               value="{{ old("koreksi.{$kumpul->id_pengumpulan}.nilai_mentah", $kumpul->nilai_mentah) }}"
                                               class="w-24 px-2.5 py-1 rounded-sm border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                                    @else
                                        <span class="text-[#706f6c]">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-5">
                                    @if ($kumpul)
                                        <input type="text"
                                               name="koreksi[{{ $kumpul->id_pengumpulan }}][catatan_koreksi]"
                                               value="{{ old("koreksi.{$kumpul->id_pengumpulan}.catatan_koreksi", $kumpul->catatan_koreksi) }}"
                                               placeholder="Catatan revisi atau masukan..."
                                               class="w-full min-w-44 px-2.5 py-1 rounded-sm border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                                    @else
                                        <span class="text-[#706f6c]">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-[#706f6c]">
                                    Belum ada praktikan aktif pada kelas ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </form>
        </div>
    </div>
@endsection