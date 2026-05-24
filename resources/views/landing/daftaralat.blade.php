{{-- resources/views/landing/daftaralat.blade.php --}}

@extends('layouts.apptamu')

@section('title','Daftar Alat')

@section('content')

<div class="row">

    {{-- Card Alat --}}
    <div class="col-md-4">

        <div class="card">

            <img src="{{ asset('dist/img/photo1.png') }}"
                 class="card-img-top"
                 style="height:220px;object-fit:cover;">

            <div class="card-body">

                <h4 class="font-weight-bold">
                    Proyektor
                </h4>

                <p class="text-muted">

                    Alat proyektor untuk kegiatan pembelajaran.

                </p>

                <span class="badge badge-success">
                    Tersedia
                </span>

            </div>

        </div>

    </div>

    {{-- Card --}}
    <div class="col-md-4">

        <div class="card">

            <img src="{{ asset('dist/img/photo2.png') }}"
                 class="card-img-top"
                 style="height:220px;object-fit:cover;">

            <div class="card-body">

                <h4 class="font-weight-bold">
                    Laptop
                </h4>

                <p class="text-muted">

                    Laptop sekolah untuk kegiatan praktik.

                </p>

                <span class="badge badge-warning">
                    Dipinjam
                </span>

            </div>

        </div>

    </div>

    {{-- Card --}}
    <div class="col-md-4">

        <div class="card">

            <img src="{{ asset('dist/img/photo3.jpg') }}"
                 class="card-img-top"
                 style="height:220px;object-fit:cover;">

            <div class="card-body">

                <h4 class="font-weight-bold">
                    Kamera
                </h4>

                <p class="text-muted">

                    Kamera dokumentasi kegiatan sekolah.

                </p>

                <span class="badge badge-success">
                    Tersedia
                </span>

            </div>

        </div>

    </div>

</div>

@endsection