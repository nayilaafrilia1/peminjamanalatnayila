{{-- resources/views/landing/home.blade.php --}}

@extends('layouts.apptamu')

@section('title','Home')

@section('content')

{{-- Hero Section --}}
<div class="card shadow-sm border-0">

    <div class="card-body text-center p-5">

        <h1 class="display-4 font-weight-bold text-primary">
            Sistem Peminjaman Alat Sekolah
        </h1>

        <p class="lead mt-3 text-muted">

            Platform peminjaman alat sekolah yang modern,
            cepat, dan mudah digunakan.

        </p>

        <a href="/daftaralat"
           class="btn btn-primary btn-lg mt-3">

            <i class="fas fa-tools mr-2"></i>
            Lihat Daftar Alat

        </a>

    </div>

</div>

{{-- Fitur --}}
<div class="row mt-4">

    <div class="col-md-4">

        <div class="card text-center">

            <div class="card-body">

                <i class="fas fa-laptop fa-3x text-primary mb-3"></i>

                <h4>Alat Lengkap</h4>

                <p class="text-muted">

                    Berbagai alat sekolah tersedia untuk dipinjam.

                </p>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card text-center">

            <div class="card-body">

                <i class="fas fa-clock fa-3x text-success mb-3"></i>

                <h4>Peminjaman Cepat</h4>

                <p class="text-muted">

                    Sistem approval lebih cepat dan efisien.

                </p>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card text-center">

            <div class="card-body">

                <i class="fas fa-shield-alt fa-3x text-danger mb-3"></i>

                <h4>Aman & Modern</h4>

                <p class="text-muted">

                    Dibangun menggunakan Laravel 13 & AdminLTE.

                </p>

            </div>

        </div>

    </div>

</div>

@endsection