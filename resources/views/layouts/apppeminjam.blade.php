{{-- resources/views/layouts/apppeminjam.blade.php --}}

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title','Dashboard Peminjam')</title>

    {{-- AdminLTE --}}
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Poppins',sans-serif;
        }

        .main-sidebar{
            background:linear-gradient(180deg,#111827,#1f2937);
        }

        .brand-link{
            border-bottom:1px solid rgba(255,255,255,.08);
            text-align:center;
            padding:18px;
        }

        .brand-text{
            color:white !important;
            font-size:20px;
            font-weight:700 !important;
        }

        .nav-sidebar .nav-link{
            border-radius:12px;
            margin:6px 12px;
            padding:12px;
            transition:.3s;
        }

        .nav-sidebar .nav-link:hover{
            background:rgba(255,255,255,.08);
        }

        .nav-sidebar .nav-link.active{
            background:#0ea5e9 !important;
        }

        .content-wrapper{
            background:#f8fafc;
        }

        .navbar{
            background:white;
            border-bottom:none;
        }

        .card{
            border:none;
            border-radius:18px;
            box-shadow:0 8px 25px rgba(0,0,0,.05);
        }

        .main-footer{
            background:white;
            border-top:none;
        }
    </style>

    @stack('styles')

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    {{-- Navbar --}}
    @include('layouts.peminjam.navbar')

    {{-- Sidebar --}}
    @include('layouts.peminjam.sidebar')

    {{-- Content --}}
    <div class="content-wrapper">

        <section class="content-header">

            <div class="container-fluid">

                <div class="row mb-2">

                    <div class="col-sm-6">

                        <h1 class="font-weight-bold">
                            @yield('judul')
                        </h1>

                    </div>

                </div>

            </div>

        </section>

        <section class="content">

            <div class="container-fluid">

                @yield('content')

            </div>

        </section>

    </div>

    {{-- Footer --}}
    @include('layouts.peminjam.footer')

</div>

<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

@stack('scripts')

</body>
</html>