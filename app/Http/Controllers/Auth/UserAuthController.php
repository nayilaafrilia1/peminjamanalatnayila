<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LogActivity;

class UserAuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN LOGIN
    |--------------------------------------------------------------------------
    */
    public function login()
    {
        return view('auth.loginuser');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES LOGIN
    |--------------------------------------------------------------------------
    */
    public function loginproses(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::guard('web')->attempt($credentials)) {

            // 🔥 penting: regenerate session biar tidak 403 / session error
            $request->session()->regenerate();

            $user = Auth::guard('web')->user();

            // log aktivitas
            LogActivity::create([
                'user_id' => $user->id,
                'aktivitas' => 'Login ke sistem',
            ]);

            // 🔥 redirect berdasarkan role
            if ($user->role === 'admin') {
                return redirect('/dashboardadmin')
                    ->with('success', 'Login Admin Berhasil');
            }

            if ($user->role === 'petugas') {
                return redirect('/dashboardpetugas')
                    ->with('success', 'Login Petugas Berhasil');
            }

            if ($user->role === 'peminjam') {
                return redirect('/dashboardpeminjam')
                    ->with('success', 'Login Peminjam Berhasil');
            }

            // kalau role tidak valid
            Auth::guard('web')->logout();

            return redirect('/loginuser')
                ->with('error', 'Role tidak dikenali');
        }

        return redirect('/loginuser')
            ->with('error', 'Username atau Password Salah');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */
    public function logout()
    {
        $user = Auth::guard('web')->user();

        if ($user) {
            LogActivity::create([
                'user_id' => $user->id,
                'aktivitas' => 'Logout dari sistem',
            ]);
        }

        Auth::guard('web')->logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/loginuser')
            ->with('success', 'Logout Berhasil');
    }
}