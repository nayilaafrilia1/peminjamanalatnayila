@extends('layouts.appuser')

@section('title', 'Detail Alat')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <h1>Detail Alat</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <div class="card card-info">

            <div class="card-header">
                <h3 class="card-title">Informasi Detail Alat</h3>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-4 text-center">

                        <img src="{{ asset('uploads/alat/' . $alat->foto) }}"
                             class="img-fluid img-thumbnail">

                    </div>

                    <div class="col-md-8">

                        <table class="table table-bordered">

                            <tr>
                                <th width="30%">Kategori</th>
                                <td>{{ $alat->kategori->nama_kategori }}</td>
                            </tr>

                            <tr>
                                <th>Nama Alat</th>
                                <td>{{ $alat->nama_alat }}</td>
                            </tr>

                            <tr>
                                <th>Stok</th>
                                <td>{{ $alat->stok }}</td>
                            </tr>

                            <tr>
                                <th>Kondisi</th>
                                <td>{{ $alat->kondisi }}</td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>{{ $alat->status }}</td>
                            </tr>

                        </table>

                    </div>

                </div>

            </div>

            <div class="card-footer">

                <a href="{{ route('alat.index') }}"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </div>

        </div>

    </div>
</section>

@endsection