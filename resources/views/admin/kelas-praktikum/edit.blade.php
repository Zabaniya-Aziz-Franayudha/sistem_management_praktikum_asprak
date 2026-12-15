@extends('layouts.admin')

@section('title', 'Edit Kelas & Penugasan Asprak')
@section('subtitle', 'Perbarui jadwal kelas praktikum dan tetapkan asisten praktikum yang bertugas')

@section('content')
    @if ($errors->any())
        <div class="max-w-3xl mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="max-w-3xl space-y-6">
        <!-- Card 1: Edit Informasi & Jadwal Kelas -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
            <h3 class="text-sm font-semibold text-[#1b1b18] mb-4">Informasi &amp; Jadwal Kelas Praktikum</h3>

            <form method="POST" action="{{ route('admin.kelas-praktikum.update', $kelasPraktikum) }}" class="space-y-5 text-sm">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="id_tahun_akademik" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Tahun Akademik *</label>
                        <select id="id_tahun_akademik" name="id_tahun_akademik" required
                                class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            @foreach ($tahunAkademiks as $ta)
                                <option value="{{ $ta->id_tahun_akademik }}"
                                        {{ (string) old('id_tahun_akademik', $kelasPraktikum->id_tahun_akademik) === (string) $ta->id_tahun_akademik ? 'selected' : '' }}>
                                    {{ $ta->tahun }} - {{ $ta->semester }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="kode_mk" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Mata Kuliah *</label>
                        <select id="kode_mk" name="kode_mk" required
                                class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            @foreach ($mataKuliahs as $mk)
                                <option value="{{ $mk->kode_mk }}" {{ old('kode_mk', $kelasPraktikum->kode_mk) === $mk->kode_mk ? 'selected' : '' }}>
                                    {{ $mk->kode_mk }} - {{ $mk->nama_mk }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama_kelas" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Nama Kelas / Shift *</label>
                        <input type="text" id="nama_kelas" name="nama_kelas" value="{{ old('nama_kelas', $kelasPraktikum->nama_kelas) }}" required
                               class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>

                    <div>
                        <label for="nip" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Dosen Koordinator *</label>
                        <select id="nip" name="nip" required
                                class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            @foreach ($dosens as $dosen)
                                <option value="{{ $dosen->nip }}" {{ old('nip', $kelasPraktikum->nip) === $dosen->nip ? 'selected' : '' }}>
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
                            @foreach ($ruangLabs as $lab)
                                <option value="{{ $lab->kode_lab }}" {{ old('kode_lab', $kelasPraktikum->kode_lab) === $lab->kode_lab ? 'selected' : '' }}>
                                    {{ $lab->kode_lab }} - {{ $lab->nama_lab }} (Kap: {{ $lab->kapasitas }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="kuota_kelas" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Kuota Praktikan *</label>
                        <input type="number" id="kuota_kelas" name="kuota_kelas" value="{{ old('kuota_kelas', $kelasPraktikum->kuota_kelas) }}" min="1" max="200" required
                               class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="hari" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Hari Pelaksanaan *</label>
                        <select id="hari" name="hari" required
                                class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                            @foreach ($hariList as $h)
                                <option value="{{ $h }}" {{ old('hari', $kelasPraktikum->hari) === $h ? 'selected' : '' }}>{{ $h }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="jam_mulai" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Jam Mulai *</label>
                        <input type="time" id="jam_mulai" name="jam_mulai"
                               value="{{ old('jam_mulai', substr($kelasPraktikum->jam_mulai, 0, 5)) }}" required
                               class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>

                    <div>
                        <label for="jam_selesai" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Jam Selesai *</label>
                        <input type="time" id="jam_selesai" name="jam_selesai"
                               value="{{ old('jam_selesai', substr($kelasPraktikum->jam_selesai, 0, 5)) }}" required
                               class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <button type="submit" class="px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                        Simpan Perubahan Jadwal
                    </button>
                    <a href="{{ route('admin.kelas-praktikum.index') }}" class="px-5 py-2 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium">
                        Kembali ke Daftar
                    </a>
                </div>
            </form>
        </div>

        <!-- Card 2: Penugasan Asisten Praktikum -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
            <div class="mb-5">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Penugasan Asisten Praktikum</h3>
                <p class="text-xs text-[#706f6c] mt-0.5">
                    Pilih mahasiswa berstatus Asprak aktif dan tentukan perannya pada kelas ini. Sistem otomatis mengecek bentrok jadwal mengajar.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.kelas-praktikum.asprak.store', $kelasPraktikum) }}"
                  class="grid grid-cols-1 sm:grid-cols-12 gap-3 pb-6 mb-6 border-b border-[#e3e3e0]">
                @csrf
                <div class="sm:col-span-6">
                    <select name="nim" required
                            class="w-full px-3.5 py-2 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        <option value="">-- Pilih Asisten Praktikum Aktif --</option>
                        @foreach ($kandidatAsprak as $asprak)
                            <option value="{{ $asprak->nim }}">
                                {{ $asprak->nim }} - {{ $asprak->nama }} ({{ $asprak->programStudi->kode_prodi ?? '' }})
                                {{ $asprak->lulus_mk_ini ? '[Lulus Seleksi MK Ini]' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-4">
                    <select name="peran_asisten" required
                            class="w-full px-3.5 py-2 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        <option value="Asisten Pendamping" selected>Asisten Pendamping</option>
                        <option value="Koordinator Asprak">Koordinator Asprak</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <button type="submit" class="w-full px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                        + Tugaskan
                    </button>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-[#e3e3e0] text-[#706f6c] uppercase tracking-wider text-[11px]">
                            <th class="py-2.5 px-3 font-semibold">Asisten Praktikum</th>
                            <th class="py-2.5 px-3 font-semibold">Peran Asisten</th>
                            <th class="py-2.5 px-3 font-semibold">Status Tugas</th>
                            <th class="py-2.5 px-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e3e3e0]">
                        @forelse ($kelasPraktikum->penugasanAsprak as $tugas)
                            <tr>
                                <td class="py-3 px-3">
                                    <span class="font-semibold text-[#1b1b18] block">{{ $tugas->mahasiswa->nama ?? '-' }}</span>
                                    <span class="text-[11px] text-[#706f6c]">
                                        {{ $tugas->nim }} &bull; {{ $tugas->mahasiswa->programStudi->kode_prodi ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <form action="{{ route('admin.kelas-praktikum.asprak.update', [$kelasPraktikum, $tugas]) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_tugas" value="{{ $tugas->status_tugas }}">
                                        <select name="peran_asisten" onchange="this.form.submit()"
                                                class="px-2.5 py-1 text-xs rounded-sm border border-[#e3e3e0] bg-white hover:border-[#1b1b18] focus:outline-none cursor-pointer">
                                            @foreach (['Koordinator Asprak', 'Asisten Pendamping'] as $peran)
                                                <option value="{{ $peran }}" {{ $tugas->peran_asisten === $peran ? 'selected' : '' }}>
                                                    {{ $peran }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="py-3 px-3">
                                    <form action="{{ route('admin.kelas-praktikum.asprak.update', [$kelasPraktikum, $tugas]) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="peran_asisten" value="{{ $tugas->peran_asisten }}">
                                        <select name="status_tugas" onchange="this.form.submit()"
                                                class="px-2.5 py-1 text-xs rounded-sm border border-[#e3e3e0] bg-white hover:border-[#1b1b18] focus:outline-none cursor-pointer">
                                            @foreach (['Aktif', 'Selesai', 'Digantikan'] as $status)
                                                <option value="{{ $status }}" {{ $tugas->status_tugas === $status ? 'selected' : '' }}>
                                                    {{ $status }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <form action="{{ route('admin.kelas-praktikum.asprak.destroy', [$kelasPraktikum, $tugas]) }}"
                                          method="POST" class="inline-block"
                                          onsubmit="return confirm('Batalkan penugasan {{ $tugas->mahasiswa->nama ?? $tugas->nim }} dari kelas ini?')">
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
                                <td colspan="4" class="py-6 text-center text-[#706f6c]">
                                    Belum ada asisten praktikum yang ditugaskan pada kelas ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection