<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DosenKoordinator;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['role', 'mahasiswa.programStudi', 'dosenKoordinator']);

        if ($request->filled('role')) {
            $query->whereHas('role', fn ($q) => $q->where('nama_role', $request->role));
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nim', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('mahasiswa', fn ($m) => $m->where('nama', 'like', "%{$search}%"))
                  ->orWhereHas('dosenKoordinator', fn ($d) => $d->where('nama_dosen', 'like', "%{$search}%"));
            });
        }

        $users = $query->latest('id_user')->paginate(10)->withQueryString();
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::all();
        $prodis = ProgramStudi::orderBy('nama_prodi')->get();

        return view('admin.users.create', compact('roles', 'prodis'));
    }

    public function store(Request $request)
    {
        $role = Role::findOrFail($request->id_role);
        $roleName = $role->nama_role;

        $rules = [
            'id_role'      => ['required', 'exists:roles,id_role'],
            'email'        => ['required', 'email', 'max:100', 'unique:pengguna,email'],
            'password'     => ['required', 'string', 'min:6'],
            'status_aktif' => ['nullable', 'boolean'],
        ];

        if ($roleName === 'admin') {
            $rules['username'] = ['required', 'string', 'max:50', 'unique:pengguna,username'];
        } elseif ($roleName === 'dosen') {
            $rules['nip']        = ['required', 'string', 'max:30', 'unique:dosen_koordinator,nip', 'unique:pengguna,username'];
            $rules['nama_dosen'] = ['required', 'string', 'max:100'];
            $rules['no_hp']      = ['nullable', 'string', 'max:20'];
        } elseif (in_array($roleName, ['mahasiswa', 'asprak'])) {
            $rules['nim']        = ['required', 'string', 'max:20', 'unique:mahasiswa,nim', 'unique:pengguna,nim'];
            $rules['nama']       = ['required', 'string', 'max:100'];
            $rules['kode_prodi'] = ['required', 'exists:program_studi,kode_prodi'];
            $rules['angkatan']   = ['required', 'integer', 'min:2000', 'max:' . (date('Y') + 1)];
            $rules['nama_bank']  = ['nullable', 'string', 'max:50'];
            $rules['no_rekening']= ['nullable', 'string', 'max:50'];
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $roleName, $request) {
            $isAsprak = $roleName === 'asprak';

            $user = User::create([
                'id_role'      => $validated['id_role'],
                'nim'          => in_array($roleName, ['mahasiswa', 'asprak']) ? $validated['nim'] : null,
                'username'     => $roleName === 'admin' ? $validated['username'] : ($roleName === 'dosen' ? $validated['nip'] : null),
                'email'        => $validated['email'],
                'password'     => Hash::make($validated['password']),
                'status_aktif' => $request->boolean('status_aktif', true),
            ]);

            if ($roleName === 'dosen') {
                DosenKoordinator::create([
                    'nip'        => $validated['nip'],
                    'id_user'    => $user->id_user,
                    'nama_dosen' => $validated['nama_dosen'],
                    'email'      => $validated['email'],
                    'no_hp'      => $validated['no_hp'] ?? null,
                ]);
            } elseif (in_array($roleName, ['mahasiswa', 'asprak'])) {
                Mahasiswa::create([
                    'nim'           => $validated['nim'],
                    'id_user'       => $user->id_user,
                    'kode_prodi'    => $validated['kode_prodi'],
                    'nama'          => $validated['nama'],
                    'angkatan'      => $validated['angkatan'],
                    'email'         => $validated['email'],
                    'is_asprak'     => $isAsprak,
                    'status_asprak' => $isAsprak ? 'Aktif' : null,
                    'nama_bank'     => $isAsprak ? ($validated['nama_bank'] ?? null) : null,
                    'no_rekening'   => $isAsprak ? ($validated['no_rekening'] ?? null) : null,
                ]);
            }
        });

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $user->load(['role', 'mahasiswa', 'dosenKoordinator']);
        $roles = Role::all();
        $prodis = ProgramStudi::orderBy('nama_prodi')->get();

        return view('admin.users.edit', compact('user', 'roles', 'prodis'));
    }

    public function update(Request $request, User $user)
    {
        $role = Role::findOrFail($request->id_role);
        $roleName = $role->nama_role;

        $rules = [
            'id_role'      => ['required', 'exists:roles,id_role'],
            'email'        => ['required', 'email', 'max:100', Rule::unique('pengguna', 'email')->ignore($user->id_user, 'id_user')],
            'password'     => ['nullable', 'string', 'min:6'],
            'status_aktif' => ['nullable', 'boolean'],
        ];

        if ($roleName === 'admin') {
            $rules['username'] = ['required', 'string', 'max:50', Rule::unique('pengguna', 'username')->ignore($user->id_user, 'id_user')];
        } elseif ($roleName === 'dosen') {
            $rules['nip']        = [
                'required', 'string', 'max:30',
                Rule::unique('dosen_koordinator', 'nip')->ignore($user->dosenKoordinator?->nip, 'nip'),
                Rule::unique('pengguna', 'username')->ignore($user->id_user, 'id_user'),
            ];
            $rules['nama_dosen'] = ['required', 'string', 'max:100'];
            $rules['no_hp']      = ['nullable', 'string', 'max:20'];
        } elseif (in_array($roleName, ['mahasiswa', 'asprak'])) {
            $rules['nim']        = [
                'required', 'string', 'max:20',
                Rule::unique('mahasiswa', 'nim')->ignore($user->mahasiswa?->nim, 'nim'),
                Rule::unique('pengguna', 'nim')->ignore($user->id_user, 'id_user'),
            ];
            $rules['nama']       = ['required', 'string', 'max:100'];
            $rules['kode_prodi'] = ['required', 'exists:program_studi,kode_prodi'];
            $rules['angkatan']   = ['required', 'integer', 'min:2000', 'max:' . (date('Y') + 1)];
            $rules['nama_bank']  = ['nullable', 'string', 'max:50'];
            $rules['no_rekening']= ['nullable', 'string', 'max:50'];
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $roleName, $request, $user) {
            $isAsprak = $roleName === 'asprak';

            $userData = [
                'id_role'      => $validated['id_role'],
                'nim'          => in_array($roleName, ['mahasiswa', 'asprak']) ? $validated['nim'] : null,
                'username'     => $roleName === 'admin' ? $validated['username'] : ($roleName === 'dosen' ? $validated['nip'] : null),
                'email'        => $validated['email'],
                'status_aktif' => $request->boolean('status_aktif'),
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $user->update($userData);

            if ($roleName === 'dosen') {
                DosenKoordinator::updateOrCreate(
                    ['id_user' => $user->id_user],
                    [
                        'nip'        => $validated['nip'],
                        'nama_dosen' => $validated['nama_dosen'],
                        'email'      => $validated['email'],
                        'no_hp'      => $validated['no_hp'] ?? null,
                    ]
                );
            } elseif (in_array($roleName, ['mahasiswa', 'asprak'])) {
                Mahasiswa::updateOrCreate(
                    ['id_user' => $user->id_user],
                    [
                        'nim'           => $validated['nim'],
                        'kode_prodi'    => $validated['kode_prodi'],
                        'nama'          => $validated['nama'],
                        'angkatan'      => $validated['angkatan'],
                        'email'         => $validated['email'],
                        'is_asprak'     => $isAsprak,
                        'status_asprak' => $isAsprak ? 'Aktif' : null,
                        'nama_bank'     => $isAsprak ? ($validated['nama_bank'] ?? null) : null,
                        'no_rekening'   => $isAsprak ? ($validated['no_rekening'] ?? null) : null,
                    ]
                );
            }
        });

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if (Auth::id() === $user->id_user) {
            return back()->withErrors(['error' => 'Anda tidak dapat menghapus akun yang sedang digunakan login.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}