<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** CRUD pengguna + verifikasi. Hanya owner. */
class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $role = $request->query('role');

        $penggunas = User::query()
            ->when($q !== '', fn ($w) => $w->where(
                fn ($x) => $x->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")
            ))
            ->when(in_array($role, User::ROLES, true), fn ($w) => $w->where('role', $role))
            ->orderBy('id')
            ->get();

        return view('owner.pengguna.index', compact('penggunas', 'q', 'role'));
    }

    public function create()
    {
        return view('owner.pengguna.create', [
            'pengguna' => new User(['role' => User::ROLE_PENJUAL, 'status' => User::STATUS_AKTIF]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $user = new User(collect($data)->only(['name', 'email', 'password'])->all());
        $user->role = $data['role'];
        $user->status = $data['status'];
        $user->save();

        return $this->kembali('Pengguna ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        return view('owner.pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, User $pengguna)
    {
        $data = $this->validated($request, $pengguna);

        // Owner tidak boleh menurunkan atau memblokir akunnya sendiri.
        if ($pengguna->id === $request->user()->id) {
            $data['role'] = $pengguna->role;
            $data['status'] = $pengguna->status;
        }

        $pengguna->name = $data['name'];
        $pengguna->email = $data['email'];
        $pengguna->role = $data['role'];
        $pengguna->status = $data['status'];
        if (! empty($data['password'])) {
            $pengguna->password = $data['password'];
        }
        $pengguna->save();

        return $this->kembali('Perubahan disimpan.');
    }

    /** Aksi cepat verifikasi/blokir dari dashboard dan daftar. */
    public function status(Request $request, User $pengguna)
    {
        $data = $request->validate(['status' => ['required', Rule::in(User::STATUSES)]]);

        if ($pengguna->id === $request->user()->id) {
            return $this->kembali('Tidak bisa mengubah status akun sendiri.');
        }

        $pengguna->status = $data['status'];
        $pengguna->save();

        return back()->with('status', 'Status '.$pengguna->name.' menjadi '.$data['status'].'.');
    }

    public function destroy(Request $request, User $pengguna)
    {
        if ($pengguna->id === $request->user()->id) {
            return $this->kembali('Tidak bisa menghapus akun sendiri.');
        }

        if ($pengguna->stokIkans()->exists() || $pengguna->listings()->exists()) {
            return $this->kembali('Pengguna punya stok atau listing. Blokir saja, jangan dihapus.');
        }

        $pengguna->delete();

        return $this->kembali('Pengguna dihapus.');
    }

    private function validated(Request $request, ?User $pengguna = null): array
    {
        return $request->validate([
            'name'     => ['required', 'max:100'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pengguna?->id)],
            'password' => [$pengguna ? 'nullable' : 'required', 'min:8'],
            'role'     => ['required', Rule::in(User::ROLES)],
            'status'   => ['required', Rule::in(User::STATUSES)],
        ], [
            'name.required'     => 'Isi nama.',
            'email.required'    => 'Isi email.',
            'email.unique'      => 'Email ini sudah dipakai.',
            'password.required' => 'Isi kata sandi.',
            'password.min'      => 'Kata sandi minimal 8 karakter.',
        ]);
    }

    private function kembali(string $pesan)
    {
        return redirect()->route('owner.pengguna.index')->with('status', $pesan);
    }
}
