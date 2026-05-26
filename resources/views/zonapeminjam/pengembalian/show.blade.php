@extends('layouts.apppeminjam')

@section('title', 'Detail Pengembalian')

@section('judul', 'Detail Pengembalian')

@section('content')

<div class="card">

    <div class="card-body">

        <table class="table table-bordered">

            <tr>
                <th width="200">Peminjam</th>
                <td>{{ $pengembalian->peminjaman->user->name ?? '-' }}</td>
            </tr>

            <tr>
                <th>Alat</th>
                <td>{{ $pengembalian->peminjaman->alat->nama_alat ?? '-' }}</td>
            </tr>

            <tr>
                <th>Tanggal Kembali</th>
                <td>{{ $pengembalian->tanggal_kembali }}</td>
            </tr>

            <tr>
                <th>Denda</th>
                <td>Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}</td>
            </tr>

            <tr>
                <th>Kondisi</th>
                <td>
                    @if($pengembalian->kondisi == 'baik')
                        <span class="badge bg-success">Baik</span>
                    @else
                        <span class="badge bg-danger">Rusak</span>
                    @endif
                </td>
            </tr>

            <tr>
                <th>Keterangan</th>
                <td>{{ $pengembalian->keterangan ?? '-' }}</td>
            </tr>

        </table>

        <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </div>

</div>

@endsection