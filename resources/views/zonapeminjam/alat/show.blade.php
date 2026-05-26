@extends('layouts.apppeminjam')

@section('title', 'Detail Alat')

@section('judul', 'Detail Alat')

@section('content')

<div class="card card-info">

    <div class="card-header">
        <h3 class="card-title">
            Informasi Detail Alat
        </h3>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-4 text-center">

                @if($alat->foto)

                    <img
                        src="{{ asset('uploads/alat/' . $alat->foto) }}"
                        alt="Foto Alat"
                        class="img-fluid img-thumbnail"
                        style="max-height: 300px;"
                    >

                @else

                    <img
                        src="{{ asset('images/no-image.png') }}"
                        alt="No Image"
                        class="img-fluid img-thumbnail"
                        style="max-height: 300px;"
                    >

                @endif

            </div>

            <div class="col-md-8">

                <table class="table table-bordered table-striped">

                    <tr>
                        <th width="30%">Kategori</th>
                        <td>
                            {{ $alat->kategori->nama_kategori ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Nama Alat</th>
                        <td>
                            {{ $alat->nama_alat }}
                        </td>
                    </tr>

                    <tr>
                        <th>Stok</th>
                        <td>
                            {{ $alat->stok }}
                        </td>
                    </tr>

                    <tr>
                        <th>Kondisi</th>
                        <td>
                            {{ $alat->kondisi }}
                        </td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>

                            @if($alat->status == 'tersedia')

                                <span class="badge badge-success">
                                    Tersedia
                                </span>

                            @else

                                <span class="badge badge-danger">
                                    Tidak Tersedia
                                </span>

                            @endif

                        </td>
                    </tr>

                    <tr>
                        <th>Deskripsi</th>
                        <td>
                            {{ $alat->deskripsi ?? '-' }}
                        </td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

    <div class="card-footer">

        <a href="{{ route('alat.index') }}"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>
            Kembali

        </a>

    </div>

</div>

@endsection