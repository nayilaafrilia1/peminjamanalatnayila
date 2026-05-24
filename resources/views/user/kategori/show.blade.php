@extends('layouts.appuser')

@section('title', 'Detail Kategori')

@section('judul', 'Detail Kategori')

@section('content')

<div class="card">

    <div class="card-body">

        <table class="table table-bordered">

            <tr>

                <th width="25%">
                    Nama Kategori
                </th>

                <td>
                    {{ $kategori->nama_kategori }}
                </td>

            </tr>

            <tr>

                <th>
                    Deskripsi
                </th>

                <td>
                    {{ $kategori->deskripsi }}
                </td>

            </tr>

        </table>

        <a href="{{ route('kategori.index') }}"
           class="btn btn-secondary">

            Kembali

        </a>

    </div>

</div>

@endsection