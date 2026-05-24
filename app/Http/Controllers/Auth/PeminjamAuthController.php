<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\LogActivity;

class PeminjamAuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN LOGIN PEMINJAM
    |--------------------------------------------------------------------------
    */
    public function login()
    {
        return view('auth.loginpeminjam');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES LOGIN PEMINJAM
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

            if (auth()->user()->role != 'peminjam') {

                Auth::logout();

                return redirect('/loginpeminjam')
                        ->with('error', 'Akun bukan peminjam');
            }

            /*
            |--------------------------------------------------------------------------
            | LOG ACTIVITY
            |--------------------------------------------------------------------------
            */
            LogActivity::create([
                'user_id'   => auth()->id(),
                'aktivitas' => 'Login Peminjam',
            ]);

            return redirect('/dashboardpeminjam')
                    ->with('success', 'Login Berhasil');
        }

        return redirect('/loginpeminjam')
                ->with('error', 'Username atau Password Salah');
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN REGISTER
    |--------------------------------------------------------------------------
    */
    public function register()
    {
        return view('auth.registerpeminjam');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES REGISTER
    |--------------------------------------------------------------------------
    */
    public function registerproses(Request $request)
    {
        $request->validate([
            'nama'      => 'required',
            'username'  => 'required|unique:users,username',
            'password'  => 'required|min:6',
        ]);

        $user = User::create([
            'nama'      => $request->nama,
            'username'  => $request->username,
            'password'  => Hash::make($request->password),
            'role'      => 'peminjam',
        ]);

        /*
        |--------------------------------------------------------------------------
        | LOG ACTIVITY
        |--------------------------------------------------------------------------
        */
        LogActivity::create([
            'user_id'   => $user->id,
            'aktivitas' => 'Register akun peminjam',
        ]);

        return redirect('/loginpeminjam')
                ->with('success', 'Register Berhasil');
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
                'aktivitas' => 'Logout Peminjam',
            ]);
        }

        Auth::logout();

        return redirect('/loginpeminjam')
                ->with('success', 'Logout Berhasil');
    }
}