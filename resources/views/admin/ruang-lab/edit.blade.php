@extends('layouts.admin')

@section('title', 'Edit Ruang Laboratorium')
@section('subtitle', 'Perbarui informasi ruangan laboratorium')

@section('content')
    <div class="max-w-xl bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
        @if ($errors->any())
            <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.ruang-lab.update', $ruangLab) }}" class="space-y-5 text-sm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kode_lab" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Kode Lab *</label>
                    <input type="text" id="kode_lab" name="kode_lab" value="{{ old('kode_lab', $ruangLab->kode_lab) }}" required
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] uppercase focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div>
                    <label for="kapasitas" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Kapasitas Praktikan *</label>
                    <input type="number" id="kapasitas" name="kapasitas" value="{{ old('kapasitas', $ruangLab->kapasitas) }}" min="1" max="500" required
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>
            </div>

            <div>
                <label for="nama_lab" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Nama Laboratorium *</label>
                <input type="text" id="nama_lab" name="nama_lab" value="{{ old('nama_lab', $ruangLab->nama_lab) }}" required
                       class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
            </div>

            <div>
                <label for="lokasi" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Lokasi / Gedung (Opsional)</label>
                <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $ruangLab->lokasi) }}"
                       class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.ruang-lab.index') }}" class="px-5 py-2 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection