@extends('layouts.appuser')

@section('title', 'Laporan Peminjaman')

@section('judul', 'Laporan Peminjaman')

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ url('/cetakpeminjaman') }}"
           target="_blank"
           class="btn btn-danger">

            <i class="fas fa-print"></i>
            Cetak Laporan

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Alat</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @foreach($peminjamans as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->user->name }}</td>

                    <td>{{ $item->alat->nama_alat }}</td>

                    <td>{{ $item->tanggal_pinjam }}</td>

                    <td>{{ $item->tanggal_kembali }}</td>

                    <td>{{ $item->jumlah }}</td>

                    <td>{{ $item->status }}</td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection