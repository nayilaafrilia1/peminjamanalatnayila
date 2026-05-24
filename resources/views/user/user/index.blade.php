@extends('layouts.appuser')

@section('title', 'Data User')

@section('judul', 'Data User')

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ route('user.create') }}"
           class="btn btn-primary">

            <i class="fas fa-plus"></i>
            Tambah User

        </a>

    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-hover">

            <thead class="bg-dark text-center">

                <tr>
                    <th width="5%">No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th width="20%">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($users as $item)

                <tr>

                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $item->nama }}
                    </td>

                    <td>
                        {{ $item->username }}
                    </td>

                    <td class="text-center">

                        @if($item->role == 'admin')

                            <span class="badge badge-danger">
                                Admin
                            </span>

                        @elseif($item->role == 'petugas')

                            <span class="badge badge-primary">
                                Petugas
                            </span>

                        @else

                            <span class="badge badge-success">
                                Peminjam
                            </span>

                        @endif

                    </td>

                    <td class="text-center">

                        <a href="{{ route('user.show', $item->id) }}"
                           class="btn btn-info btn-sm">

                            <i class="fas fa-eye"></i>

                        </a>

                        <a href="{{ route('user.edit', $item->id) }}"
                           class="btn btn-warning btn-sm">

                            <i class="fas fa-edit"></i>

                        </a>

                        <form action="{{ route('user.destroy', $item->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus data?')">

                                <i class="fas fa-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5"
                        class="text-center">

                        Data kosong

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection