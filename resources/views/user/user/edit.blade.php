@extends('layouts.appuser')

@section('title', 'Edit User')

@section('judul', 'Edit User')

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('user.update', $user->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label>Nama</label>

                <input type="text"
                       name="nama"
                       value="{{ $user->nama }}"
                       class="form-control"
                       required>

            </div>

            <div class="form-group">

                <label>Username</label>

                <input type="text"
                       name="username"
                       value="{{ $user->username }}"
                       class="form-control"
                       required>

            </div>

            <div class="form-group">

                <label>Password Baru</label>

                <input type="password"
                       name="password"
                       class="form-control">

                <small class="text-muted">
                    Kosongkan jika tidak diubah
                </small>

            </div>

            <div class="form-group">

                <label>Role</label>

                <select name="role"
                        class="form-control">

                    <option value="admin"
                        {{ $user->role == 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option value="petugas"
                        {{ $user->role == 'petugas' ? 'selected' : '' }}>
                        Petugas
                    </option>

                    <option value="peminjam"
                        {{ $user->role == 'peminjam' ? 'selected' : '' }}>
                        Peminjam
                    </option>

                </select>

            </div>

            <button class="btn btn-primary">

                <i class="fas fa-save"></i>
                Update

            </button>

            <a href="{{ route('user.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection