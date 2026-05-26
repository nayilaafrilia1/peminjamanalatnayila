@extends('layouts.apppeminjam')

@section('title', 'Edit Alat')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <h1>Edit Alat</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <div class="card card-warning">

            <div class="card-header">
                <h3 class="card-title">Form Edit Alat</h3>
            </div>

            <form action="{{ route('alat.update', $alat->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="card-body">

                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori_id" class="form-control">

                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}"
                                    {{ $alat->kategori_id == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nama Alat</label>
                        <input type="text" name="nama_alat" class="form-control"
                               value="{{ $alat->nama_alat }}">
                    </div>

                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control"
                               value="{{ $alat->stok }}">
                    </div>

                    <div class="form-group">
                        <label>Kondisi</label>
                        <select name="kondisi" class="form-control">
                            <option value="baik" {{ $alat->kondisi == 'baik' ? 'selected' : '' }}>Baik</option>
                            <option value="rusak ringan" {{ $alat->kondisi == 'rusak ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                            <option value="rusak berat" {{ $alat->kondisi == 'rusak berat' ? 'selected' : '' }}>Rusak Berat</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="tersedia" {{ $alat->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="dipinjam" {{ $alat->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                            <option value="rusak" {{ $alat->status == 'rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Foto Saat Ini</label>
                        <br>

                        @if($alat->foto)
                            <img src="{{ asset('uploads/alat/' . $alat->foto) }}"
                                 width="120"
                                 class="img-thumbnail">
                        @else
                            <span class="text-muted">Tidak ada foto</span>
                        @endif

                    </div>

                    <div class="form-group">
                        <label>Ganti Foto</label>
                        <input type="file" name="foto" class="form-control">
                    </div>

                </div>

                <div class="card-footer">

                    <button type="submit" class="btn btn-warning">Update</button>

                    <a href="{{ route('alat.index') }}" class="btn btn-secondary">Kembali</a>

                </div>

            </form>

        </div>

    </div>
</section>

@endsection