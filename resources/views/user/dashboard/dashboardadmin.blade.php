{{-- resources/views/user/dashboard/dashboardadmin.blade.php --}}

@extends('layouts.appuser')

@section('title','Dashboard Admin')

@section('judul','Dashboard Admin')

@section('content')

<div class="row">

    {{-- Total User --}}
    <div class="col-lg-3 col-6">

        <div class="small-box bg-primary">

            <div class="inner">

                <h3>{{ $totalUser ?? 0 }}</h3>

                <p>Total User</p>

            </div>

            <div class="icon">

                <i class="fas fa-users"></i>

            </div>

            <a href="/user" class="small-box-footer">

                Lihat Data
                <i class="fas fa-arrow-circle-right"></i>

            </a>

        </div>

    </div>

    {{-- Total Kategori --}}
    <div class="col-lg-3 col-6">

        <div class="small-box bg-success">

            <div class="inner">

                <h3>{{ $totalKategori ?? 0 }}</h3>

                <p>Kategori</p>

            </div>

            <div class="icon">

                <i class="fas fa-tags"></i>

            </div>

            <a href="/kategori" class="small-box-footer">

                Lihat Data
                <i class="fas fa-arrow-circle-right"></i>

            </a>

        </div>

    </div>

    {{-- Total Alat --}}
    <div class="col-lg-3 col-6">

        <div class="small-box bg-warning">

            <div class="inner">

                <h3>{{ $totalAlat ?? 0 }}</h3>

                <p>Data Alat</p>

            </div>

            <div class="icon">

                <i class="fas fa-tools"></i>

            </div>

            <a href="/alat" class="small-box-footer">

                Lihat Data
                <i class="fas fa-arrow-circle-right"></i>

            </a>

        </div>

    </div>

    {{-- Total Peminjaman --}}
    <div class="col-lg-3 col-6">

        <div class="small-box bg-danger">

            <div class="inner">

                <h3>{{ $totalPeminjaman ?? 0 }}</h3>

                <p>Peminjaman</p>

            </div>

            <div class="icon">

                <i class="fas fa-book-reader"></i>

            </div>

            <a href="/peminjaman" class="small-box-footer">

                Lihat Data
                <i class="fas fa-arrow-circle-right"></i>

            </a>

        </div>

    </div>

</div>

{{-- Statistik --}}
<div class="row">

    <div class="col-md-8">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-chart-bar mr-1"></i>

                    Statistik Peminjaman

                </h3>

            </div>

            <div class="card-body">

                <div class="chart">

                    <canvas id="barChart"
                            style="min-height:250px;height:250px;"></canvas>

                </div>

            </div>

        </div>

    </div>

    {{-- Aktivitas --}}
    <div class="col-md-4">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-history mr-1"></i>

                    Aktivitas Terbaru

                </h3>

            </div>

            <div class="card-body p-0">

                <ul class="products-list product-list-in-card pl-2 pr-2">

                    <li class="item">

                        <div class="product-info">

                            <a href="#"
                               class="product-title">

                                Admin Login

                            </a>

                            <span class="product-description">

                                Admin berhasil login ke sistem

                            </span>

                        </div>

                    </li>

                    <li class="item">

                        <div class="product-info">

                            <a href="#"
                               class="product-title">

                                Tambah Alat

                            </a>

                            <span class="product-description">

                                Menambahkan data alat baru

                            </span>

                        </div>

                    </li>

                    <li class="item">

                        <div class="product-info">

                            <a href="#"
                               class="product-title">

                                Approval Peminjaman

                            </a>

                            <span class="product-description">

                                Menyetujui peminjaman alat

                            </span>

                        </div>

                    </li>

                </ul>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script src="{{ asset('plugins/chart.js/Chart.min.js') }}"></script>

<script>

    var areaChartData = {
        labels  : ['Jan','Feb','Mar','Apr','Mei','Jun'],
        datasets: [
            {
                label               : 'Peminjaman',
                backgroundColor     : 'rgba(60,141,188,0.9)',
                borderColor         : 'rgba(60,141,188,0.8)',
                data                : [10,20,15,30,25,40]
            }
        ]
    }

    var barChartCanvas = $('#barChart').get(0).getContext('2d')

    new Chart(barChartCanvas, {
        type: 'bar',
        data: areaChartData,
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    })

</script>

@endpush