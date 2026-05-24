<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class DashboardPeminjamController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | TOTAL PEMINJAMAN
        |--------------------------------------------------------------------------
        */

        $totalPeminjaman = Peminjaman::where('user_id', $userId)
                                ->count();

        /*
        |--------------------------------------------------------------------------
        | STATUS DIPINJAM
        |--------------------------------------------------------------------------
        */

        $peminjamanDipinjam = Peminjaman::where('user_id', $userId)
                                    ->where('status', 'dipinjam')
                                    ->count();

        /*
        |--------------------------------------------------------------------------
        | STATUS SELESAI
        |--------------------------------------------------------------------------
        */

        $peminjamanSelesai = Peminjaman::where('user_id', $userId)
                                    ->where('status', 'selesai')
                                    ->count();

        /*
        |--------------------------------------------------------------------------
        | RIWAYAT PEMINJAMAN
        |--------------------------------------------------------------------------
        */

        $riwayatPeminjaman = Peminjaman::with('alat')
                                ->where('user_id', $userId)
                                ->latest()
                                ->take(5)
                                ->get();

        return view(
            'zonapeminjam.dashboard.dashboardpeminjam',
            compact(
                'totalPeminjaman',
                'peminjamanDipinjam',
                'peminjamanSelesai',
                'riwayatPeminjaman'
            )
        );
    }
}