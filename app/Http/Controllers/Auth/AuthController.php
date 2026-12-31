<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tujuan default mahasiswa setelah login bila tidak ada halaman tujuan (intended):
     * belum pernah mengajukan -> langsung ke form pengajuan surat magang;
     * sudah punya pengajuan -> dashboard.
     */
    private function mahasiswaLanding(User $user): string
    {
        return $user->applications()->exists()
            ? route('dashboard')
            : route('pengajuan.create');
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isStaff()
                ? redirect()->route('admin.dashboard')
                : redirect()->intended($this->mahasiswaLanding(Auth::user()));
        }

        $googleConfigured = filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));

        return view('auth.login', compact('googleConfigured'));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! $user->isMahasiswa()) {
            if ($user && $user->isStaff()) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Akun Admin/Administrasi harus masuk melalui Portal Login Admin.']);
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi tidak cocok.']);
        }

        if (empty($user->password)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun ini terdaftar melalui Google. Silakan gunakan tombol "Masuk dengan Google".']);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi tidak cocok.']);
        }

        $request->session()->regenerate();

        return redirect()->intended($this->mahasiswaLanding($user))
            ->with('success', 'Selamat datang kembali, '.Auth::user()->name.'!');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isStaff()
                ? redirect()->route('admin.dashboard')
                : redirect()->intended($this->mahasiswaLanding(Auth::user()));
        }

        $googleConfigured = filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));

        return view('auth.register', compact('googleConfigured'));
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'nim' => ['nullable', 'string', 'max:50'],
            'asal_instansi' => ['required', 'string', 'max:255'],
            'jurusan' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan login.',
            'asal_instansi.required' => 'Asal sekolah / universitas wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'nim' => $data['nim'] ?? null,
            'asal_instansi' => $data['asal_instansi'],
            'jurusan' => $data['jurusan'] ?? null,
            'no_hp' => $data['no_hp'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'mahasiswa',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended($this->mahasiswaLanding($user))
            ->with('success', 'Pendaftaran berhasil! Selamat datang di Surma, '.$user->name.'. Langsung buat pengajuan surat magangmu.');
    }

    public function showAdminLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isStaff()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        return view('auth.admin-login');
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email admin wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! $user->isStaff()) {
            if ($user && $user->isMahasiswa()) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Akun mahasiswa harus masuk melalui halaman Login Mahasiswa.']);
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Kredensial admin tidak valid.']);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi tidak cocok.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'))
            ->with('success', 'Login berhasil sebagai '.$user->roleLabel().'.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $wasStaff = Auth::user()?->isStaff() ?? false;

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($wasStaff ? 'admin.login' : 'login')
            ->with('success', 'Anda telah keluar dari sistem.');
    }
}
