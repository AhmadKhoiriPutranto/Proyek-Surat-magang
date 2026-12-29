<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            if (in_array('admin', $roles, true) || in_array('administrasi', $roles, true)) {
                return redirect()->route('admin.login');
            }

            return redirect()->route('login');
        }

        if (! in_array($user->role, $roles, true)) {
            if ($user->isStaff()) {
                return redirect()->route('admin.dashboard')
                    ->with('warning', 'Anda sedang login sebagai '.$user->roleLabel().'. Dialihkan ke Portal Admin.');
            }

            return redirect()->route('dashboard')
                ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        return $next($request);
    }
}
