@extends('layouts.apppeminjam')

@section('title', 'Pinjam Alat')

@section('judul', 'Pinjam Alat')

@section('content')

<div class="card card-primary">

    <div class="card-header">
        <h3 class="card-title">Form Pinjam Alat</h3>
    </div>

    <form action="{{ route('zonapeminjam.peminjaman.store') }}" method="POST">

        @csrf

        <div class="card-body">

            {{-- PILIH ALAT --}}
            <div class="form-group">
                <label>Pilih Alat</label>

                <select name="alat_id" class="form-control" required>

                    <option value="">-- Pilih Alat --</option>

                    @foreach($alats as $alat)
                        <option value="{{ $alat->id }}">
                            {{ $alat->nama_alat }} (Stok: {{ $alat->stok }})
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- TANGGAL PINJAM --}}
            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" class="form-control" required>
            </div>

            {{-- TANGGAL KEMBALI --}}
            <div class="form-group">
                <label>Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" class="form-control" required>
            </div>

            {{-- JUMLAH --}}
            <div class="form-group">
                <label>Jumlah Pinjam</label>
                <input type="number" name="jumlah" class="form-control" min="1" required>
            </div>

            {{-- USER ID (AUTO LOGIN) --}}
            <input type="hidden" name="user_id" value="{{ auth()->id() }}">

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Pinjam Sekarang
            </button>
        </div>

    </form>

</div>

@endsection