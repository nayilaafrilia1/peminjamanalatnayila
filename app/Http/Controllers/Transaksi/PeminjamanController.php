<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    /*
    |------------------------------------------
    | INDEX (TAMBAH PEMINJAM TANPA MERUSAK USER)
    |------------------------------------------
    */
    public function index()
    {
        $user = Auth::guard('web')->user();

        if (!$user) {
            abort(403);
        }

        $query = Peminjaman::with('user', 'alat');

        if ($user->role === 'admin') {

            $peminjamans = $query->latest()->get();

            return view('user.peminjaman.index', compact('peminjamans'));

        } elseif ($user->role === 'petugas') {

            $peminjamans = $query
                ->whereIn('status', ['pending','dipinjam','dikembalikan'])
                ->latest()
                ->get();

            return view('user.peminjaman.index', compact('peminjamans'));

        } 
        // 🔥 TAMBAHAN PEMINJAM (TIDAK MERUSAK ADMIN/PETUGAS)
        else {

            $peminjamans = $query
                ->where('user_id', $user->id)
                ->latest()
                ->get();

            return view('zonapeminjam.peminjaman.index', compact('peminjamans'));
        }
    }

    /*
    |------------------------------------------
    | CREATE (TAMBAH PEMINJAM)
    |------------------------------------------
    */
    public function create()
    {
        $user = Auth::guard('web')->user();

        if (!$user) {
            abort(403);
        }

        // 🔥 PEMINJAM
        if ($user->role === 'peminjam') {

            $alats = Alat::where('stok', '>', 0)->get();

            return view('zonapeminjam.peminjaman.create', compact('alats'));
        }

        // ADMIN / PETUGAS (TIDAK DIUBAH)
        $users = User::where('role', 'peminjam')->get();
        $alats = Alat::all();

        return view('user.peminjaman.create', compact('users', 'alats'));
    }

    /*
    |------------------------------------------
    | SHOW (TAMBAH PEMINJAM)
    |------------------------------------------
    */
    public function show($id)
    {
        $user = Auth::guard('web')->user();

        $peminjaman = Peminjaman::with('user','alat')->findOrFail($id);

        // PEMINJAM
        if ($user->role === 'peminjam') {

            if ($peminjaman->user_id !== $user->id) {
                abort(403);
            }

            return view('zonapeminjam.peminjaman.show', compact('peminjaman'));
        }

        // ADMIN / PETUGAS (TIDAK DIUBAH)
        return view('user.peminjaman.show', compact('peminjaman'));
    }

    /*
    |------------------------------------------
    | STORE (TIDAK DIUBAH)
    |------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'alat_id' => 'required',
            'tanggal_pinjam' => 'required',
            'tanggal_kembali' => 'required',
            'jumlah' => 'required|numeric|min:1',
        ]);

        DB::transaction(function () use ($request) {

            $alat = Alat::findOrFail($request->alat_id);

            if ($alat->stok < $request->jumlah) {
                abort(400, 'Stok tidak cukup');
            }

            Peminjaman::create([
                'user_id' => $request->user_id,
                'alat_id' => $request->alat_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'jumlah' => $request->jumlah,
                'status' => 'pending'
            ]);

            $alat->stok -= $request->jumlah;

            if ($alat->stok <= 0) {
                $alat->stok = 0;
                $alat->status = 'dipinjam';
            }

            $alat->save();
        });

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil');
    }

    /*
    |------------------------------------------
    | EDIT / UPDATE / DELETE / APPROVE / REJECT
    | (TIDAK DIUBAH SAMA SEKALI)
    |------------------------------------------
    */

    public function edit($id) { /* tetap */ }

    public function update(Request $request, $id) { /* tetap */ }

    public function destroy($id) { /* tetap */ }

    public function approve($id) { /* tetap */ }

    public function reject($id) { /* tetap */ }

    public function laporan() { /* tetap */ }

    public function cetak() { /* tetap */ }
}