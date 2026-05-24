{{-- resources/views/landing/tentang.blade.php --}}

@extends('layouts.apptamu')

@section('title','Tentang')

@section('content')

<div class="card">

    <div class="card-header bg-primary">

        <h3 class="card-title text-white">

            <i class="fas fa-info-circle mr-2"></i>
            Tentang Sistem

        </h3>

    </div>

    <div class="card-body">

        <p class="text-muted">

            Sistem Peminjaman Alat Sekolah merupakan aplikasi
            berbasis web yang digunakan untuk membantu proses
            peminjaman dan pengembalian alat sekolah secara digital.

        </p>

        <p class="text-muted">

            Dengan adanya sistem ini, proses pencatatan peminjaman
            menjadi lebih cepat, aman, dan terorganisir.

        </p>

        <div class="row mt-4">

            <div class="col-md-4 text-center">

                <i class="fas fa-tools fa-3x text-primary mb-3"></i>

                <h5>Manajemen Alat</h5>

            </div>

            <div class="col-md-4 text-center">

                <i class="fas fa-book-reader fa-3x text-success mb-3"></i>

                <h5>Peminjaman Online</h5>

            </div>

            <div class="col-md-4 text-center">

                <i class="fas fa-chart-bar fa-3x text-danger mb-3"></i>

                <h5>Laporan Lengkap</h5>

            </div>

        </div>

    </div>

</div>

@endsection