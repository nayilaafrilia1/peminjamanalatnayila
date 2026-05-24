{{-- resources/views/layouts/apptamu.blade.php --}}

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title','Peminjaman Alat')</title>

    {{-- AdminLTE --}}
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Poppins',sans-serif;
            background:#f4f6f9;
        }

        .navbar{
            background:linear-gradient(90deg,#1e293b,#0f172a);
        }

        .navbar-brand,
        .nav-link{
            color:white !important;
            font-weight:500;
        }

        .content-wrapper{
            background:#f4f6f9;
            min-height:100vh;
        }

        .card{
            border:none;
            border-radius:18px;
            box-shadow:0 8px 20px rgba(0,0,0,.06);
        }

        .btn-primary{
            border:none;
            border-radius:10px;
        }
    </style>

    @stack('styles')

</head>

<body class="hold-transition layout-top-nav">

<div class="wrapper">

    {{-- Navbar --}}
    @include('layouts.tamu.navbar')

    {{-- Content --}}
    <div class="content-wrapper">

        <section class="content pt-4">

            <div class="container">

                @yield('content')

            </div>

        </section>

    </div>

    {{-- Footer --}}
    @include('layouts.tamu.footer')

</div>

<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

@stack('scripts')

</body>
</html>