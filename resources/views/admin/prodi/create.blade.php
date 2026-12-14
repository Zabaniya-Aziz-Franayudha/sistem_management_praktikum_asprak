@extends('layouts.admin')

@section('title', 'Tambah Program Studi')
@section('subtitle', 'Tambahkan data program studi baru ke sistem')

@section('content')
    <div class="max-w-xl bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
        @if ($errors->any())
            <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.prodi.store') }}" class="space-y-5 text-sm">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kode_prodi" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Kode Prodi *</label>
                    <input type="text" id="kode_prodi" name="kode_prodi" value="{{ old('kode_prodi') }}" required
                           placeholder="Contoh: PILKOM"
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] uppercase focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div>
                    <label for="jenjang" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Jenjang *</label>
                    <select id="jenjang" name="jenjang" required
                            class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        @foreach (['D3', 'D4', 'S1', 'S2', 'S3'] as $j)
                            <option value="{{ $j }}" {{ old('jenjang', 'S1') === $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="nama_prodi" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Nama Program Studi *</label>
                <input type="text" id="nama_prodi" name="nama_prodi" value="{{ old('nama_prodi') }}" required
                       placeholder="Contoh: Pendidikan Ilmu Komputer"
                       class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                    Simpan Prodi
                </button>
                <a href="{{ route('admin.prodi.index') }}" class="px-5 py-2 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection