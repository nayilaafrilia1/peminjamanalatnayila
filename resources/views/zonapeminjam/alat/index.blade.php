@extends('layouts.apppeminjam')

@section('title', 'Data Alat')

@section('judul', 'Data Alat')

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ route('alat.create') }}"
           class="btn btn-primary">

            <i class="fas fa-plus"></i>
            Tambah Alat

        </a>

    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-hover">

            <thead class="bg-dark text-center">

                <tr>
                    <th width="5%">No</th>
                    <th>Foto</th>
                    <th>Kategori</th>
                    <th>Nama Alat</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th width="20%">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($alats as $item)

                <tr>

                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td class="text-center">

                        @if($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}"
                                 width="60"
                                 height="60"
                                 style="object-fit: cover; border-radius: 6px;">
                        @else
                            <span class="text-muted">No Image</span>
                        @endif

                    </td>

                    <td>
                        {{ $item->kategori->nama_kategori ?? '-' }}
                    </td>

                    <td>
                        {{ $item->nama_alat }}
                    </td>

                    <td class="text-center">
                        {{ $item->stok }}
                    </td>

                    <td class="text-center">
                        {{ $item->kondisi }}
                    </td>

                    <td class="text-center">

                        @if($item->status == 'tersedia')
                            <span class="badge bg-success">Tersedia</span>

                        @elseif($item->status == 'dipinjam')
                            <span class="badge bg-warning text-dark">Dipinjam</span>

                        @elseif($item->status == 'rusak')
                            <span class="badge bg-danger">Rusak</span>

                        @else
                            <span class="badge bg-secondary">
                                {{ $item->status }}
                            </span>
                        @endif

                    </td>

                    <td class="text-center">

                        <a href="{{ route('alat.show', $item->id) }}"
                           class="btn btn-info btn-sm">

                            <i class="fas fa-eye"></i>

                        </a>

                        <a href="{{ route('alat.edit', $item->id) }}"
                           class="btn btn-warning btn-sm">

                            <i class="fas fa-edit"></i>

                        </a>

                        <form action="{{ route('alat.destroy', $item->id) }}"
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

                    <td colspan="8"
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