{{-- create.blade.php --}}

@extends('layouts.appuser')

@section('title', 'Tambah Kategori')

@section('judul', 'Tambah Kategori')

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('kategori.store') }}"
              method="POST">

            @csrf

            <div class="form-group">

                <label>Nama Kategori</label>

                <input type="text"
                       name="nama_kategori"
                       class="form-control"
                       required>

            </div>

            <div class="form-group">

                <label>Deskripsi</label>

                <textarea name="deskripsi"
                          rows="4"
                          class="form-control"></textarea>

            </div>

            <button class="btn btn-primary">

                <i class="fas fa-save"></i>
                Simpan

            </button>

            <a href="{{ route('kategori.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection