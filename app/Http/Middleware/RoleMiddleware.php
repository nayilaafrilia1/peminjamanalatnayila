<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // 🔒 cek login (lebih aman pakai request user)
        if (!auth()->check()) {
            return redirect()->route('auth.user.login');
        }

        $user = auth()->user();

        // 🔒 pastikan role ada
        if (!$user || !$user->role) {
            abort(403, 'Role tidak ditemukan');
        }

        // 🔄 normalisasi role
        $userRole = strtolower(trim($user->role));
        $allowedRoles = array_map(fn ($role) => strtolower(trim($role)), $roles);

        // 🚫 cek akses
        if (!in_array($userRole, $allowedRoles)) {
            abort(403, 'Anda tidak punya akses');
        }

        return $next($request);
    }
}