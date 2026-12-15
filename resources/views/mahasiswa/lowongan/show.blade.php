@extends('layouts.mahasiswa')

@section('title', 'Detail Lowongan Asprak')
@section('subtitle', 'Verifikasi persyaratan nilai prasyarat dan unggah berkas pendaftaran')

@section('content')
    @if ($errors->any())
        <div class="max-w-3xl mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="max-w-3xl space-y-6">
        <!-- Informasi Lowongan -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#e3e3e0]">
                <div>
                    <span class="text-xs font-semibold text-[#706f6c]">
                        {{ $lowonganAsprak->kode_mk }} &bull; {{ $lowonganAsprak->mataKuliah->programStudi->nama_prodi ?? '' }}
                    </span>
                    <h2 class="text-lg font-semibold text-[#1b1b18] mt-0.5">
                        {{ $lowonganAsprak->mataKuliah->nama_mk }}
                    </h2>
                </div>
                <a href="{{ route('mahasiswa.lowongan.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline">
                    &larr; Kembali ke Daftar Lowongan
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 text-xs">
                <div>
                    <span class="text-[#706f6c] block">Periode Akademik</span>
                    <span class="font-semibold text-[#1b1b18]">
                        {{ $lowonganAsprak->tahunAkademik->tahun }} ({{ $lowonganAsprak->tahunAkademik->semester }})
                    </span>
                </div>
                <div>
                    <span class="text-[#706f6c] block">Kuota Asprak</span>
                    <span class="font-semibold text-[#1b1b18]">{{ $lowonganAsprak->kuota }} Orang</span>
                </div>
                <div>
                    <span class="text-[#706f6c] block">Periode Pendaftaran</span>
                    <span class="font-semibold text-[#1b1b18]">
                        {{ $lowonganAsprak->tanggal_buka->format('d M Y') }} &ndash; {{ $lowonganAsprak->tanggal_tutup->format('d M Y') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Pengecekan Mata Kuliah Prasyarat -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-semibold text-[#1b1b18]">Verifikasi Nilai Prasyarat</h3>
                    <p class="text-xs text-[#706f6c] mt-0.5">Diambil otomatis dari riwayat nilai yang telah Anda simpan.</p>
                </div>
                <a href="{{ route('mahasiswa.riwayat-nilai.index') }}" class="px-3 py-1.5 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium">
                    Kelola Nilai Saya
                </a>
            </div>

            @if (empty($evaluasi['detail']))
                <p class="text-xs text-emerald-700 bg-emerald-50 border border-emerald-200 px-4 py-3 rounded-md">
                    Mata kuliah ini tidak mensyaratkan nilai prasyarat khusus. Anda dapat langsung mendaftar.
                </p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-[#e3e3e0] text-[#706f6c] uppercase tracking-wider text-[11px]">
                                <th class="py-2.5 px-3 font-semibold">Mata Kuliah Prasyarat</th>
                                <th class="py-2.5 px-3 font-semibold">Syarat Min</th>
                                <th class="py-2.5 px-3 font-semibold">Nilai Anda</th>
                                <th class="py-2.5 px-3 font-semibold text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#e3e3e0]">
                            @foreach ($evaluasi['detail'] as $syarat)
                                <tr>
                                    <td class="py-3 px-3 font-medium text-[#1b1b18]">
                                        {{ $syarat['kode_mk'] }} &mdash; {{ $syarat['nama_mk'] }}
                                    </td>
                                    <td class="py-3 px-3 font-semibold text-[#1b1b18]">{{ $syarat['nilai_minimum'] }}</td>
                                    <td class="py-3 px-3 font-semibold">{{ $syarat['nilai_mhs'] ?? 'Belum ada data' }}</td>
                                    <td class="py-3 px-3 text-right">
                                        @if ($syarat['lulus'])
                                            <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 font-medium">
                                                Memenuhi
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded bg-red-50 text-red-700 border border-red-200 font-medium">
                                                Tidak Memenuhi
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Form Pengajuan Lamaran -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
            <h3 class="text-sm font-semibold text-[#1b1b18] mb-1">Formulir Berkas Lamaran</h3>
            <p class="text-xs text-[#706f6c] mb-5">Unggah Curriculum Vitae (CV) dan Transkrip Nilai terbaru dalam format PDF (maks. 2 MB per file).</p>

            @if ($lamaranSaya)
                <div class="px-4 py-4 rounded-md bg-blue-50 border border-blue-200 text-blue-800 text-xs space-y-2">
                    <p class="font-semibold">Anda sudah mengirimkan lamaran pada {{ $lamaranSaya->tanggal_lamar->format('d M Y') }}.</p>
                    <p>Status Seleksi Saat Ini: <strong>{{ $lamaranSaya->status_seleksi }}</strong></p>
                    <div class="pt-1 flex gap-4">
                        <a href="{{ asset('storage/' . $lamaranSaya->file_cv) }}" target="_blank" class="underline font-medium">Lihat Berkas CV</a>
                        <a href="{{ asset('storage/' . $lamaranSaya->file_transkrip) }}" target="_blank" class="underline font-medium">Lihat Berkas Transkrip</a>
                    </div>
                </div>
            @elseif (! $masihBuka)
                <div class="px-4 py-3 rounded-md bg-amber-50 border border-amber-200 text-amber-800 text-xs">
                    Periode pendaftaran untuk lowongan ini sedang tidak aktif.
                </div>
            @elseif (! $evaluasi['memenuhi'])
                <div class="px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs">
                    Tombol kirim lamaran dinonaktifkan karena nilai prasyarat Anda belum memenuhi syarat minimum. Silakan perbarui data di menu <strong>Riwayat Nilai Prasyarat</strong> jika sudah menempuhnya.
                </div>
            @else
                <form method="POST" action="{{ route('mahasiswa.lowongan.lamar', $lowonganAsprak) }}" enctype="multipart/form-data" class="space-y-4 text-sm">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="file_cv" class="block text-xs font-medium text-[#1b1b18] mb-1.5">File CV (PDF, Maks 2MB) *</label>
                            <input type="file" id="file_cv" name="file_cv" accept=".pdf" required
                                   class="w-full px-3 py-2 text-xs rounded-md border border-[#e3e3e0] bg-[#FDFDFC]">
                        </div>

                        <div>
                            <label for="file_transkrip" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Transkrip Nilai (PDF, Maks 2MB) *</label>
                            <input type="file" id="file_transkrip" name="file_transkrip" accept=".pdf" required
                                   class="w-full px-3 py-2 text-xs rounded-md border border-[#e3e3e0] bg-[#FDFDFC]">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="px-5 py-2.5 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                            Kirim Lamaran Asprak
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection