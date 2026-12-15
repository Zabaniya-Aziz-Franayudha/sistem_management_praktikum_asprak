@extends('layouts.admin')

@section('title', 'Kelas & Jadwal Praktikum')
@section('subtitle', 'Kelola pembagian kelas, jadwal ruang laboratorium, dan penugasan asisten praktikum')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Filter & Tombol Tambah -->
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <form method="GET" action="{{ route('admin.kelas-praktikum.index') }}" class="flex flex-wrap items-center gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari MK, kelas, atau dosen..."
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18] w-52"
            >
            <select
                name="tahun_akademik"
                onchange="this.form.submit()"
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]"
            >
                <option value="">Semua Periode</option>
                @foreach ($tahunAkademiks as $ta)
                    <option value="{{ $ta->id_tahun_akademik }}" {{ (string) request('tahun_akademik') === (string) $ta->id_tahun_akademik ? 'selected' : '' }}>
                        {{ $ta->tahun }} ({{ $ta->semester }})
                    </option>
                @endforeach
            </select>
            <select
                name="hari"
                onchange="this.form.submit()"
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]"
            >
                <option value="">Semua Hari</option>
                @foreach ($hariList as $h)
                    <option value="{{ $h }}" {{ request('hari') === $h ? 'selected' : '' }}>{{ $h }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-3.5 py-1.5 rounded-md border border-[#e3e3e0] hover:border-black text-xs font-medium cursor-pointer">
                Cari
            </button>
            @if (request('search') || request('tahun_akademik') || request('hari'))
                <a href="{{ route('admin.kelas-praktikum.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline ml-1">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('admin.kelas-praktikum.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium shrink-0">
            <span>+ Tambah Kelas Praktikum</span>
        </a>
    </div>

    <!-- Tabel Kelas Praktikum -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">Mata Kuliah &amp; Kelas</th>
                    <th class="py-3.5 px-5 font-semibold">Jadwal &amp; Lab</th>
                    <th class="py-3.5 px-5 font-semibold">Dosen Koordinator</th>
                    <th class="py-3.5 px-5 font-semibold">Asprak Aktif</th>
                    <th class="py-3.5 px-5 font-semibold">Praktikan</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($kelasList as $kelas)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5">
                            <span class="font-semibold text-[#1b1b18] block">
                                {{ $kelas->kode_mk }} &mdash; {{ $kelas->nama_kelas }}
                            </span>
                            <span class="text-[11px] text-[#706f6c]">
                                {{ $kelas->mataKuliah->nama_mk ?? '-' }} &bull; {{ $kelas->tahunAkademik->tahun ?? '' }} ({{ $kelas->tahunAkademik->semester ?? '' }})
                            </span>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-medium text-[#1b1b18] block">
                                {{ $kelas->hari }}, {{ substr($kelas->jam_mulai, 0, 5) }}&ndash;{{ substr($kelas->jam_selesai, 0, 5) }}
                            </span>
                            <span class="text-[11px] text-[#706f6c]">
                                {{ $kelas->kode_lab }} ({{ $kelas->ruangLaboratorium->nama_lab ?? '-' }})
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-[#1b1b18]">
                            {{ $kelas->dosenKoordinator->nama_dosen ?? '-' }}
                        </td>
                        <td class="py-3.5 px-5">
                            @if ($kelas->penugasanAsprak->isNotEmpty())
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($kelas->penugasanAsprak as $tugas)
                                        <span class="px-2 py-0.5 rounded text-[11px] {{ $tugas->peran_asisten === 'Koordinator Asprak' ? 'bg-[#1b1b18] text-white font-medium' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                            {{ $tugas->mahasiswa->nama ?? $tugas->nim }}{{ $tugas->peran_asisten === 'Koordinator Asprak' ? ' (Koor)' : '' }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-[#706f6c]">Belum ditugaskan</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-semibold text-[#1b1b18]">{{ $kelas->peserta_praktikum_count }}</span>
                            <span class="text-[#706f6c]">/ {{ $kelas->kuota_kelas }}</span>
                        </td>
                        <td class="py-3.5 px-5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.kelas-praktikum.edit', $kelas) }}"
                               class="inline-block px-3 py-1 rounded-sm border border-[#e3e3e0] hover:border-black text-[#1b1b18] font-medium">
                                Edit &amp; Asprak
                            </a>
                            <form action="{{ route('admin.kelas-praktikum.destroy', $kelas) }}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Hapus kelas {{ $kelas->kode_mk }} ({{ $kelas->nama_kelas }})?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded-sm border border-red-200 text-red-600 hover:bg-red-50 font-medium cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-[#706f6c]">
                            Belum ada data kelas praktikum.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($kelasList->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $kelasList->links() }}
            </div>
        @endif
    </div>
@endsection