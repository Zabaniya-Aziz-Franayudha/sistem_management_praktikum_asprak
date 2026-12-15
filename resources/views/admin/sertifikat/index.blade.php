@extends('layouts.admin')

@section('title', 'Penerbitan Sertifikat Asprak')
@section('subtitle', 'Terbitkan dan unggah berkas PDF sertifikat resmi Asisten Praktikum')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Terbitkan Sertifikat (1/3) -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit">
            <h3 class="text-sm font-semibold text-[#1b1b18] mb-1">Terbitkan Sertifikat Baru</h3>
            <p class="text-xs text-[#706f6c] mb-4">Unggah file PDF sertifikat yang telah ditandatangani.</p>

            <form method="POST" action="{{ route('admin.sertifikat.store') }}" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-medium text-[#1b1b18] mb-1">Asisten Praktikum *</label>
                    <select name="nim" required
                            class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        <option value="">-- Pilih Asprak --</option>
                        @foreach ($aspraks as $a)
                            <option value="{{ $a->nim }}" {{ old('nim') === $a->nim ? 'selected' : '' }}>
                                {{ $a->nim }} &mdash; {{ $a->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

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

                <div>
                    <label class="block font-medium text-[#1b1b18] mb-1">Nomor Sertifikat *</label>
                    <input type="text" name="nomor_sertifikat" value="{{ old('nomor_sertifikat') }}" required
                           placeholder="Contoh: 042/UN40.F4/SP-ASPRAK/2026"
                           class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-medium text-[#1b1b18] mb-1">Tanggal Terbit *</label>
                        <input type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', now()->toDateString()) }}" required
                               class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>

                    <div>
                        <label class="block font-medium text-[#1b1b18] mb-1">Predikat Kinerja *</label>
                        <select name="predikat_kinerja" required
                                class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            <option value="Sangat Baik">Sangat Baik</option>
                            <option value="Baik" selected>Baik</option>
                            <option value="Cukup">Cukup</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-[#1b1b18] mb-1">File Sertifikat (PDF, maks 4MB) *</label>
                    <input type="file" name="file_sertifikat" accept=".pdf" required
                           class="w-full px-3 py-1.5 rounded-md border border-[#e3e3e0] bg-[#FDFDFC]">
                </div>

                <button type="submit" class="w-full py-2 px-4 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                    Terbitkan Sertifikat
                </button>
            </form>
        </div>

        <!-- Daftar Sertifikat Terbit (2/3) -->
        <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto h-fit">
            <div class="px-6 py-4 border-b border-[#e3e3e0]">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Daftar Sertifikat Diterbitkan</h3>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold">Nomor &amp; Penerima</th>
                        <th class="py-3 px-5 font-semibold">Periode &amp; Predikat</th>
                        <th class="py-3 px-5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($sertifikats as $s)
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3.5 px-5">
                                <span class="font-semibold text-[#1b1b18] block">{{ $s->nomor_sertifikat }}</span>
                                <span class="text-[11px] text-[#706f6c]">{{ $s->mahasiswa->nama ?? $s->nim }} ({{ $s->nim }})</span>
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="text-[#1b1b18] block">
                                    {{ $s->tahunAkademik ? "{$s->tahunAkademik->tahun} ({$s->tahunAkademik->semester})" : '-' }}
                                </span>
                                <span class="text-[11px] text-[#706f6c]">
                                    Predikat: <strong>{{ $s->predikat_kinerja }}</strong> &bull; {{ $s->tanggal_terbit?->format('d M Y') }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ asset('storage/' . $s->file_sertifikat) }}" target="_blank"
                                   class="inline-block px-2.5 py-1 rounded-sm bg-[#1b1b18] text-white font-medium">
                                    PDF
                                </a>
                                <form method="POST" action="{{ route('admin.sertifikat.destroy', $s) }}" class="inline-block"
                                      onsubmit="return confirm('Hapus sertifikat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-sm border border-red-200 text-red-600 hover:bg-red-50 cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-[#706f6c]">Belum ada sertifikat yang diterbitkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($sertifikats->hasPages())
                <div class="px-5 py-3 border-t border-[#e3e3e0]">
                    {{ $sertifikats->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection