<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    private function availableRoles(): array
    {
        return [
            (object) ['name' => 'admin', 'label' => 'Admin'],
        ];
    }

    public function index()
    {
        $users = User::where('role', 'admin')->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = $this->availableRoles();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
            'role' => $request->input('role', 'admin'),
        ]);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:pengguna,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:admin'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
        ]);

        // Simpan langsung ke kolom `role` pada tabel `pengguna`
        $user->forceFill(['role' => 'admin', 'is_active' => true])->save();

        return redirect()->route('admin.users.index')->with('success', 'Admin user berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $user = User::where('role', 'admin')->findOrFail($id);
        $roles = $this->availableRoles();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::where('role', 'admin')->findOrFail($id);

        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
            'role' => $request->input('role', 'admin'),
        ]);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:pengguna,email,'.$user->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:admin'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->forceFill(['role' => 'admin'])->save();

        return redirect()->route('admin.users.index')->with('success', 'Admin user berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $user = User::where('role', 'admin')->findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return back()->with('success', 'Admin user berhasil dihapus.');
    }

    public function toggleActive(string $id)
    {
        $user = User::where('role', 'admin')->findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->forceFill(['is_active' => !$user->is_active])->save();

        return back()->with('success', 'Status admin berhasil diperbarui.');
    }
}
