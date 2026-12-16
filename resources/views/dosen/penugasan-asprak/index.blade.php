@extends('layouts.dosen')

@section('title', 'Penugasan Asisten Praktikum')
@section('subtitle', 'Plot kandidat Asprak yang lolos seleksi ke dalam shift kelas praktikum')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Tambah Penugasan (1/3) -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 h-fit">
            <h3 class="text-sm font-semibold text-[#1b1b18] mb-1">Tugaskan Asprak ke Kelas</h3>
            <p class="text-xs text-[#706f6c] mb-4">Pilih kelas dan kandidat mahasiswa yang status seleksinya Diterima.</p>

            <form method="POST" action="{{ route('dosen.penugasan-asprak.store') }}" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label for="id_kelas" class="block font-medium text-[#1b1b18] mb-1">Kelas Praktikum *</label>
                    <select id="id_kelas" name="id_kelas" required
                            class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelasKoordinator as $k)
                            <option value="{{ $k->id_kelas }}" {{ (string) old('id_kelas') === (string) $k->id_kelas ? 'selected' : '' }}>
                                {{ $k->kode_mk }} - {{ $k->nama_kelas }} ({{ $k->hari }}, {{ substr($k->jam_mulai, 0, 5) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="nim" class="block font-medium text-[#1b1b18] mb-1">Kandidat Asprak (Lolos Seleksi) *</label>
                    <select id="nim" name="nim" required
                            class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        <option value="">-- Pilih Mahasiswa --</option>
                        @foreach ($kandidatLolos as $sel)
                            <option value="{{ $sel->nim }}" {{ old('nim') === $sel->nim ? 'selected' : '' }}>
                                {{ $sel->nim }} &mdash; {{ $sel->mahasiswa->nama ?? '-' }} ({{ $sel->lowonganAsprak->kode_mk ?? '' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="peran_asisten" class="block font-medium text-[#1b1b18] mb-1">Peran Asisten *</label>
                    <select id="peran_asisten" name="peran_asisten" required
                            class="w-full px-3 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        <option value="Asisten Pendamping" {{ old('peran_asisten') === 'Asisten Pendamping' ? 'selected' : '' }}>
                            Asisten Pendamping
                        </option>
                        <option value="Koordinator Asprak" {{ old('peran_asisten') === 'Koordinator Asprak' ? 'selected' : '' }}>
                            Koordinator Asprak
                        </option>
                    </select>
                </div>

                <button type="submit" class="w-full py-2 px-4 rounded-sm bg-[#1b1b18] hover:bg-black text-white font-medium cursor-pointer">
                    Simpan Penugasan
                </button>
            </form>
        </div>

        <!-- Tabel Daftar Penugasan (2/3) -->
        <div class="lg:col-span-2 bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto h-fit">
            <div class="px-6 py-4 border-b border-[#e3e3e0] flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-sm font-semibold text-[#1b1b18]">Daftar Asprak Bertugas</h3>

                <form method="GET" action="{{ route('dosen.penugasan-asprak.index') }}" class="flex items-center gap-2">
                    <select name="kelas" onchange="this.form.submit()"
                            class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        <option value="">Semua Kelas</option>
                        @foreach ($kelasKoordinator as $k)
                            <option value="{{ $k->id_kelas }}" {{ (string) request('kelas') === (string) $k->id_kelas ? 'selected' : '' }}>
                                {{ $k->kode_mk }} - {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-5 font-semibold">Kelas</th>
                        <th class="py-3 px-5 font-semibold">Asisten Praktikum</th>
                        <th class="py-3 px-5 font-semibold">Peran &amp; Status</th>
                        <th class="py-3 px-5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @forelse ($penugasans as $tugas)
                        <tr class="hover:bg-[#FDFDFC]">
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="font-semibold text-[#1b1b18] block">
                                    {{ $tugas->kelasPraktikum->kode_mk ?? '-' }} &mdash; {{ $tugas->kelasPraktikum->nama_kelas ?? '-' }}
                                </span>
                                <span class="text-[11px] text-[#706f6c]">
                                    {{ $tugas->kelasPraktikum->hari ?? '' }}, {{ substr($tugas->kelasPraktikum->jam_mulai ?? '', 0, 5) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="font-medium text-[#1b1b18] block">{{ $tugas->mahasiswa->nama ?? '-' }}</span>
                                <span class="text-[11px] text-[#706f6c]">{{ $tugas->nim }}</span>
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <form method="POST" action="{{ route('dosen.penugasan-asprak.update', $tugas) }}" class="flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <select name="peran_asisten" class="px-2 py-1 rounded-sm border border-[#e3e3e0] bg-white text-[11px]">
                                        <option value="Koordinator Asprak" {{ $tugas->peran_asisten === 'Koordinator Asprak' ? 'selected' : '' }}>Koordinator Asprak</option>
                                        <option value="Asisten Pendamping" {{ $tugas->peran_asisten === 'Asisten Pendamping' ? 'selected' : '' }}>Asisten Pendamping</option>
                                    </select>
                                    <select name="status_tugas" class="px-2 py-1 rounded-sm border border-[#e3e3e0] bg-white text-[11px]">
                                        <option value="Aktif" {{ $tugas->status_tugas === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="Selesai" {{ $tugas->status_tugas === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="Digantikan" {{ $tugas->status_tugas === 'Digantikan' ? 'selected' : '' }}>Digantikan</option>
                                    </select>
                                    <button type="submit" class="px-2.5 py-1 rounded-sm bg-[#1b1b18] text-white text-[11px] cursor-pointer">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <form action="{{ route('dosen.penugasan-asprak.destroy', $tugas) }}" method="POST"
                                      onsubmit="return confirm('Hapus penugasan {{ $tugas->mahasiswa->nama ?? $tugas->nim }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-sm border border-red-200 text-red-600 hover:bg-red-50 font-medium cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-[#706f6c]">
                                Belum ada penugasan Asisten Praktikum pada kelas Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($penugasans->hasPages())
                <div class="px-5 py-3 border-t border-[#e3e3e0]">
                    {{ $penugasans->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection