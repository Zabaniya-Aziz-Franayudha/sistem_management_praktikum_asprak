@extends('layouts.admin')

@section('title', 'Honorarium Asisten Praktikum')
@section('subtitle', 'Hitung honorarium otomatis dari presensi mengajar tervalidasi dan kelola pencairan transfer')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Generate Honorarium (1/3) -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit">
            <h3 class="text-sm font-semibold text-[#1b1b18] mb-1">Kalkulasi Honorarium Bulanan</h3>
            <p class="text-xs text-[#706f6c] mb-4">Menghitung otomatis jumlah sesi berstatus <strong>Disetujui</strong> pada presensi Asprak.</p>

            <form method="POST" action="{{ route('admin.honorarium.generate') }}" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-medium text-[#1b1b18] mb-1">Tahun Akademik *</label>
                    <select name="id_tahun_akademik" required
                            class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        @foreach ($tahunAkademiks as $ta)
                            <option value="{{ $ta->id_tahun_akademik }}" {{ $ta->status_aktif ? 'selected' : '' }}>
                                {{ $ta->tahun }} ({{ $ta->semester }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-medium text-[#1b1b18] mb-1">Bulan *</label>
                        <select name="bulan" required
                                class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ (int) old('bulan', now()->month) === $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::createFromDate(2026, $m, 1)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block font-medium text-[#1b1b18] mb-1">Tahun *</label>
                        <input type="number" name="tahun" value="{{ old('tahun', now()->year) }}" required
                               class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-[#1b1b18] mb-1">Tarif per Sesi Pertemuan (Rp) *</label>
                    <input type="number" name="tarif_per_sesi" value="{{ old('tarif_per_sesi', 50000) }}" min="0" step="1000" required
                           class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <button type="submit" class="w-full py-2 px-4 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                    Generate / Hitung Ulang Honor
                </button>
            </form>
        </div>

        <!-- Tabel Rekap Honorarium (2/3) -->
        <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto h-fit">
            <div class="px-6 py-4 border-b border-[#e3e3e0] flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Daftar Pencairan Honorarium</h3>

                <form method="GET" action="{{ route('admin.honorarium.index') }}" class="flex items-center gap-2 text-xs">
                    <select name="status" onchange="this.form.submit()"
                            class="px-3 py-1.5 rounded-md border border-[#e3e3e0] bg-white">
                        <option value="">Semua Status</option>
                        <option value="Draft" {{ request('status') === 'Draft' ? 'selected' : '' }}>Draft</option>
                        <option value="Diajukan" {{ request('status') === 'Diajukan' ? 'selected' : '' }}>Diajukan</option>
                        <option value="Dicairkan" {{ request('status') === 'Dicairkan' ? 'selected' : '' }}>Dicairkan</option>
                    </select>
                </form>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold">Asprak &amp; Rekening</th>
                        <th class="py-3 px-5 font-semibold">Periode</th>
                        <th class="py-3 px-5 font-semibold">Sesi &amp; Total</th>
                        <th class="py-3 px-5 font-semibold text-right">Status / Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($honorariums as $h)
                        @php
                            $namaBulan = \Carbon\Carbon::createFromDate($h->tahun, $h->bulan, 1)->translatedFormat('M Y');
                        @endphp
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3.5 px-5">
                                <span class="font-semibold text-[#1b1b18] block">{{ $h->mahasiswa->nama ?? $h->nim }}</span>
                                <span class="text-[11px] text-[#706f6c]">
                                    @if ($h->mahasiswa?->no_rekening)
                                        {{ $h->mahasiswa->nama_bank }} &bull; {{ $h->mahasiswa->no_rekening }} (a.n. {{ $h->mahasiswa->nama }})
                                    @else
                                        <span class="text-amber-700">Rekening belum diisi Asprak</span>
                                    @endif
                                </span>
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap text-[#1b1b18]">{{ $namaBulan }}</td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="font-bold text-[#1b1b18] block">Rp {{ number_format($h->total_honor, 0, ',', '.') }}</span>
                                <span class="text-[11px] text-[#706f6c]">{{ $h->total_pertemuan }} Sesi &times; Rp {{ number_format($h->tarif_per_sesi, 0, ',', '.') }}</span>
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-1.5">
                                @if ($h->status_pencairan !== 'Dicairkan')
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-800 border border-amber-200 mr-1">
                                        {{ $h->status_pencairan }}
                                    </span>
                                    <form method="POST" action="{{ route('admin.honorarium.cairkan', $h) }}" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 rounded-sm bg-emerald-600 hover:bg-emerald-700 text-white font-medium cursor-pointer">
                                            Tandai Cair
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.honorarium.destroy', $h) }}" class="inline-block"
                                          onsubmit="return confirm('Hapus tagihan honorarium ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1 rounded-sm border border-red-200 text-red-600 hover:bg-red-50 cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Dicairkan
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-[#706f6c]">Belum ada data honorarium Asprak.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($honorariums->hasPages())
                <div class="px-5 py-3 border-t border-[#e3e3e0]">
                    {{ $honorariums->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection