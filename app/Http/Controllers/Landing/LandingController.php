<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;

use App\Models\Alat;
use App\Models\Kategori;

class LandingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HOME
    |--------------------------------------------------------------------------
    */
    public function home()
    {
        $alatTerbaru = Alat::latest()
                            ->take(6)
                            ->get();

        return view('landing.home', compact(
            'alatTerbaru'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | TENTANG
    |--------------------------------------------------------------------------
    */
    public function tentang()
    {
        return view('landing.tentang');
    }

    /*
    |--------------------------------------------------------------------------
    | KONTAK
    |--------------------------------------------------------------------------
    */
    public function kontak()
    {
        return view('landing.kontak');
    }

    /*
    |--------------------------------------------------------------------------
    | DAFTAR ALAT
    |--------------------------------------------------------------------------
    */
    public function daftaralat()
    {
        $alats = Alat::latest()->paginate(9);

        return view('landing.daftaralat', compact(
            'alats'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL ALAT
    |--------------------------------------------------------------------------
    */
    public function detailalat($id)
    {
        $alat = Alat::findOrFail($id);

        return view('landing.detailalat', compact(
            'alat'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | KATEGORI
    |--------------------------------------------------------------------------
    */
    public function kategori($id)
    {
        $kategori = Kategori::findOrFail($id);

        $alats = Alat::where('kategori_id', $id)
                    ->latest()
                    ->get();

        return view('landing.kategori', compact(
            'kategori',
            'alats'
        ));
    }
}