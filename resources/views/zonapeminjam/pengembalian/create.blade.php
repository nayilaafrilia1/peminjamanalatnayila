@extends('layouts.apppeminjam')

@section('title', 'Tambah Pengembalian')

@section('judul', 'Tambah Pengembalian')

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('pengembalian.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Peminjaman</label>
                <select name="peminjaman_id" class="form-control" required>
                    <option value="">-- Pilih Peminjaman --</option>

                    @foreach($peminjamans as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->user->name ?? '-' }} - {{ $item->alat->nama_alat ?? '-' }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="form-group mt-2">
                <label>Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" class="form-control" required>
            </div>

            <div class="form-group mt-2">
                <label>Kondisi</label>
                <select name="kondisi" class="form-control" required>
                    <option value="baik">Baik</option>
                    <option value="rusak">Rusak</option>
                </select>
            </div>

            <div class="form-group mt-2">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3"></textarea>
            </div>

            <div class="mt-3">
                <button class="btn btn-success">
                    <i class="fas fa-save"></i> Simpan
                </button>

                <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</div>

@endsection