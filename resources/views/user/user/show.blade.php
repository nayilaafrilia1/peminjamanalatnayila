@extends('layouts.appuser')

@section('title', 'Detail User')

@section('judul', 'Detail User')

@section('content')

<div class="card">

    <div class="card-body">

        <table class="table table-bordered">

            <tr>
                <th width="25%">Nama</th>
                <td>{{ $user->nama }}</td>
            </tr>

            <tr>
                <th>Username</th>
                <td>{{ $user->username }}</td>
            </tr>

            <tr>
                <th>Role</th>
                <td>

                    @if($user->role == 'admin')

                        <span class="badge badge-danger">
                            Admin
                        </span>

                    @elseif($user->role == 'petugas')

                        <span class="badge badge-primary">
                            Petugas
                        </span>

                    @else

                        <span class="badge badge-success">
                            Peminjam
                        </span>

                    @endif

                </td>
            </tr>

        </table>

        <a href="{{ route('user.index') }}"
           class="btn btn-secondary">

            Kembali

        </a>

    </div>

</div>

@endsection