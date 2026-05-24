<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\LogActivity;

class UserAuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN LOGIN USER
    |--------------------------------------------------------------------------
    */
    public function login()
    {
        return view('auth.loginuser');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES LOGIN USER
    |--------------------------------------------------------------------------
    */
    public function loginproses(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $data = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::guard('web')->attempt($data)) {

            /*
            |--------------------------------------------------------------------------
            | LOG ACTIVITY
            |--------------------------------------------------------------------------
            */
            LogActivity::create([
                'user_id'   => auth()->id(),
                'aktivitas' => 'Login ke sistem',
            ]);

            /*
            |--------------------------------------------------------------------------
            | REDIRECT BERDASARKAN ROLE
            |--------------------------------------------------------------------------
            */
            if (auth()->user()->role == 'admin') {

                return redirect('/dashboardadmin')
                        ->with('success', 'Login Admin Berhasil');

            } elseif (auth()->user()->role == 'petugas') {

                return redirect('/dashboardpetugas')
                        ->with('success', 'Login Petugas Berhasil');
            }

            Auth::logout();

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
        if (auth()->check()) {

            LogActivity::create([
                'user_id'   => auth()->id(),
                'aktivitas' => 'Logout dari sistem',
            ]);
        }

        Auth::logout();

        return redirect('/loginuser')
                ->with('success', 'Logout Berhasil');
    }
}