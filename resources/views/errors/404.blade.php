<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>404 - Halaman Tidak Ditemukan</title>

    <link rel="stylesheet"
          href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('dist/css/adminlte.min.css') }}">

    <style>
        body{
            background:#f4f6f9;
        }

        .error-page{
            margin-top:120px;
        }

        .error-code{
            font-size:120px;
            font-weight:bold;
            color:#dc3545;
        }

        .error-text{
            font-size:22px;
            font-weight:600;
        }
    </style>

</head>

<body>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="error-page text-center">

                <h1 class="error-code">
                    404
                </h1>

                <h3 class="error-text">
                    <i class="fas fa-exclamation-triangle text-warning"></i>
                    Halaman Tidak Ditemukan
                </h3>

                <p class="mt-3 text-muted">
                    Maaf, halaman yang anda cari tidak tersedia.
                </p>

                <a href="/"
                   class="btn btn-primary mt-3">

                    <i class="fas fa-home"></i>
                    Kembali Ke Home

                </a>

            </div>

        </div>

    </div>

</div>

<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>

<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

</body>
</html>