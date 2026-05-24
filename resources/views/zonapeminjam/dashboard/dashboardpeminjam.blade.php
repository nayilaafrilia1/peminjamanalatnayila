@extends('layouts.apppeminjam')

@section('title', 'Dashboard Peminjam')

@section('content')

<div class="content-header">
    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">
                <h1 class="m-0">
                    Dashboard Peminjam
                </h1>
            </div>

        </div>

    </div>
</div>

<section class="content">

    <div class="container-fluid">

        <div class="row">

            <div class="col-lg-4 col-12">

                <div class="small-box bg-primary">

                    <div class="inner">
                        <h3>{{ $totalPeminjaman }}</h3>
                        <p>Total Peminjaman</p>
                    </div>

                    <div class="icon">
                        <i class="fas fa-handshake"></i>
                    </div>

                </div>

            </div>

            <div class="col-lg-4 col-12">

                <div class="small-box bg-success">

                    <div class="inner">
                        <h3>{{ $peminjamanDipinjam }}</h3>
                        <p>Sedang Dipinjam</p>
                    </div>

                    <div class="icon">
                        <i class="fas fa-box"></i>
                    </div>

                </div>

            </div>

            <div class="col-lg-4 col-12">

                <div class="small-box bg-warning">

                    <div class="inner">
                        <h3>{{ $peminjamanSelesai }}</h3>
                        <p>Peminjaman Selesai</p>
                    </div>

                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>

                </div>

            </div>

        </div>

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">
                    Riwayat Peminjaman Terbaru
                </h3>
            </div>

            <div class="card-body table-responsive p-0">

                <table class="table table-hover text-nowrap">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Alat</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($riwayatPeminjaman as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->alat->nama_alat ?? '-' }}</td>

                            <td>{{ $item->tanggal_pinjam }}</td>

                            <td>

                                @if($item->status == 'pending')
                                    <span class="badge badge-warning">
                                        Pending
                                    </span>
                                @elseif($item->status == 'dipinjam')
                                    <span class="badge badge-primary">
                                        Dipinjam
                                    </span>
                                @elseif($item->status == 'selesai')
                                    <span class="badge badge-success">
                                        Selesai
                                    </span>
                                @else
                                    <span class="badge badge-danger">
                                        Ditolak
                                    </span>
                                @endif

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada data peminjaman
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</section>

@endsection