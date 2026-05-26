@extends('layouts.appuser')

@section('title', 'Laporan Pengembalian')

@section('judul', 'Laporan Pengembalian')

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ url('/cetakpengembalian') }}"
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
                    <th>Tanggal Pengembalian</th>
                    <th>Keterlambatan</th>
                    <th>Denda</th>
                    <th>Kondisi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($pengembalians as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->peminjaman->user->name }}</td>

                    <td>{{ $item->tanggal_pengembalian }}</td>

                    <td>{{ $item->keterlambatan }} Hari</td>

                    <td>Rp {{ number_format($item->denda,0,',','.') }}</td>

                    <td>{{ $item->kondisi_kembali }}</td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection