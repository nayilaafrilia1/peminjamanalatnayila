@extends('layouts.apppeminjam')

@section('title', 'Data Pengembalian')

@section('judul', 'Data Pengembalian')

@section('content')

<div class="card">

    <div class="card-header">
        <a href="{{ route('pengembalian.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Pengembalian
        </a>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-hover">

            <thead class="bg-dark text-center">
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Alat</th>
                    <th>Tanggal Kembali</th>
                    <th>Denda</th>
                    <th>Kondisi</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pengembalians as $item)

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td>
                        {{ $item->peminjaman->user->name ?? '-' }}
                    </td>

                    <td>
                        {{ $item->peminjaman->alat->nama_alat ?? '-' }}
                    </td>

                    <td class="text-center">
                        {{ $item->tanggal_kembali }}
                    </td>

                    <td class="text-center">
                        Rp {{ number_format($item->denda, 0, ',', '.') }}
                    </td>

                    <td class="text-center">

                        @if($item->kondisi == 'baik')
                            <span class="badge bg-success">Baik</span>
                        @elseif($item->kondisi == 'rusak')
                            <span class="badge bg-danger">Rusak</span>
                        @else
                            <span class="badge bg-secondary">{{ $item->kondisi }}</span>
                        @endif

                    </td>

                    <td class="text-center">

                        <a href="{{ route('pengembalian.show', $item->id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>

                        <a href="{{ route('pengembalian.edit', $item->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('pengembalian.destroy', $item->id) }}"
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
                    <td colspan="7" class="text-center">Data kosong</td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection