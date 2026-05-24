<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;

use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class DashboardPetugasController extends Controller
{
    public function index()
    {
        $totalAlat          = Alat::count();

        $totalPeminjaman    = Peminjaman::where('status', 'approved')
                                    ->count();

        $totalPengembalian  = Pengembalian::count();

        $peminjamanTerbaru = Peminjaman::latest()
                                ->take(5)
                                ->get();

        return view('user.dashboard.dashboardpetugas', compact(
            'totalAlat',
            'totalPeminjaman',
            'totalPengembalian',
            'peminjamanTerbaru'
        ));
    }
}