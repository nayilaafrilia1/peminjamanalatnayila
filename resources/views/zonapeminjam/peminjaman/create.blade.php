@extends('layouts.apppeminjam')

@section('title', 'Pinjam Alat')

@section('judul', 'Pinjam Alat')

@section('content')

<div class="card card-primary">

    <div class="card-header">
        <h3>Form Peminjaman</h3>
    </div>

    <form action="{{ route('peminjaman.store') }}" method="POST">

        @csrf

        <div class="card-body">

            <div class="form-group">
                <label>Alat</label>

                <select name="alat_id" class="form-control" required>

                    <option value="">-- Pilih Alat --</option>

                    @foreach($alats as $alat)
                        <option value="{{ $alat->id }}">
                            {{ $alat->nama_alat }} (Stok: {{ $alat->stok }})
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" class="form-control" min="1" required>
            </div>

            <input type="hidden" name="user_id" value="{{ auth()->id() }}">

        </div>

        <div class="card-footer">
            <button class="btn btn-primary">
                Pinjam
            </button>
        </div>

    </form>

</div>

@endsection