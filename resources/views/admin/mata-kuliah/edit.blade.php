@extends('layouts.admin')

@section('title', 'Edit Mata Kuliah')
@section('subtitle', 'Perbarui informasi mata kuliah dan kelola syarat nilai prasyarat')

@section('content')
    @if ($errors->any())
        <div class="max-w-3xl mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="max-w-3xl space-y-6">
        <!-- Card 1: Edit Data Mata Kuliah -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
            <h3 class="text-sm font-semibold text-[#1b1b18] mb-4">Informasi Mata Kuliah</h3>

            <form method="POST" action="{{ route('admin.mata-kuliah.update', $mataKuliah) }}" class="space-y-5 text-sm">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="kode_mk" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Kode Mata Kuliah *</label>
                        <input type="text" id="kode_mk" name="kode_mk" value="{{ old('kode_mk', $mataKuliah->kode_mk) }}" required
                               class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] uppercase focus:outline-none focus:border-[#1b1b18]">
                    </div>

                    <div>
                        <label for="kode_prodi" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Program Studi *</label>
                        <select id="kode_prodi" name="kode_prodi" required
                                class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            @foreach ($prodis as $prodi)
                                <option value="{{ $prodi->kode_prodi }}" {{ old('kode_prodi', $mataKuliah->kode_prodi) === $prodi->kode_prodi ? 'selected' : '' }}>
                                    {{ $prodi->kode_prodi }} - {{ $prodi->nama_prodi }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="nama_mk" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Nama Mata Kuliah *</label>
                    <input type="text" id="nama_mk" name="nama_mk" value="{{ old('nama_mk', $mataKuliah->nama_mk) }}" required
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="sks" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Bobot SKS *</label>
                        <input type="number" id="sks" name="sks" value="{{ old('sks', $mataKuliah->sks) }}" min="1" max="6" required
                               class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>

                    <div>
                        <label for="semester_paket" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Semester Paket *</label>
                        <select id="semester_paket" name="semester_paket" required
                                class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            @for ($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}" {{ (int) old('semester_paket', $mataKuliah->semester_paket) === $i ? 'selected' : '' }}>
                                    Semester {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <button type="submit" class="px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.mata-kuliah.index') }}" class="px-5 py-2 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium">
                        Kembali ke Daftar
                    </a>
                </div>
            </form>
        </div>

        <!-- Card 2: Prasyarat Mata Kuliah -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
            <div class="mb-5">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Prasyarat Mata Kuliah (Syarat Pendaftaran Asprak)</h3>
                <p class="text-xs text-[#706f6c] mt-0.5">
                    Tentukan mata kuliah yang wajib sudah ditempuh mahasiswa beserta nilai huruf minimumnya.
                </p>
            </div>

            <!-- Form Tambah Prasyarat -->
            <form method="POST" action="{{ route('admin.mata-kuliah.prasyarat.store', $mataKuliah) }}"
                  class="grid grid-cols-1 sm:grid-cols-12 gap-3 pb-6 mb-6 border-b border-[#e3e3e0]">
                @csrf
                <div class="sm:col-span-5">
                    <label class="block text-[11px] font-medium text-[#706f6c] mb-1">Mata Kuliah Prasyarat *</label>
                    <select name="kode_mk_prasyarat" required
                            class="w-full px-3 py-2 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        <option value="">-- Pilih MK Prasyarat --</option>
                        @foreach ($kandidatPrasyarat as $kandidat)
                            <option value="{{ $kandidat->kode_mk }}">
                                {{ $kandidat->kode_mk }} - {{ $kandidat->nama_mk }} (Smt {{ $kandidat->semester_paket }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-medium text-[#706f6c] mb-1">Nilai Min *</label>
                    <select name="nilai_minimum" required
                            class="w-full px-3 py-2 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        @foreach (['A', 'AB', 'B', 'BC', 'C', 'D'] as $grade)
                            <option value="{{ $grade }}" {{ $grade === 'B' ? 'selected' : '' }}>{{ $grade }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label class="block text-[11px] font-medium text-[#706f6c] mb-1">Keterangan (Opsional)</label>
                    <input type="text" name="keterangan" placeholder="Contoh: Wajib lulus praktikum"
                           class="w-full px-3 py-2 text-xs rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div class="sm:col-span-2 flex items-end">
                    <button type="submit" class="w-full py-2 px-3 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                        + Tambah
                    </button>
                </div>
            </form>

            <!-- Daftar Prasyarat Aktif -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-[#e3e3e0] text-[#706f6c] uppercase tracking-wider text-[11px]">
                            <th class="py-2.5 px-3 font-semibold">Kode MK</th>
                            <th class="py-2.5 px-3 font-semibold">Nama Mata Kuliah Prasyarat</th>
                            <th class="py-2.5 px-3 font-semibold">Nilai Minimum</th>
                            <th class="py-2.5 px-3 font-semibold">Keterangan</th>
                            <th class="py-2.5 px-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e3e3e0]">
                        @forelse ($mataKuliah->prasyarat as $syarat)
                            <tr>
                                <td class="py-3 px-3 font-semibold text-[#1b1b18]">{{ $syarat->kode_mk_prasyarat }}</td>
                                <td class="py-3 px-3 text-[#1b1b18]">{{ $syarat->mataKuliahPrasyarat->nama_mk ?? '-' }}</td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">
                                        {{ $syarat->nilai_minimum }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-[#706f6c]">{{ $syarat->keterangan ?? '-' }}</td>
                                <td class="py-3 px-3 text-right">
                                    <form action="{{ route('admin.mata-kuliah.prasyarat.destroy', [$mataKuliah, $syarat]) }}"
                                          method="POST" class="inline-block"
                                          onsubmit="return confirm('Hapus prasyarat {{ $syarat->kode_mk_prasyarat }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline font-medium cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-[#706f6c]">
                                    Belum ada mata kuliah prasyarat yang ditetapkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection