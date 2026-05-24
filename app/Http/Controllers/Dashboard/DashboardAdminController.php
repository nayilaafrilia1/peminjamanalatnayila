<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\LogActivity;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $totalUser          = User::count();
        $totalKategori      = Kategori::count();
        $totalAlat          = Alat::count();
        $totalPeminjaman    = Peminjaman::count();
        $totalPengembalian  = Pengembalian::count();

        $logActivities = LogActivity::latest()
                            ->take(5)
                            ->get();

        return view('user.dashboard.dashboardadmin', compact(
            'totalUser',
            'totalKategori',
            'totalAlat',
            'totalPeminjaman',
            'totalPengembalian',
            'logActivities'
        ));
    }
}