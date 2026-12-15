@extends('layouts.dosen')

@section('title', 'Bobot & Finalisasi Nilai Akhir')
@section('subtitle', 'Atur komponen persentase bobot penilaian per kelas dan finalisasi nilai akhir praktikan')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Pilih Kelas -->
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('dosen.bobot-nilai.index') }}" class="flex items-center gap-2">
            <label class="text-xs font-medium text-[#1b1b18]">Pilih Kelas:</label>
            <select name="kelas" onchange="this.form.submit()"
                    class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                @forelse ($kelasKoordinator as $k)
                    <option value="{{ $k->id_kelas }}" {{ $kelasTerpilih?->id_kelas === $k->id_kelas ? 'selected' : '' }}>
                        {{ $k->kode_mk }} - {{ $k->nama_kelas }} ({{ $k->mataKuliah->nama_mk ?? '' }})
                    </option>
                @empty
                    <option value="">Belum ada kelas koordinasi</option>
                @endforelse
            </select>
        </form>

        @if ($kelasTerpilih)
            <form method="POST" action="{{ route('dosen.bobot-nilai.finalisasi', $kelasTerpilih) }}">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                    Hitung &amp; Finalisasi Nilai Akhir
                </button>
            </form>
        @endif
    </div>

    @if ($kelasTerpilih)
        @php $totalBobot = $bobots->sum('persentase_bobot'); @endphp
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Pengaturan Komponen Bobot (1/3) -->
            <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit space-y-5">
                <div>
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-[#1b1b18]">Komponen Bobot</h3>
                        <span class="text-xs font-semibold {{ round($totalBobot, 2) === 100.00 ? 'text-emerald-700' : 'text-amber-700' }}">
                            Total: {{ number_format($totalBobot, 0) }}% / 100%
                        </span>
                    </div>
                    <p class="text-xs text-[#706f6c] mt-0.5">Contoh: Kehadiran (30%) dan Tugas Praktikum (70%).</p>
                </div>

                <form method="POST" action="{{ route('dosen.bobot-nilai.store', $kelasTerpilih) }}" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-medium text-[#1b1b18] mb-1">Nama Komponen *</label>
                        <input type="text" name="nama_komponen" required placeholder="Contoh: Tugas Praktikum"
                               class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>
                    <div>
                        <label class="block font-medium text-[#1b1b18] mb-1">Persentase (%) *</label>
                        <input type="number" step="0.01" min="1" max="100" name="persentase_bobot" required placeholder="70"
                               class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>
                    <button type="submit" class="w-full py-2 px-4 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                        + Tambah Komponen
                    </button>
                </form>

                <div class="divide-y divide-[#e3e3e0] border-t border-[#e3e3e0] pt-2 text-xs">
                    @forelse ($bobots as $b)
                        <div class="py-2.5 flex items-center justify-between gap-2">
                            <div>
                                <span class="font-medium text-[#1b1b18]">{{ $b->nama_komponen }}</span>
                                <span class="text-[#706f6c] ml-1">({{ number_format($b->persentase_bobot, 0) }}%)</span>
                            </div>
                            <form method="POST" action="{{ route('dosen.bobot-nilai.destroy', $b) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <p class="py-3 text-[#706f6c]">Belum ada komponen bobot khusus (default 30% Hadir, 70% Tugas).</p>
                    @endforelse
                </div>
            </div>

            <!-- Rekap Nilai Akhir Praktikan (2/3) -->
            <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto h-fit">
                <div class="px-6 py-4 border-b border-[#e3e3e0]">
                    <h3 class="text-sm font-semibold text-[#1b1b18]">Daftar Nilai Akhir Praktikan</h3>
                </div>

                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                            <th class="py-3 px-5 font-semibold">NIM</th>
                            <th class="py-3 px-5 font-semibold">Nama Praktikan</th>
                            <th class="py-3 px-5 font-semibold">Nilai Angka</th>
                            <th class="py-3 px-5 font-semibold">Huruf</th>
                            <th class="py-3 px-5 font-semibold">Status Kelulusan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e3e3e0]">
                        @forelse ($pesertas as $p)
                            @php $na = $p->nilaiAkhir; @endphp
                            <tr class="hover:bg-[#FDFDFC]">
                                <td class="py-3 px-5 font-semibold text-[#1b1b18]">{{ $p->nim }}</td>
                                <td class="py-3 px-5 text-[#1b1b18]">{{ $p->mahasiswa->nama ?? '-' }}</td>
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
                                        <span class="text-[#706f6c]">Belum Difinalisasi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-[#706f6c]">Belum ada praktikan aktif di kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection