@extends('layouts.apppeminjam')

@section('title', 'Data Peminjaman')

@section('judul', 'Data Peminjaman')

@section('content')

<div class="card">

    <div class="card-header">
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Peminjaman
        </a>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-hover">

            <thead class="bg-dark text-center">
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($peminjamans as $item)

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td>
                        {{ $item->user->name ?? '-' }}
                    </td>

                    <td class="text-center">
                        {{ $item->tanggal_pinjam }}
                    </td>

                    <td class="text-center">
                        {{ $item->tanggal_kembali ?? '-' }}
                    </td>

                    <td class="text-center">

                        @if($item->status == 'dipinjam')
                            <span class="badge bg-warning">Dipinjam</span>
                        @elseif($item->status == 'dikembalikan')
                            <span class="badge bg-success">Dikembalikan</span>
                        @else
                            <span class="badge bg-secondary">{{ $item->status }}</span>
                        @endif

                    </td>

                    <td class="text-center">

                        <a href="{{ route('peminjaman.show', $item->id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>

                        <a href="{{ route('peminjaman.edit', $item->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('peminjaman.destroy', $item->id) }}"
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
                    <td colspan="6" class="text-center">Data kosong</td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection