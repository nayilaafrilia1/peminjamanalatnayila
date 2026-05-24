@extends('layouts.appuser')

@section('title', 'Data Kategori')

@section('judul', 'Data Kategori')

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ route('kategori.create') }}"
           class="btn btn-primary">

            <i class="fas fa-plus"></i>
            Tambah Kategori

        </a>

    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-hover">

            <thead class="bg-dark text-center">

                <tr>
                    <th width="5%">No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th width="20%">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($kategoris as $item)

                <tr>

                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $item->nama_kategori }}
                    </td>

                    <td>
                        {{ $item->deskripsi }}
                    </td>

                    <td class="text-center">

                        <a href="{{ route('kategori.show', $item->id) }}"
                           class="btn btn-info btn-sm">

                            <i class="fas fa-eye"></i>

                        </a>

                        <a href="{{ route('kategori.edit', $item->id) }}"
                           class="btn btn-warning btn-sm">

                            <i class="fas fa-edit"></i>

                        </a>

                        <form action="{{ route('kategori.destroy', $item->id) }}"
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

                    <td colspan="4"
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