@extends('layouts.apppeminjam')

@section('title', 'Detail Peminjaman')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Detail Peminjaman</h3>
    </div>

    <div class="card-body">

        <p>
            <b>Peminjam:</b>
            {{ $peminjaman->user->name }}
        </p>

        <p>
            <b>Tanggal Pinjam:</b>
            {{ $peminjaman->tanggal_pinjam }}
        </p>

        <p>
            <b>Tanggal Kembali:</b>
            {{ $peminjaman->tanggal_kembali ?? '-' }}
        </p>

        <p>
            <b>Status:</b>
            {{ $peminjaman->status }}
        </p>

        <hr>

        <h5>Detail Alat</h5>

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>Alat</th>
                    <th>Jumlah</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>{{ $peminjaman->alat->nama_alat }}</td>
                    <td>{{ $peminjaman->jumlah }}</td>
                </tr>
            </tbody>

        </table>

    </div>

    <div class="card-footer">

        <a href="{{ url('/peminjaman') }}"
           class="btn btn-secondary">

            Kembali

        </a>

    </div>

</div>

@endsection