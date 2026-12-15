@extends('layouts.admin')

@section('title', 'Edit Lowongan Asprak')
@section('subtitle', 'Perbarui kuota, jadwal pendaftaran, atau status lowongan')

@section('content')
    <div class="max-w-2xl bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
        @if ($errors->any())
            <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.lowongan-asprak.update', $lowonganAsprak) }}" class="space-y-5 text-sm">
            @csrf
            @method('PUT')

            <div>
                <label for="id_tahun_akademik" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Tahun Akademik *</label>
                <select id="id_tahun_akademik" name="id_tahun_akademik" required
                        class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                    @foreach ($tahunAkademiks as $ta)
                        <option value="{{ $ta->id_tahun_akademik }}"
                                {{ (string) old('id_tahun_akademik', $lowonganAsprak->id_tahun_akademik) === (string) $ta->id_tahun_akademik ? 'selected' : '' }}>
                            {{ $ta->tahun }} - {{ $ta->semester }} {{ $ta->status_aktif ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="kode_mk" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Mata Kuliah Praktikum *</label>
                <select id="kode_mk" name="kode_mk" required
                        class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                    @foreach ($mataKuliahs as $mk)
                        <option value="{{ $mk->kode_mk }}" {{ old('kode_mk', $lowonganAsprak->kode_mk) === $mk->kode_mk ? 'selected' : '' }}>
                            {{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->kode_prodi }}, Smt {{ $mk->semester_paket }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kuota" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Kuota Kebutuhan Asprak *</label>
                    <input type="number" id="kuota" name="kuota" value="{{ old('kuota', $lowonganAsprak->kuota) }}" min="1" max="100" required
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div>
                    <label for="status_lowongan" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Status Publikasi *</label>
                    <select id="status_lowongan" name="status_lowongan" required
                            class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        @foreach (['Draft' => 'Draft', 'Dibuka' => 'Dibuka', 'Ditutup' => 'Ditutup'] as $val => $label)
                            <option value="{{ $val }}" {{ old('status_lowongan', $lowonganAsprak->status_lowongan) === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tanggal_buka" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Tanggal Buka Pendaftaran *</label>
                    <input type="date" id="tanggal_buka" name="tanggal_buka"
                           value="{{ old('tanggal_buka', $lowonganAsprak->tanggal_buka?->format('Y-m-d')) }}" required
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div>
                    <label for="tanggal_tutup" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Tanggal Tutup Pendaftaran *</label>
                    <input type="date" id="tanggal_tutup" name="tanggal_tutup"
                           value="{{ old('tanggal_tutup', $lowonganAsprak->tanggal_tutup?->format('Y-m-d')) }}" required
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.lowongan-asprak.index') }}" class="px-5 py-2 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection