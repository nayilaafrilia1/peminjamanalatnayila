{{-- resources/views/layouts/appuser.blade.php --}}

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title','Dashboard')</title>

    {{-- AdminLTE --}}
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Poppins',sans-serif;
        }

        .main-sidebar{
            background:linear-gradient(180deg,#0f172a,#1e293b);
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
            letter-spacing:1px;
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
            background:#2563eb !important;
        }

        .nav-sidebar .nav-icon{
            color:#cbd5e1;
        }

        .content-wrapper{
            background:#f1f5f9;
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

        .small-box{
            border-radius:18px;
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
    @include('layouts.user.navbar')

    {{-- Sidebar --}}
    @if(Auth::guard('web')->user()->role == 'admin')

        @include('layouts.user.sidebaradmin')

    @elseif(Auth::guard('web')->user()->role == 'petugas')

        @include('layouts.user.sidebarpetugas')

    @endif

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
    @include('layouts.user.footer')

</div>

<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

@stack('scripts')

</body>
</html>