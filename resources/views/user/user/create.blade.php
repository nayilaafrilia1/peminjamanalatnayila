@extends('layouts.appuser')

@section('title', 'Tambah User')

@section('judul', 'Tambah User')

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('user.store') }}"
              method="POST">

            @csrf

            <div class="form-group">

                <label>Nama</label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       required>

            </div>

            <div class="form-group">

                <label>Username</label>

                <input type="text"
                       name="username"
                       class="form-control"
                       required>

            </div>

            <div class="form-group">

                <label>Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       required>

            </div>

            <div class="form-group">

                <label>Role</label>

                <select name="role"
                        class="form-control"
                        required>

                    <option value="">-- Pilih Role --</option>

                    <option value="admin">
                        Admin
                    </option>

                    <option value="petugas">
                        Petugas
                    </option>

                    <option value="peminjam">
                        Peminjam
                    </option>

                </select>

            </div>

            <button class="btn btn-primary">

                <i class="fas fa-save"></i>
                Simpan

            </button>

            <a href="{{ route('user.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection