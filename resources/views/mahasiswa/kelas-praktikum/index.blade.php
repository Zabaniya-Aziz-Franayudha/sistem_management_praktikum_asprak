@extends('layouts.mahasiswa')

@section('title', 'Pendaftaran Kelas Praktikum')
@section('subtitle', 'Pilih kelas dan shift praktikum pada tahun akademik aktif')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Kelas Saya (Periode Aktif) -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto mb-8">
        <div class="px-6 py-4 border-b border-[#e3e3e0] flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-semibold text-[#1b1b18]">Jadwal Kelas Praktikum Saya</h3>
                <p class="text-xs text-[#706f6c] mt-0.5">
                    Periode: {{ $tahunAktif ? "{$tahunAktif->tahun} ({$tahunAktif->semester})" : 'Tidak ada periode aktif' }}
                </p>
            </div>
            <a href="{{ route('mahasiswa.tukar-shift.index') }}"
               class="px-3.5 py-1.5 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium text-[#1b1b18]">
                Ajukan Tukar Shift &rarr;
            </a>
        </div>

        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3 px-5 font-semibold">Mata Kuliah &amp; Kelas</th>
                    <th class="py-3 px-5 font-semibold">Hari &amp; Jam</th>
                    <th class="py-3 px-5 font-semibold">Ruang Lab</th>
                    <th class="py-3 px-5 font-semibold">Dosen &amp; Asprak</th>
                    <th class="py-3 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($kelasSaya as $peserta)
                    @php $k = $peserta->kelasPraktikum; @endphp
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5">
                            <span class="font-semibold text-[#1b1b18] block">{{ $k->kode_mk }} &mdash; {{ $k->nama_kelas }}</span>
                            <span class="text-[11px] text-[#706f6c]">{{ $k->mataKuliah->nama_mk ?? '-' }}</span>
                        </td>
                        <td class="py-3.5 px-5 font-medium text-[#1b1b18] whitespace-nowrap">
                            {{ $k->hari }}, {{ substr($k->jam_mulai, 0, 5) }}&ndash;{{ substr($k->jam_selesai, 0, 5) }}
                        </td>
                        <td class="py-3.5 px-5 text-[#1b1b18] whitespace-nowrap">
                            {{ $k->kode_lab }} ({{ $k->ruangLaboratorium->nama_lab ?? '-' }})
                        </td>
                        <td class="py-3.5 px-5">
                            <span class="text-[#1b1b18] block">{{ $k->dosenKoordinator->nama_dosen ?? '-' }}</span>
                            <span class="text-[11px] text-[#706f6c]">
                                Asprak: {{ $k->penugasanAsprak->pluck('mahasiswa.nama')->filter()->implode(', ') ?: 'Belum ditentukan' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            @if ($peserta->status_keaktifan === 'Aktif')
                                <form action="{{ route('mahasiswa.kelas-praktikum.batal', $peserta) }}" method="POST"
                                      onsubmit="return confirm('Batalkan pendaftaran kelas {{ $k->kode_mk }} ({{ $k->nama_kelas }})?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline font-medium cursor-pointer">
                                        Batalkan
                                    </button>
                                </form>
                            @else
                                <span class="text-[#706f6c]">{{ $peserta->status_keaktifan }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-7 text-center text-[#706f6c]">
                            Anda belum mendaftar pada kelas praktikum mana pun di semester ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Daftar Kelas Tersedia -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <div class="px-6 py-4 border-b border-[#e3e3e0] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-sm font-semibold text-[#1b1b18]">Daftar Kelas Praktikum Dibuka</h3>
                <p class="text-xs text-[#706f6c] mt-0.5">Pilih satu kelas untuk setiap mata kuliah praktikum yang ditempuh.</p>
            </div>

            <form method="GET" action="{{ route('mahasiswa.kelas-praktikum.index') }}" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari kode atau nama MK..."
                       class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18] w-56">
                <button type="submit" class="px-3 py-1.5 rounded-md border border-[#e3e3e0] hover:border-black text-xs font-medium cursor-pointer">
                    Cari
                </button>
            </form>
        </div>

        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3 px-5 font-semibold">Mata Kuliah &amp; Kelas</th>
                    <th class="py-3 px-5 font-semibold">Hari &amp; Jam</th>
                    <th class="py-3 px-5 font-semibold">Ruang Lab</th>
                    <th class="py-3 px-5 font-semibold">Kuota Terisi</th>
                    <th class="py-3 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($kelasTersedia as $kelas)
                    @php
                        $terisi = $kelas->peserta_praktikum_count ?? 0;
                        $penuh  = $terisi >= $kelas->kuota_kelas;
                        $sudahAmbilMk = in_array($kelas->kode_mk, $mkSudahDiambil ?? []);
                    @endphp
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5">
                            <span class="font-semibold text-[#1b1b18] block">{{ $kelas->kode_mk }} &mdash; {{ $kelas->nama_kelas }}</span>
                            <span class="text-[11px] text-[#706f6c]">
                                {{ $kelas->mataKuliah->nama_mk ?? '-' }} &bull; Dosen: {{ $kelas->dosenKoordinator->nama_dosen ?? '-' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 font-medium text-[#1b1b18] whitespace-nowrap">
                            {{ $kelas->hari }}, {{ substr($kelas->jam_mulai, 0, 5) }}&ndash;{{ substr($kelas->jam_selesai, 0, 5) }}
                        </td>
                        <td class="py-3.5 px-5 text-[#1b1b18] whitespace-nowrap">
                            {{ $kelas->kode_lab }} ({{ $kelas->ruangLaboratorium->nama_lab ?? '-' }})
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-semibold {{ $penuh ? 'text-red-600' : 'text-[#1b1b18]' }}">
                                {{ $terisi }} / {{ $kelas->kuota_kelas }}
                            </span>
                            <span class="text-[11px] text-[#706f6c] block">Mahasiswa</span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            @if ($sudahAmbilMk)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    MK Terdaftar
                                </span>
                            @elseif ($penuh)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-medium bg-red-50 text-red-700 border border-red-200">
                                    Kuota Penuh
                                </span>
                            @else
                                <form action="{{ route('mahasiswa.kelas-praktikum.daftar', $kelas) }}" method="POST"
                                      onsubmit="return confirm('Daftar ke kelas {{ $kelas->kode_mk }} ({{ $kelas->nama_kelas }})?')">
                                    @csrf
                                    <button type="submit" class="px-3.5 py-1.5 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                                        Daftar Kelas
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-7 text-center text-[#706f6c]">
                            Belum ada kelas praktikum yang dibuka pada periode aktif ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection