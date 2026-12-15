<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\LowonganAsprak;
use App\Models\Mahasiswa;
use App\Models\Role;
use App\Models\SeleksiAsprak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SeleksiAsprakController extends Controller
{
    private const GRADE_WEIGHT = [
        'A'  => 6,
        'AB' => 5,
        'B'  => 4,
        'BC' => 3,
        'C'  => 2,
        'D'  => 1,
        'E'  => 0,
    ];

    public function index(Request $request)
    {
        $query = SeleksiAsprak::with([
            'mahasiswa.programStudi',
            'lowonganAsprak.mataKuliah',
            'lowonganAsprak.tahunAkademik',
        ]);

        if ($request->filled('lowongan')) {
            $query->where('id_lowongan', $request->lowongan);
        }

        if ($request->filled('status')) {
            $query->where('status_seleksi', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('mahasiswa', function ($q) use ($search) {
                $q->where('nim', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        $seleksis = $query->orderByRaw("FIELD(status_seleksi, 'Menunggu', 'Lulus Administrasi', 'Diterima', 'Ditolak')")
            ->latest('id_seleksi')
            ->paginate(10)
            ->withQueryString();

        $lowongans = LowonganAsprak::with(['mataKuliah', 'tahunAkademik'])
            ->latest('id_lowongan')
            ->get();

        return view('dosen.seleksi-asprak.index', compact('seleksis', 'lowongans'));
    }

    public function update(Request $request, SeleksiAsprak $seleksiAsprak)
    {
        $validated = $request->validate([
            'status_seleksi' => ['required', 'in:Menunggu,Lulus Administrasi,Diterima,Ditolak'],
        ]);

        $lowongan = $seleksiAsprak->lowonganAsprak;

        // Cek ketersediaan kuota jika status ditetapkan menjadi Diterima
        if ($validated['status_seleksi'] === 'Diterima') {
            $terisi = SeleksiAsprak::where('id_lowongan', $lowongan->id_lowongan)
                ->where('status_seleksi', 'Diterima')
                ->where('id_seleksi', '!=', $seleksiAsprak->id_seleksi)
                ->count();

            if ($terisi >= $lowongan->kuota) {
                return back()->withErrors([
                    'status_seleksi' => "Kuota Asprak untuk {$lowongan->kode_mk} sudah penuh ({$terisi}/{$lowongan->kuota}).",
                ]);
            }
        }

        DB::transaction(function () use ($seleksiAsprak, $validated) {
            $seleksiAsprak->update([
                'status_seleksi' => $validated['status_seleksi'],
            ]);

            $mahasiswa = $seleksiAsprak->mahasiswa;
            $user = $mahasiswa?->user;

            if ($mahasiswa) {
                if ($validated['status_seleksi'] === 'Diterima') {
                    $mahasiswa->update([
                        'is_asprak'     => true,
                        'status_asprak' => 'Aktif',
                    ]);

                    $roleAsprak = Role::where('nama_role', 'asprak')->first();
                    if ($user && $roleAsprak) {
                        $user->update(['id_role' => $roleAsprak->id_role]);
                    }
                } else {
                    $masihDiterimaLain = SeleksiAsprak::where('nim', $mahasiswa->nim)
                        ->where('status_seleksi', 'Diterima')
                        ->exists();

                    if (! $masihDiterimaLain) {
                        $mahasiswa->update([
                            'is_asprak'     => false,
                            'status_asprak' => null,
                        ]);

                        $roleMahasiswa = Role::where('nama_role', 'mahasiswa')->first();
                        if ($user && $roleMahasiswa && $user->role?->nama_role === 'asprak') {
                            $user->update(['id_role' => $roleMahasiswa->id_role]);
                        }
                    }
                }
            }
        });

        return redirect()->route('dosen.seleksi-asprak.index')
            ->with('success', "Status seleksi {$seleksiAsprak->mahasiswa->nama} ({$seleksiAsprak->nim}) diubah menjadi {$validated['status_seleksi']}.");
    }
}