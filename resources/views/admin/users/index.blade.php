@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('subtitle', 'Kelola akun login Admin, Dosen Koordinator, Asprak, dan Mahasiswa')

@section('content')
    @if ($errors->any())
        <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Filter & Tombol Tambah -->
    <div class="bg-white p-4 rounded-lg border border-[#e3e3e0] shadow-2xs mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari NIM, NIP, nama, atau email..."
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18] w-60"
            >
            <select
                name="role"
                onchange="this.form.submit()"
                class="px-3 py-1.5 text-xs rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]"
            >
                <option value="">Semua Role</option>
                @foreach ($roles as $r)
                    <option value="{{ $r->nama_role }}" {{ request('role') === $r->nama_role ? 'selected' : '' }}>
                        {{ ucfirst($r->nama_role) }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-3.5 py-1.5 rounded-md border border-[#e3e3e0] hover:border-black text-xs font-medium cursor-pointer">
                Cari
            </button>
            @if (request()->hasAny(['search', 'role']) && (request('search') || request('role')))
                <a href="{{ route('admin.users.index') }}" class="text-xs text-[#706f6c] hover:text-[#1b1b18] underline ml-1">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('admin.users.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium shrink-0">
            <span>+ Tambah Pengguna</span>
        </a>
    </div>

    <!-- Tabel Pengguna -->
    <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#e3e3e0] bg-[#FDFDFC] text-[#706f6c] uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-5 font-semibold">ID Login (NIM / NIP)</th>
                    <th class="py-3.5 px-5 font-semibold">Nama Lengkap</th>
                    <th class="py-3.5 px-5 font-semibold">Email</th>
                    <th class="py-3.5 px-5 font-semibold">Role</th>
                    <th class="py-3.5 px-5 font-semibold">Status</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0]">
                @forelse ($users as $u)
                    <tr class="hover:bg-[#FDFDFC]">
                        <td class="py-3.5 px-5 font-medium text-[#1b1b18]">
                            {{ $u->nim ?? $u->username ?? '-' }}
                        </td>
                        <td class="py-3.5 px-5">
                            @if ($u->mahasiswa)
                                <span class="font-medium text-[#1b1b18] block">{{ $u->mahasiswa->nama }}</span>
                                <span class="text-[11px] text-[#706f6c]">
                                    {{ $u->mahasiswa->programStudi->nama_prodi ?? $u->mahasiswa->kode_prodi }} &bull; {{ $u->mahasiswa->angkatan }}
                                </span>
                            @elseif ($u->dosenKoordinator)
                                <span class="font-medium text-[#1b1b18] block">{{ $u->dosenKoordinator->nama_dosen }}</span>
                                <span class="text-[11px] text-[#706f6c]">HP: {{ $u->dosenKoordinator->no_hp ?? '-' }}</span>
                            @else
                                <span class="text-[#706f6c]">Administrator Sistem</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-[#706f6c]">{{ $u->email }}</td>
                        <td class="py-3.5 px-5">
                            @php
                                $roleName = $u->role->nama_role ?? '-';
                                $badgeClass = match($roleName) {
                                    'admin'     => 'bg-[#1b1b18] text-white',
                                    'dosen'     => 'bg-blue-50 text-blue-700 border border-blue-200',
                                    'asprak'    => 'bg-amber-50 text-amber-800 border border-amber-200',
                                    'mahasiswa' => 'bg-[#f4f4f1] text-[#1b1b18] border border-[#e3e3e0]',
                                    default     => 'bg-gray-100 text-gray-700',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium capitalize {{ $badgeClass }}">
                                {{ $roleName }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5">
                            @if ($u->status_aktif)
                                <span class="inline-flex items-center gap-1.5 text-emerald-700 font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-[#706f6c]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.users.edit', $u) }}"
                               class="inline-block px-3 py-1 rounded-sm border border-[#e3e3e0] hover:border-black text-[#1b1b18] font-medium">
                                Edit
                            </a>
                            @if (Auth::id() !== $u->id_user)
                                <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Hapus akun pengguna ini beserta profil terkait?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded-sm border border-red-200 text-red-600 hover:bg-red-50 font-medium cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-[#706f6c]">
                            Belum ada data pengguna yang sesuai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($users->hasPages())
            <div class="px-5 py-3 border-t border-[#e3e3e0]">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection