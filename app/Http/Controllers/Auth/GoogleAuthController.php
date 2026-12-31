<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    private function isConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    public function redirect(Request $request): RedirectResponse
    {
        if (! $this->isConfigured()) {
            $route = Auth::check() ? 'profil' : 'login';

            return redirect()->route($route)->with(
                'warning',
                'Integrasi Google OAuth belum dikonfigurasi. Silakan isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET pada file .env terlebih dahulu.'
            );
        }

        // Remember if this was an account-linking request
        if (Auth::check()) {
            $request->session()->put('google_auth_mode', 'connect');
        } else {
            $request->session()->put('google_auth_mode', 'login');
        }

        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        if (! $this->isConfigured()) {
            return redirect()->route('login')->with(
                'warning',
                'Integrasi Google OAuth belum dikonfigurasi pada server.'
            );
        }

        $mode = $request->session()->pull('google_auth_mode', 'login');

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            report($e);
            $fallbackRoute = $mode === 'connect' && Auth::check() ? 'profil' : 'login';

            return redirect()->route($fallbackRoute)->with(
                'error',
                'Gagal terhubung dengan akun Google. Pastikan kredensial OAuth dan Redirect URI sudah sesuai.'
            );
        }

        $googleId = $googleUser->getId();
        $googleEmail = $googleUser->getEmail();
        $googleName = $googleUser->getName() ?: ($googleUser->getNickname() ?: 'Mahasiswa');
        $googleAvatar = $googleUser->getAvatar();

        // Pengaman: tanpa ID/email dari Google, jangan sampai membuat user tidak valid (error 500).
        $isConnecting = $mode === 'connect' && Auth::check();
        if (! filled($googleId) || (! $isConnecting && ! filled($googleEmail))) {
            return redirect()->route($isConnecting ? 'profil' : 'login')->with(
                'error',
                'Akun Google tidak mengirim data email yang dibutuhkan. Pastikan izin email/profile diberikan, lalu coba lagi.'
            );
        }

        // Mode: linking Google account while logged in
        if ($mode === 'connect' && Auth::check()) {
            /** @var User $currentUser */
            $currentUser = Auth::user();

            $existing = User::where('google_id', $googleId)
                ->where('id', '!=', $currentUser->id)
                ->first();

            if ($existing) {
                return redirect()->route('profil')->with(
                    'error',
                    'Akun Google ini sudah terhubung dengan pengguna lain.'
                );
            }

            $currentUser->update([
                'google_id' => $googleId,
                'avatar' => $googleAvatar ?: $currentUser->avatar,
                'email_verified_at' => $currentUser->email_verified_at ?? now(),
            ]);

            return redirect()->route('profil')->with(
                'success',
                'Akun Google ('.$googleEmail.') berhasil terhubung langsung ke profil Anda!'
            );
        }

        // Mode: login / auto-register / auto-connect via Google
        $user = User::where('google_id', $googleId)->first();

        if (! $user && $googleEmail) {
            $user = User::where('email', $googleEmail)->first();

            if ($user) {
                if ($user->isStaff()) {
                    return redirect()->route('admin.login')->with(
                        'warning',
                        'Email tersebut terdaftar sebagai '.$user->roleLabel().'. Silakan login menggunakan Portal Admin.'
                    );
                }

                // Auto-connect existing student account with Google
                $user->update([
                    'google_id' => $googleId,
                    'avatar' => $googleAvatar ?: $user->avatar,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ]);
            }
        }

        if (! $user) {
            $user = User::create([
                'name' => $googleName,
                'email' => $googleEmail,
                'google_id' => $googleId,
                'avatar' => $googleAvatar,
                'role' => 'mahasiswa',
                'password' => null,
                'email_verified_at' => now(),
            ]);
        } else {
            if ($user->isStaff()) {
                return redirect()->route('admin.login')->with(
                    'warning',
                    'Akun staff/admin tidak diizinkan masuk melalui login Google mahasiswa.'
                );
            }

            if ($googleAvatar && $user->avatar !== $googleAvatar) {
                $user->update(['avatar' => $googleAvatar]);
            }
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        // Sama seperti login biasa: hormati intended (mis. beranda/form pengajuan),
        // bila tidak ada tujuan pakai dashboard, atau langsung form pengajuan bila baru.
        $default = $user->applications()->exists() ? route('dashboard') : route('pengajuan.create');

        return redirect()->intended($default)
            ->with('success', 'Berhasil masuk dan terhubung dengan akun Google sebagai '.$user->name.'.');
    }

    public function disconnect(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (empty($user->password)) {
            return redirect()->route('profil')->with(
                'warning',
                'Anda belum mengatur kata sandi lokal. Silakan buat kata sandi terlebih dahulu sebelum memutus koneksi Google.'
            );
        }

        $user->update(['google_id' => null]);

        return redirect()->route('profil')->with(
            'success',
            'Koneksi akun Google berhasil diputuskan.'
        );
    }
}
