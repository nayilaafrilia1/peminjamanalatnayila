@extends('layouts.appuser')

@section('title', 'Edit Peminjaman')

@section('content')

<div class="card card-warning">

    <div class="card-header">
        <h3>Edit Peminjaman</h3>
    </div>

    <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="form-group">
                <label>Status</label>

                <select name="status" class="form-control">

                    <option value="dipinjam" {{ $peminjaman->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="dikembalikan" {{ $peminjaman->status == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>

                </select>

            </div>

            <div class="form-group">
                <label>Tanggal Kembali</label>
                <input type="date"
                       name="tanggal_kembali"
                       value="{{ $peminjaman->tanggal_kembali }}"
                       class="form-control">
            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-warning">Update</button>
        </div>

    </form>

</div>

@endsection