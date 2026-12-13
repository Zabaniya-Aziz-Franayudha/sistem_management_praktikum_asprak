<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Isi Data Peran Akses (roles)
        $roles = [
            ['nama_role' => 'admin', 'deskripsi' => 'Admin / Laboran'],
            ['nama_role' => 'dosen', 'deskripsi' => 'Dosen Koordinator Praktikum'],
            ['nama_role' => 'asprak', 'deskripsi' => 'Asisten Praktikum'],
            ['nama_role' => 'mahasiswa', 'deskripsi' => 'Mahasiswa / Praktikan'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['nama_role' => $role['nama_role']],
                ['deskripsi' => $role['deskripsi']]
            );
        }

        // Ambil ID masing-masing role
        $adminRole     = Role::where('nama_role', 'admin')->first();
        $dosenRole     = Role::where('nama_role', 'dosen')->first();
        $asprakRole    = Role::where('nama_role', 'asprak')->first();
        $mahasiswaRole = Role::where('nama_role', 'mahasiswa')->first();

        // 2. Buat Akun Admin (Login pakai username)
        User::firstOrCreate(
            ['username' => 'admin_lab'],
            [
                'id_role'      => $adminRole->id_role,
                'nim'          => null,
                'email'        => 'admin.lab@upi.edu',
                'password'     => Hash::make('password123'),
                'status_aktif' => true,
            ]
        );

        // 3. Buat Akun Dosen Koordinator (Login pakai NIP di kolom username)
        User::firstOrCreate(
            ['username' => '198501012010121001'],
            [
                'id_role'      => $dosenRole->id_role,
                'nim'          => null,
                'email'        => 'dosen@upi.edu',
                'password'     => Hash::make('password123'),
                'status_aktif' => true,
            ]
        );

        // 4. Buat Akun Asprak (Login pakai NIM)
        User::firstOrCreate(
            ['nim' => '2205678'],
            [
                'id_role'      => $asprakRole->id_role,
                'username'     => null,
                'email'        => 'asprak@upi.edu',
                'password'     => Hash::make('password123'),
                'status_aktif' => true,
            ]
        );

        // 5. Buat Akun Mahasiswa (Login pakai NIM)
        User::firstOrCreate(
            ['nim' => '2301234'],
            [
                'id_role'      => $mahasiswaRole->id_role,
                'username'     => null,
                'email'        => 'mahasiswa@upi.edu',
                'password'     => Hash::make('password123'),
                'status_aktif' => true,
            ]
        );
    }
}