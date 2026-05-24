{{-- resources/views/landing/kontak.blade.php --}}

@extends('layouts.apptamu')

@section('title','Kontak')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card">

            <div class="card-header bg-success">

                <h3 class="card-title text-white">

                    <i class="fas fa-phone-alt mr-2"></i>
                    Kontak Kami

                </h3>

            </div>

            <div class="card-body">

                <div class="mb-4">

                    <h5>
                        <i class="fas fa-map-marker-alt text-danger mr-2"></i>
                        Alamat
                    </h5>

                    <p class="text-muted">
                        Jl. Pendidikan No. 10
                    </p>

                </div>

                <div class="mb-4">

                    <h5>
                        <i class="fas fa-envelope text-primary mr-2"></i>
                        Email
                    </h5>

                    <p class="text-muted">
                        admin@sekolah.sch.id
                    </p>

                </div>

                <div class="mb-4">

                    <h5>
                        <i class="fas fa-phone text-success mr-2"></i>
                        Telepon
                    </h5>

                    <p class="text-muted">
                        0812-3456-7890
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection