@extends('layouts.admin')

@section('title', 'Tambah Mata Kuliah')
@section('subtitle', 'Tambahkan mata kuliah praktikum baru')

@section('content')
    <div class="max-w-xl bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
        @if ($errors->any())
            <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.mata-kuliah.store') }}" class="space-y-5 text-sm">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kode_mk" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Kode Mata Kuliah *</label>
                    <input type="text" id="kode_mk" name="kode_mk" value="{{ old('kode_mk') }}" required
                           placeholder="Contoh: IK201"
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] uppercase focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div>
                    <label for="kode_prodi" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Program Studi *</label>
                    <select id="kode_prodi" name="kode_prodi" required
                            class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        <option value="">-- Pilih Prodi --</option>
                        @foreach ($prodis as $prodi)
                            <option value="{{ $prodi->kode_prodi }}" {{ old('kode_prodi') === $prodi->kode_prodi ? 'selected' : '' }}>
                                {{ $prodi->kode_prodi }} - {{ $prodi->nama_prodi }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="nama_mk" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Nama Mata Kuliah *</label>
                <input type="text" id="nama_mk" name="nama_mk" value="{{ old('nama_mk') }}" required
                       placeholder="Contoh: Sistem Basis Data"
                       class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="sks" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Bobot SKS *</label>
                    <input type="number" id="sks" name="sks" value="{{ old('sks', 3) }}" min="1" max="6" required
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div>
                    <label for="semester_paket" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Semester Paket *</label>
                    <select id="semester_paket" name="semester_paket" required
                            class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        @for ($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" {{ (int) old('semester_paket', 3) === $i ? 'selected' : '' }}>
                                Semester {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                    Simpan Mata Kuliah
                </button>
                <a href="{{ route('admin.mata-kuliah.index') }}" class="px-5 py-2 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection