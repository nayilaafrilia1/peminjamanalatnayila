@extends('layouts.appuser')

@section('title', 'Tambah Peminjaman')

@section('judul', 'Tambah Peminjaman')

@section('content')

<div class="card card-primary">

    <div class="card-header">
        <h3 class="card-title">Form Peminjaman</h3>
    </div>

    <form action="{{ route('peminjaman.store') }}" method="POST">

        @csrf

        <div class="card-body">

            <div class="form-group">
                <label>Peminjam</label>
                <select name="user_id" class="form-control">
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" class="form-control">
            </div>

            <div class="form-group">
                <label>Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" class="form-control">
            </div>

            <div class="form-group">
                <label>Alat</label>
                <select name="alat_id" class="form-control">
                    @foreach($alats as $alat)
                        <option value="{{ $alat->id }}">
                            {{ $alat->nama_alat }} (Stok: {{ $alat->stok }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" class="form-control">
            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-primary">Simpan</button>
        </div>

    </form>

</div>

@endsection