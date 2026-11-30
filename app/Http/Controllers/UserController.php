<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Khusus admin: kelola akun dan peran
class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('role')->orderBy('name')->get();

        return view('admin.users.index', ['users' => $users, 'roles' => User::ROLES]);
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User(), 'roles' => User::ROLES]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'role'     => ['required', Rule::in(array_keys(User::ROLES))],
            'jabatan'  => 'nullable|string|max:255',
            'unit'     => 'nullable|string|max:255',
            'password' => 'required|string|min:8',
        ]);

        User::create($data); // password di-hash otomatis oleh cast pada model

        return redirect()->route('admin.users.index')->with('sukses', 'Akun berhasil dibuat.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', ['user' => $user, 'roles' => User::ROLES]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'role'     => ['required', Rule::in(array_keys(User::ROLES))],
            'jabatan'  => 'nullable|string|max:255',
            'unit'     => 'nullable|string|max:255',
            'password' => 'nullable|string|min:8',
        ]);

        // Admin tidak boleh menurunkan perannya sendiri
        if ($user->id === Auth::id()) {
            $data['role'] = $user->role;
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('sukses', 'Akun diperbarui.');
    }

    public function destroy(User $user)
    {
        // Admin tidak boleh menghapus akunnya sendiri
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        // Selalu sisakan minimal satu admin
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Admin terakhir tidak boleh dihapus.');
        }

        try {
            $user->delete();
        } catch (QueryException $e) {
            // Terjadi jika akun masih dipakai data lain (mis. pengajuan) lewat foreign key
            return back()->with('error', 'Akun ini tidak bisa dihapus karena masih memiliki data pengajuan.');
        }

        return redirect()->route('admin.users.index')
            ->with('sukses', 'Akun '.$user->name.' berhasil dihapus.');
    }
}