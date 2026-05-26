<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengembalian;
use App\Models\Peminjaman;

class PengembalianController extends Controller
{
    /*
    |----------------------------------------------------------------------
    | INDEX (TAMBAH PEMINJAM)
    |----------------------------------------------------------------------
    */
    public function index()
    {
        $user = Auth::guard('web')->user();

        if (!$user) {
            abort(403, 'User tidak login');
        }

        // ADMIN & PETUGAS (TETAP)
        if ($user->role === 'admin' || $user->role === 'petugas') {

            $pengembalians = Pengembalian::with('peminjaman.user')
                ->latest()
                ->get();

            return view('user.pengembalian.index', compact('pengembalians'));
        }

        // 🔥 TAMBAHAN PEMINJAM
        $pengembalians = Pengembalian::with('peminjaman.user')
            ->whereHas('peminjaman', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->latest()
            ->get();

        return view('zonapeminjam.pengembalian.index', compact('pengembalians'));
    }

    /*
    |----------------------------------------------------------------------
    | CREATE (TETAP ADMIN/PETUGAS)
    |----------------------------------------------------------------------
    */
    public function create()
    {
        $user = Auth::guard('web')->user();

        if (!$user || !in_array($user->role, ['admin', 'petugas'])) {
            abort(403, 'Tidak punya akses');
        }

        $peminjamans = Peminjaman::with('user')
            ->where('status', 'dipinjam')
            ->latest()
            ->get();

        return view('user.pengembalian.create', compact('peminjamans'));
    }

    /*
    |----------------------------------------------------------------------
    | STORE (TETAP)
    |----------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required',
            'tanggal_pengembalian' => 'required',
            'kondisi_kembali' => 'required',
        ]);

        $user = Auth::guard('web')->user();

        if (!$user || !in_array($user->role, ['admin', 'petugas'])) {
            abort(403);
        }

        $peminjaman = Peminjaman::findOrFail($request->peminjaman_id);

        $denda = 0;
        $keterlambatan = 0;

        if (now()->gt($peminjaman->tanggal_kembali)) {

            $keterlambatan = now()->diffInDays($peminjaman->tanggal_kembali);

            $denda = $keterlambatan * 5000;
        }

        Pengembalian::create([
            'peminjaman_id' => $request->peminjaman_id,
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'keterlambatan' => $keterlambatan,
            'denda' => $denda,
            'kondisi_kembali' => $request->kondisi_kembali,
        ]);

        $peminjaman->update([
            'status' => 'dikembalikan'
        ]);

        return redirect()->route('pengembalian.index')
            ->with('success', 'Pengembalian berhasil');
    }

    /*
    |----------------------------------------------------------------------
    | SHOW (TAMBAH PEMINJAM VIEW)
    |----------------------------------------------------------------------
    */
    public function show($id)
    {
        $user = Auth::guard('web')->user();

        if (!$user) {
            abort(403);
        }

        $pengembalian = Pengembalian::with('peminjaman.user')->findOrFail($id);

        // 🔥 PEMINJAM
        if ($user->role === 'peminjam') {

            if ($pengembalian->peminjaman->user_id !== $user->id) {
                abort(403);
            }

            return view('zonapeminjam.pengembalian.show', compact('pengembalian'));
        }

        // ADMIN / PETUGAS (TETAP)
        return view('user.pengembalian.show', compact('pengembalian'));
    }

    /*
    |----------------------------------------------------------------------
    | EDIT / UPDATE / DELETE / LAPORAN / CETAK (TETAP)
    |----------------------------------------------------------------------
    */

    public function edit($id) { /* tetap */ }

    public function update(Request $request, $id) { /* tetap */ }

    public function destroy($id) { /* tetap */ }

    public function laporan() { /* tetap */ }

    public function cetak() { /* tetap */ }
}