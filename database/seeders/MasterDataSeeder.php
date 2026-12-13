<?php

namespace Database\Seeders;

use App\Models\DosenKoordinator;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $prodi = ProgramStudi::firstOrCreate(
            ['kode_prodi' => 'ILKOM'],
            ['nama_prodi' => 'Ilmu Komputer', 'jenjang' => 'S1']
        );

        TahunAkademik::firstOrCreate(
            ['tahun' => '2026/2027', 'semester' => 'Ganjil'],
            ['status_aktif' => true]
        );

        $userDosen = User::where('username', '198501012010121001')->first();
        if ($userDosen) {
            DosenKoordinator::firstOrCreate(
                ['nip' => '198501012010121001'],
                [
                    'id_user'    => $userDosen->id_user,
                    'nama_dosen' => 'Dr. Budi Santoso, M.Kom.',
                    'email'      => $userDosen->email,
                    'no_hp'      => '081234567890',
                ]
            );
        }

        $userMhs = User::where('nim', '2301234')->first();
        if ($userMhs) {
            Mahasiswa::firstOrCreate(
                ['nim' => '2301234'],
                [
                    'id_user'    => $userMhs->id_user,
                    'kode_prodi' => $prodi->kode_prodi,
                    'nama'       => 'Andi Pratama',
                    'angkatan'   => 2023,
                    'email'      => $userMhs->email,
                ]
            );
        }
    }
}