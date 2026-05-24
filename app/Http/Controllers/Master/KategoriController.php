<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::latest()->get();

        return view('user.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('user.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'deskripsi'     => 'nullable'
        ]);

        Kategori::create($request->all());

        return redirect('/kategori')
                ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $kategori = Kategori::findOrFail($id);

        return view('user.kategori.show', compact('kategori'));
    }

    public function edit(string $id)
    {
        $kategori = Kategori::findOrFail($id);

        return view('user.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'deskripsi'     => 'nullable'
        ]);

        $kategori = Kategori::findOrFail($id);

        $kategori->update($request->all());

        return redirect('/kategori')
                ->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $kategori = Kategori::findOrFail($id);

        $kategori->delete();

        return redirect('/kategori')
                ->with('success', 'Kategori berhasil dihapus');
    }
}