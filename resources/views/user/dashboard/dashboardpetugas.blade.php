{{-- resources/views/user/dashboard/dashboardpetugas.blade.php --}}

@extends('layouts.appuser')

@section('title','Dashboard Petugas')

@section('judul','Dashboard Petugas')

@section('content')

<div class="row">

    {{-- Total Alat --}}
    <div class="col-lg-4 col-6">

        <div class="small-box bg-info">

            <div class="inner">

                <h3>{{ $totalAlat ?? 0 }}</h3>

                <p>Total Alat</p>

            </div>

            <div class="icon">

                <i class="fas fa-tools"></i>

            </div>

            <a href="/alat" class="small-box-footer">

                Lihat Data
                <i class="fas fa-arrow-circle-right"></i>

            </a>

        </div>

    </div>

    {{-- Peminjaman --}}
    <div class="col-lg-4 col-6">

        <div class="small-box bg-success">

            <div class="inner">

                <h3>{{ $totalPeminjaman ?? 0 }}</h3>

                <p>Peminjaman</p>

            </div>

            <div class="icon">

                <i class="fas fa-book-reader"></i>

            </div>

            <a href="/peminjaman" class="small-box-footer">

                Lihat Data
                <i class="fas fa-arrow-circle-right"></i>

            </a>

        </div>

    </div>

    {{-- Pengembalian --}}
    <div class="col-lg-4 col-6">

        <div class="small-box bg-danger">

            <div class="inner">

                <h3>{{ $totalPengembalian ?? 0 }}</h3>

                <p>Pengembalian</p>

            </div>

            <div class="icon">

                <i class="fas fa-undo-alt"></i>

            </div>

            <a href="/pengembalian" class="small-box-footer">

                Lihat Data
                <i class="fas fa-arrow-circle-right"></i>

            </a>

        </div>

    </div>

</div>

{{-- Table --}}
<div class="card">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-list mr-1"></i>

            Data Peminjaman Terbaru

        </h3>

    </div>

    <div class="card-body table-responsive p-0">

        <table class="table table-hover text-nowrap">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Alat</th>
                    <th>Tanggal</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

                <tr>

                    <td>1</td>
                    <td>Ahmad</td>
                    <td>Proyektor</td>
                    <td>24 Mei 2026</td>

                    <td>
                        <span class="badge badge-success">
                            Approved
                        </span>
                    </td>

                </tr>

                <tr>

                    <td>2</td>
                    <td>Siti</td>
                    <td>Laptop</td>
                    <td>24 Mei 2026</td>

                    <td>
                        <span class="badge badge-warning">
                            Pending
                        </span>
                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection
