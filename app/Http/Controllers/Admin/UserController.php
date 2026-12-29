<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $staff = User::whereIn('role', ['admin', 'administrasi'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('admin.pengguna.index', compact('staff'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:admin,administrasi'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'password' => ['required', Password::min(6)],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'no_hp' => $validated['no_hp'] ?? null,
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        return back()->with('success', 'Akun '.$validated['role'].' berhasil ditambahkan.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang aktif digunakan.');
        }

        if ($user->isMahasiswa()) {
            return back()->with('error', 'Gunakan halaman Mahasiswa untuk mengelola akun mahasiswa.');
        }

        $user->delete();

        return back()->with('success', 'Akun staff berhasil dihapus.');
    }
}
