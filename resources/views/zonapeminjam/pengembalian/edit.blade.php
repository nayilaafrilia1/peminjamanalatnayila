@extends('layouts.apppeminjam')

@section('title', 'Edit Pengembalian')

@section('judul', 'Edit Pengembalian')

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('pengembalian.update', $pengembalian->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Tanggal Pengembalian</label>

                <input type="date"
                       name="tanggal_pengembalian"
                       value="{{ $pengembalian->tanggal_pengembalian }}"
                       class="form-control">
            </div>

            <div class="form-group mt-2">
                <label>Keterlambatan (Hari)</label>

                <input type="number"
                       name="keterlambatan"
                       value="{{ $pengembalian->keterlambatan }}"
                       class="form-control">
            </div>

            <div class="form-group mt-2">
                <label>Denda</label>

                <input type="number"
                       name="denda"
                       value="{{ $pengembalian->denda }}"
                       class="form-control">
            </div>

            <div class="form-group mt-2">
                <label>Kondisi Kembali</label>

                <select name="kondisi_kembali"
                        class="form-control">

                    <option value="baik"
                        {{ $pengembalian->kondisi_kembali == 'baik' ? 'selected' : '' }}>
                        Baik
                    </option>

                    <option value="rusak ringan"
                        {{ $pengembalian->kondisi_kembali == 'rusak ringan' ? 'selected' : '' }}>
                        Rusak Ringan
                    </option>

                    <option value="rusak berat"
                        {{ $pengembalian->kondisi_kembali == 'rusak berat' ? 'selected' : '' }}>
                        Rusak Berat
                    </option>

                </select>
            </div>

            <div class="mt-3">

                <button type="submit"
                        class="btn btn-primary">

                    <i class="fas fa-save"></i>
                    Update

                </button>

                <a href="{{ route('pengembalian.index') }}"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

@endsection