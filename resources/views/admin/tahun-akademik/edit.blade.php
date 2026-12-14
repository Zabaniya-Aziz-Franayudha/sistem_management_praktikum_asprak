@extends('layouts.admin')

@section('title', 'Edit Tahun Akademik')
@section('subtitle', 'Perbarui periode tahun ajaran dan semester')

@section('content')
    <div class="max-w-xl bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
        @if ($errors->any())
            <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.tahun-akademik.update', $tahunAkademik) }}" class="space-y-5 text-sm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tahun" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Tahun Ajaran *</label>
                    <input type="text" id="tahun" name="tahun" value="{{ old('tahun', $tahunAkademik->tahun) }}" required
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>

                <div>
                    <label for="semester" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Semester *</label>
                    <select id="semester" name="semester" required
                            class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        @foreach (['Ganjil', 'Genap', 'Pendek'] as $sem)
                            <option value="{{ $sem }}" {{ old('semester', $tahunAkademik->semester) === $sem ? 'selected' : '' }}>{{ $sem }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <label class="inline-flex items-center gap-2 cursor-pointer pt-1">
                <input type="checkbox" name="status_aktif" value="1" {{ old('status_aktif', $tahunAkademik->status_aktif) ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-[#e3e3e0] text-[#1b1b18]">
                <span class="text-xs text-[#1b1b18]">Tahun Akademik aktif berjalan</span>
            </label>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.tahun-akademik.index') }}" class="px-5 py-2 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection