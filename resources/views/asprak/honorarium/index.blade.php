@extends('layouts.asprak')

@section('title', 'Honorarium & Rekening')
@section('subtitle', 'Kelola rekening pencairan honorarium dan pantau rincian insentif mengajar bulanan')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Ringkasan Honor -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-5">
            <span class="text-xs text-[#706f6c] block">Total Honor Sudah Cair</span>
            <span class="text-2xl font-bold text-[#1b1b18] mt-1 block">
                Rp {{ number_format($totalDiterima, 0, ',', '.') }}
            </span>
        </div>

        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-5">
            <span class="text-xs text-[#706f6c] block">Menunggu Pencairan</span>
            <span class="text-2xl font-bold text-[#1b1b18] mt-1 block">
                Rp {{ number_format($totalMenunggu, 0, ',', '.') }}
            </span>
        </div>

        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-5">
            <span class="text-xs text-[#706f6c] block">Total Sesi Mengajar Valid</span>
            <span class="text-2xl font-bold text-[#1b1b18] mt-1 block">{{ $sesiValidTotal }} Sesi</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Rekening Pencairan (1/3) -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit">
            <h3 class="text-sm font-semibold text-[#1b1b18] mb-1">Rekening Pencairan</h3>
            <p class="text-xs text-[#706f6c] mb-4">Pastikan nomor rekening aktif dan atas nama Anda sendiri.</p>

            <form method="POST" action="{{ route('asprak.honorarium.rekening.update') }}" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama_bank" class="block font-medium text-[#1b1b18] mb-1">Nama Bank *</label>
                    <input type="text" id="nama_bank" name="nama_bank"
                           value="{{ old('nama_bank', $mahasiswa->nama_bank ?? '') }}" required
                           placeholder="Contoh: BNI / BRI / Mandiri / BCA"
                           class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div>
                    <label for="nomor_rekening" class="block font-medium text-[#1b1b18] mb-1">Nomor Rekening *</label>
                    <input type="text" id="nomor_rekening" name="nomor_rekening"
                           value="{{ old('nomor_rekening', $mahasiswa->nomor_rekening ?? '') }}" required
                           placeholder="Masukkan nomor rekening..."
                           class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div>
                    <label for="atas_nama_rekening" class="block font-medium text-[#1b1b18] mb-1">Atas Nama Pemilik Rekening *</label>
                    <input type="text" id="atas_nama_rekening" name="atas_nama_rekening"
                           value="{{ old('atas_nama_rekening', $mahasiswa->atas_nama_rekening ?? $mahasiswa->nama) }}" required
                           class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <button type="submit" class="w-full py-2 px-4 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                    Simpan Rekening
                </button>
            </form>
        </div>

        <!-- Tabel Rincian Honorarium (2/3) -->
        <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto h-fit">
            <div class="px-6 py-4 border-b border-[#e3e3e0]">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Rincian Honorarium Bulanan</h3>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold">Periode</th>
                        <th class="py-3 px-5 font-semibold">Sesi</th>
                        <th class="py-3 px-5 font-semibold">Tarif / Sesi</th>
                        <th class="py-3 px-5 font-semibold">Total Honor</th>
                        <th class="py-3 px-5 font-semibold text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($riwayatHonor as $honor)
                        @php
                            $namaBulan = \Carbon\Carbon::createFromDate($honor->tahun, $honor->bulan, 1)->translatedFormat('F Y');
                        @endphp
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="font-semibold text-[#1b1b18] block">{{ $namaBulan }}</span>
                                <span class="text-[11px] text-[#706f6c]">
                                    {{ $honor->tahunAkademik ? "{$honor->tahunAkademik->tahun} ({$honor->tahunAkademik->semester})" : '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 font-medium text-[#1b1b18] whitespace-nowrap">
                                {{ $honor->total_pertemuan }} Sesi
                            </td>
                            <td class="py-3.5 px-5 text-[#706f6c] whitespace-nowrap">
                                Rp {{ number_format($honor->tarif_per_sesi, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-5 font-semibold text-[#1b1b18] whitespace-nowrap">
                                Rp {{ number_format($honor->total_honor, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium
                                    {{ $honor->status_pencairan === 'Sudah Cair' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                    {{ $honor->status_pencairan }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[#706f6c]">
                                Belum ada catatan pencairan honorarium untuk akun Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($riwayatHonor->hasPages())
                <div class="px-5 py-3 border-t border-[#e3e3e0]">
                    {{ $riwayatHonor->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection