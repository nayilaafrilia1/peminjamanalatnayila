<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index()
    {
        $alats = Alat::with('kategori')->latest()->get();
        return view('user.alat.index', compact('alats'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('user.alat.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required',
            'nama_alat'   => 'required',
            'stok'        => 'required',
            'kondisi'     => 'required',
            'status'      => 'required',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png'
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {

            $file = $request->file('foto');

            $foto = uniqid().'_'.$file->getClientOriginalName();

            $file->move(public_path('uploads/alat'), $foto);
        }

        Alat::create([
            'kategori_id' => $request->kategori_id,
            'nama_alat'   => $request->nama_alat,
            'stok'        => $request->stok,
            'kondisi'     => $request->kondisi,
            'status'      => $request->status,
            'foto'        => $foto
        ]);

        return redirect('/alat')
            ->with('success', 'Data alat berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $alat = Alat::with('kategori')->findOrFail($id);
        return view('user.alat.show', compact('alat'));
    }

    public function edit(string $id)
    {
        $alat = Alat::findOrFail($id);
        $kategoris = Kategori::all();

        return view('user.alat.edit', compact('alat', 'kategoris'));
    }

    public function update(Request $request, string $id)
    {
        $alat = Alat::findOrFail($id);

        $request->validate([
            'kategori_id' => 'required',
            'nama_alat'   => 'required',
            'stok'        => 'required',
            'kondisi'     => 'required',
            'status'      => 'required',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png'
        ]);

        $data = [
            'kategori_id' => $request->kategori_id,
            'nama_alat'   => $request->nama_alat,
            'stok'        => $request->stok,
            'kondisi'     => $request->kondisi,
            'status'      => $request->status
        ];

        if ($request->hasFile('foto')) {

            // 🔥 hapus foto lama
            if ($alat->foto && file_exists(public_path('uploads/alat/'.$alat->foto))) {
                unlink(public_path('uploads/alat/'.$alat->foto));
            }

            $file = $request->file('foto');
            $foto = uniqid().'_'.$file->getClientOriginalName();

            $file->move(public_path('uploads/alat'), $foto);

            $data['foto'] = $foto;
        }

        $alat->update($data);

        return redirect('/alat')
            ->with('success', 'Data alat berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $alat = Alat::findOrFail($id);

        // 🔥 hapus file foto juga
        if ($alat->foto && file_exists(public_path('uploads/alat/'.$alat->foto))) {
            unlink(public_path('uploads/alat/'.$alat->foto));
        }

        $alat->delete();

        return redirect('/alat')
            ->with('success', 'Data alat berhasil dihapus');
    }
}