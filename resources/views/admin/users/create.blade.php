@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('subtitle', 'Buat akun login sekaligus data profil Dosen, Mahasiswa, atau Asprak')

@section('content')
    <div class="max-w-2xl bg-white rounded-lg border border-[#e3e3e0] shadow-2xs p-6 sm:p-8">
        @if ($errors->any())
            <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5 text-sm">
            @csrf

            <!-- Pilihan Role -->
            <div>
                <label for="id_role" class="block text-xs font-medium text-[#1b1b18] mb-1.5">Peran Akses (Role) *</label>
                <select id="id_role" name="id_role" required
                        class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                    <option value="">-- Pilih Role Pengguna --</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id_role }}"
                                data-role-name="{{ $role->nama_role }}"
                                {{ old('id_role') == $role->id_role ? 'selected' : '' }}>
                            {{ ucfirst($role->nama_role) }} — {{ $role->deskripsi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Section: Khusus Admin -->
            <div id="section-admin" class="hidden space-y-4 pt-2 border-t border-[#e3e3e0]">
                <p class="text-xs font-semibold text-[#706f6c] uppercase tracking-wider">Data Akun Admin</p>
                <div>
                    <label class="block text-xs font-medium text-[#1b1b18] mb-1.5">Username Login *</label>
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="Contoh: admin_lab2"
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>
            </div>

            <!-- Section: Khusus Dosen Koordinator -->
            <div id="section-dosen" class="hidden space-y-4 pt-2 border-t border-[#e3e3e0]">
                <p class="text-xs font-semibold text-[#706f6c] uppercase tracking-wider">Profil Dosen Koordinator</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#1b1b18] mb-1.5">NIP (Dipakai Login) *</label>
                        <input type="text" name="nip" value="{{ old('nip') }}" placeholder="Contoh: 198501012010121001"
                               class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#1b1b18] mb-1.5">Nomor HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="0812xxxxxxxx"
                               class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#1b1b18] mb-1.5">Nama Lengkap &amp; Gelar *</label>
                    <input type="text" name="nama_dosen" value="{{ old('nama_dosen') }}" placeholder="Dr. Budi Santoso, M.Kom."
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>
            </div>

            <!-- Section: Khusus Mahasiswa & Asprak -->
            <div id="section-mahasiswa" class="hidden space-y-4 pt-2 border-t border-[#e3e3e0]">
                <p class="text-xs font-semibold text-[#706f6c] uppercase tracking-wider">Profil Mahasiswa</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#1b1b18] mb-1.5">NIM (Dipakai Login) *</label>
                        <input type="text" name="nim" value="{{ old('nim') }}" placeholder="Contoh: 2301234"
                               class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#1b1b18] mb-1.5">Angkatan *</label>
                        <input type="number" name="angkatan" value="{{ old('angkatan', date('Y')) }}" min="2000" max="{{ date('Y') + 1 }}"
                               class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#1b1b18] mb-1.5">Nama Lengkap Mahasiswa *</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama sesuai KTM"
                           class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#1b1b18] mb-1.5">Program Studi *</label>
                    <select name="kode_prodi"
                            class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:border-[#1b1b18]">
                        <option value="">-- Pilih Program Studi --</option>
                        @foreach ($prodis as $prodi)
                            <option value="{{ $prodi->kode_prodi }}" {{ old('kode_prodi') === $prodi->kode_prodi ? 'selected' : '' }}>
                                {{ $prodi->kode_prodi }} - {{ $prodi->nama_prodi }} ({{ $prodi->jenjang }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tambahan Rekening jika Role = Asprak -->
                <div id="section-asprak-rekening" class="hidden pt-2">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-[#1b1b18] mb-1.5">Nama Bank (Opsional)</label>
                            <input type="text" name="nama_bank" value="{{ old('nama_bank') }}" placeholder="Contoh: BNI / BRI / Mandiri"
                                class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-[#1b1b18] mb-1.5">Nomor Rekening (Opsional)</label>
                            <input type="text" name="no_rekening" value="{{ old('no_rekening') }}" placeholder="Nomor rekening pencairan honor"
                                class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                        </div>
                    </div>
                </div>

            <!-- Section: Kredensial Umum -->
            <div class="space-y-4 pt-2 border-t border-[#e3e3e0]">
                <p class="text-xs font-semibold text-[#706f6c] uppercase tracking-wider">Kredensial Akun</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#1b1b18] mb-1.5">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@upi.edu"
                               class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#1b1b18] mb-1.5">Password *</label>
                        <input type="password" name="password" required placeholder="Minimal 6 karakter"
                               class="w-full px-3.5 py-2 text-sm rounded-md border border-[#e3e3e0] focus:outline-none focus:border-[#1b1b18]">
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="status_aktif" value="1" {{ old('status_aktif', true) ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-[#e3e3e0] text-[#1b1b18]">
                    <span class="text-xs text-[#1b1b18]">Akun Aktif (Dapat langsung digunakan untuk login)</span>
                </label>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-4 flex items-center gap-3">
                <button type="submit" class="px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white text-xs font-medium cursor-pointer">
                    Simpan Pengguna
                </button>
                <a href="{{ route('admin.users.index') }}" class="px-5 py-2 rounded-sm border border-[#e3e3e0] hover:border-black text-xs font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        const roleSelect = document.getElementById('id_role');
        const secAdmin = document.getElementById('section-admin');
        const secDosen = document.getElementById('section-dosen');
        const secMhs = document.getElementById('section-mahasiswa');
        const secAsprakRek = document.getElementById('section-asprak-rekening');

        function toggleRoleFields() {
            const selectedOption = roleSelect.options[roleSelect.selectedIndex];
            const roleName = selectedOption ? selectedOption.getAttribute('data-role-name') : '';

            secAdmin.classList.toggle('hidden', roleName !== 'admin');
            secDosen.classList.toggle('hidden', roleName !== 'dosen');
            secMhs.classList.toggle('hidden', !['mahasiswa', 'asprak'].includes(roleName));
            secAsprakRek.classList.toggle('hidden', roleName !== 'asprak');
        }

        roleSelect.addEventListener('change', toggleRoleFields);
        toggleRoleFields();
    </script>
@endsection