<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Alat;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with('user')->latest()->get();
        return view('user.peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $users = User::where('role', 'peminjam')->get();
        $alats = Alat::where('stok', '>', 0)->get();

        return view('user.peminjaman.create', compact('users', 'alats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'tanggal_pinjam' => 'required',
            'alat_id' => 'required',
            'jumlah' => 'required|numeric|min:1'
        ]);

        DB::transaction(function () use ($request) {

            // 1. cek stok
            $alat = Alat::findOrFail($request->alat_id);

            if ($alat->stok < $request->jumlah) {
                abort(400, 'Stok tidak cukup');
            }

            // 2. buat peminjaman
            $peminjaman = Peminjaman::create([
                'user_id' => $request->user_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'status' => 'dipinjam'
            ]);

            // 3. detail peminjaman
            DetailPeminjaman::create([
                'peminjaman_id' => $peminjaman->id,
                'alat_id' => $request->alat_id,
                'jumlah' => $request->jumlah
            ]);

            // 4. kurangi stok alat
            $alat->stok -= $request->jumlah;

            if ($alat->stok == 0) {
                $alat->status = 'dipinjam';
            }

            $alat->save();
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil dibuat');
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with('user', 'detail.alat')->findOrFail($id);
        return view('user.peminjaman.show', compact('peminjaman'));
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        return view('user.peminjaman.edit', compact('peminjaman'));
    }

    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $request->status
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil diupdate');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::with('detail')->findOrFail($id);

        // kembalikan stok
        foreach ($peminjaman->detail as $detail) {
            $alat = Alat::find($detail->alat_id);
            if ($alat) {
                $alat->stok += $detail->jumlah;
                $alat->status = 'tersedia';
                $alat->save();
            }
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data berhasil dihapus');
    }
}