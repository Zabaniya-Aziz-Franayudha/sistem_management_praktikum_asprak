@extends('layouts.dosen')

@section('title', 'Evaluasi Kinerja Asprak')
@section('subtitle', 'Berikan penilaian kinerja Asisten Praktikum berdasarkan kriteria evaluasi laboratorium')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Input Evaluasi (1/3) -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit">
            <h3 class="text-sm font-semibold text-[#1b1b18] mb-1">Input Penilaian Asprak</h3>
            <p class="text-xs text-[#706f6c] mb-4">Pilih penugasan Asprak dan isi skor (0&ndash;100) pada setiap kriteria.</p>

            @if ($penugasanAspraks->isEmpty() || $kriterias->isEmpty())
                <div class="p-3.5 rounded-md bg-[#FDFDFC] border border-[#e3e3e0] text-xs text-[#706f6c]">
                    Pastikan sudah terdapat Asprak yang ditugaskan aktif dan master Kriteria Evaluasi sudah diisi Admin.
                </div>
            @else
                <form method="POST" action="{{ route('dosen.evaluasi-asprak.store') }}" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label class="block font-medium text-[#1b1b18] mb-1">Asprak &amp; Kelas *</label>
                        <select name="id_penugasan" required
                                class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            <option value="">-- Pilih Asprak --</option>
                            @foreach ($penugasanAspraks as $pa)
                                <option value="{{ $pa->id_penugasan }}">
                                    {{ $pa->mahasiswa->nama ?? $pa->nim }} ({{ $pa->kelasPraktikum->kode_mk }} - {{ $pa->kelasPraktikum->nama_kelas }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-3 border-t border-b border-[#e3e3e0] py-3">
                        @foreach ($kriterias as $kriteria)
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <label class="font-medium text-[#1b1b18]">{{ $kriteria->nama_kriteria }} *</label>
                                    <input type="number" name="skor[{{ $kriteria->id_kriteria }}]" min="0" max="100" value="85" required
                                           class="w-20 px-2 py-1 rounded-sm border border-[#e3e3e0] text-right">
                                </div>
                                <input type="text" name="komentar_kriteria[{{ $kriteria->id_kriteria }}]"
                                       placeholder="Catatan kriteria (opsional)..."
                                       class="w-full px-2.5 py-1 rounded-sm border border-[#e3e3e0] text-[11px]">
                            </div>
                        @endforeach
                    </div>

                    <div>
                        <label class="block font-medium text-[#1b1b18] mb-1">Komentar Umum</label>
                        <textarea name="komentar_umum" rows="2" placeholder="Evaluasi menyeluruh kinerja Asprak..."
                                  class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2 px-4 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                        Simpan Evaluasi Kinerja
                    </button>
                </form>
            @endif
        </div>

        <!-- Riwayat Evaluasi (2/3) -->
        <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto h-fit">
            <div class="px-6 py-4 border-b border-[#e3e3e0]">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Riwayat Penilaian Asprak</h3>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold">Asisten Praktikum</th>
                        <th class="py-3 px-5 font-semibold">Kelas</th>
                        <th class="py-3 px-5 font-semibold">Rata-Rata Skor</th>
                        <th class="py-3 px-5 font-semibold">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($riwayatEvaluasi as $ev)
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3.5 px-5">
                                <span class="font-semibold text-[#1b1b18] block">{{ $ev->mahasiswa->nama ?? $ev->nim }}</span>
                                <span class="text-[11px] text-[#706f6c]">{{ $ev->komentar_umum ?? 'Tanpa komentar umum' }}</span>
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                {{ $ev->kelasPraktikum->kode_mk ?? '-' }} &mdash; {{ $ev->kelasPraktikum->nama_kelas ?? '-' }}
                            </td>
                            <td class="py-3.5 px-5 font-bold text-[#1b1b18] whitespace-nowrap">
                                {{ number_format($ev->detailEvaluasi->avg('skor') ?? 0, 2) }}
                            </td>
                            <td class="py-3.5 px-5 text-[#706f6c] whitespace-nowrap">
                                {{ $ev->tanggal_evaluasi?->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-[#706f6c]">Belum ada evaluasi kinerja yang disimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection