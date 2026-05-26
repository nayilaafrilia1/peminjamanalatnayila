@extends('layouts.apptamu')

@section('title','Home')

@section('content')

{{-- HERO SECTION --}}
<div class="card border-0 shadow-lg overflow-hidden">

    <div class="card-body p-5 text-center"
         style="background: linear-gradient(135deg,#1e3a8a,#0ea5e9); color:white;">

        <h1 class="display-4 font-weight-bold">
            Sistem Peminjaman Alat Sekolah
        </h1>

        <p class="lead mt-3">

            Kelola peminjaman alat sekolah dengan cepat, mudah, dan modern
            berbasis Laravel 13.

        </p>

        <a href="/daftaralat"
           class="btn btn-light btn-lg mt-3 px-4">

            <i class="fas fa-tools mr-2"></i>
            Lihat Alat Tersedia

        </a>

    </div>

</div>

{{-- STATISTIK --}}
<div class="row mt-4">

    <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center p-4">

            <i class="fas fa-boxes fa-3x text-primary mb-3"></i>

            <h3 class="font-weight-bold">100+</h3>
            <p class="text-muted">Jenis Alat Tersedia</p>

        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center p-4">

            <i class="fas fa-users fa-3x text-success mb-3"></i>

            <h3 class="font-weight-bold">Cepat</h3>
            <p class="text-muted">Proses Peminjaman Otomatis</p>

        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center p-4">

            <i class="fas fa-shield-alt fa-3x text-danger mb-3"></i>

            <h3 class="font-weight-bold">Aman</h3>
            <p class="text-muted">Data Terenkripsi & Terkelola</p>

        </div>
    </div>

</div>

{{-- FITUR SECTION --}}
<div class="card border-0 shadow-sm mt-4">

    <div class="card-body p-4">

        <h3 class="text-center font-weight-bold mb-4">
            Kenapa Pakai Sistem Ini?
        </h3>

        <div class="row">

            <div class="col-md-3 text-center">
                <i class="fas fa-bolt fa-2x text-warning mb-2"></i>
                <p>Proses cepat</p>
            </div>

            <div class="col-md-3 text-center">
                <i class="fas fa-mobile-alt fa-2x text-info mb-2"></i>
                <p>Responsif</p>
            </div>

            <div class="col-md-3 text-center">
                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                <p>Mudah digunakan</p>
            </div>

            <div class="col-md-3 text-center">
                <i class="fas fa-lock fa-2x text-danger mb-2"></i>
                <p>Keamanan tinggi</p>
            </div>

        </div>

    </div>

</div>

{{-- CTA --}}
<div class="text-center mt-4 mb-4">

    <h4 class="font-weight-bold">
        Siap mulai meminjam alat?
    </h4>

    <a href="/daftaralat"
       class="btn btn-primary btn-lg mt-2 px-4">

        Mulai Sekarang

    </a>

</div>

@endsection