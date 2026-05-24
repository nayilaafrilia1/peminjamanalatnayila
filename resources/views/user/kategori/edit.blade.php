{{-- edit.blade.php --}}

@extends('layouts.appuser')

@section('title', 'Edit Kategori')

@section('judul', 'Edit Kategori')

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('kategori.update', $kategori->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label>Nama Kategori</label>

                <input type="text"
                       name="nama_kategori"
                       value="{{ $kategori->nama_kategori }}"
                       class="form-control"
                       required>

            </div>

            <div class="form-group">

                <label>Deskripsi</label>

                <textarea name="deskripsi"
                          rows="4"
                          class="form-control">{{ $kategori->deskripsi }}</textarea>

            </div>

            <button class="btn btn-primary">

                <i class="fas fa-save"></i>
                Update

            </button>

            <a href="{{ route('kategori.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection