@extends('layouts.admin')

@section('title', 'Tambah Kelas Praktikum')
@section('subtitle', 'Buat kelas praktikum baru beserta jadwal shift dan ruang laboratorium')

@section('content')
    <div class="max-w-2xl bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
        @if ($errors->any())
            <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.kelas-praktikum.store') }}" class="space-y-5 text-sm">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="id_tahun_akademik" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Tahun Akademik *</label>
                    <select id="id_tahun_akademik" name="id_tahun_akademik" required
                            class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        @foreach ($tahunAkademiks as $ta)
                            <option value="{{ $ta->id_tahun_akademik }}"
                                    {{ (string) old('id_tahun_akademik', $tahunAktif?->id_tahun_akademik) === (string) $ta->id_tahun_akademik ? 'selected' : '' }}>
                                {{ $ta->tahun }} - {{ $ta->semester }} {{ $ta->status_aktif ? '(Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="kode_mk" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Mata Kuliah *</label>
                    <select id="kode_mk" name="kode_mk" required
                            class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach ($mataKuliahs as $mk)
                            <option value="{{ $mk->kode_mk }}" {{ old('kode_mk') === $mk->kode_mk ? 'selected' : '' }}>
                                {{ $mk->kode_mk }} - {{ $mk->nama_mk }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nama_kelas" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Nama Kelas / Shift *</label>
                    <input type="text" id="nama_kelas" name="nama_kelas" value="{{ old('nama_kelas') }}" required
                           placeholder="Contoh: Kelas A - Shift 1"
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div>
                    <label for="nip" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Dosen Koordinator *</label>
                    <select id="nip" name="nip" required
                            class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        <option value="">-- Pilih Dosen --</option>
                        @foreach ($dosens as $dosen)
                            <option value="{{ $dosen->nip }}" {{ old('nip') === $dosen->nip ? 'selected' : '' }}>
                                {{ $dosen->nama_dosen }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kode_lab" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Ruang Laboratorium *</label>
                    <select id="kode_lab" name="kode_lab" required
                            class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        <option value="">-- Pilih Lab --</option>
                        @foreach ($ruangLabs as $lab)
                            <option value="{{ $lab->kode_lab }}" {{ old('kode_lab') === $lab->kode_lab ? 'selected' : '' }}>
                                {{ $lab->kode_lab }} - {{ $lab->nama_lab }} (Kap: {{ $lab->kapasitas }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="kuota_kelas" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Kuota Praktikan *</label>
                    <input type="number" id="kuota_kelas" name="kuota_kelas" value="{{ old('kuota_kelas', 35) }}" min="1" max="200" required
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="hari" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Hari Pelaksanaan *</label>
                    <select id="hari" name="hari" required
                            class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        @foreach ($hariList as $h)
                            <option value="{{ $h }}" {{ old('hari') === $h ? 'selected' : '' }}>{{ $h }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="jam_mulai" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Jam Mulai *</label>
                    <input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai', '08:00') }}" required
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div>
                    <label for="jam_selesai" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Jam Selesai *</label>
                    <input type="time" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', '10:30') }}" required
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                    Simpan Kelas &amp; Lanjut Pilih Asprak
                </button>
                <a href="{{ route('admin.kelas-praktikum.index') }}" class="px-5 py-2 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection