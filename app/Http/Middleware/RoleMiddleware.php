<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // 🔒 cek login
        if (!Auth::check()) {
            return redirect('/loginuser');
        }

        $user = Auth::user();

        // 🔒 pastikan role ada
        if (empty($user->role)) {
            abort(403, 'Akun tidak memiliki role');
        }

        // 🔄 normalisasi role user
        $userRole = strtolower(trim($user->role));

        // 🔄 normalisasi role yang diizinkan
        $allowedRoles = array_map(function ($role) {
            return strtolower(trim($role));
        }, $roles);

        // 🚫 cek akses
        if (!in_array($userRole, $allowedRoles)) {
            abort(403, 'Anda tidak punya akses');
        }

        return $next($request);
    }
}