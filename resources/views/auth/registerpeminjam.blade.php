{{-- resources/views/auth/registerpeminjam.blade.php --}}

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Register Peminjam</title>

    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        body{
            font-family:'Poppins',sans-serif;
            background:linear-gradient(135deg,#2563eb,#111827);
        }

        .register-box{
            width:450px;
        }

        .card{
            border:none;
            border-radius:20px;
            overflow:hidden;
        }

        .register-logo{
            color:white;
            font-weight:700;
        }

        .btn-primary{
            border-radius:10px;
        }

    </style>

</head>

<body class="hold-transition register-page">

<div class="register-box">

    <div class="register-logo">

        <b>REGISTER</b> PEMINJAM

    </div>

    <div class="card shadow">

        <div class="card-body register-card-body">

            <p class="login-box-msg">

                Daftarkan akun peminjam baru

            </p>

            <form action="/registerpeminjam" method="POST">

                @csrf

                <div class="input-group mb-3">

                    <input type="text"
                           name="nama"
                           class="form-control"
                           placeholder="Nama Lengkap">

                    <div class="input-group-append">

                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>

                    </div>

                </div>

                <div class="input-group mb-3">

                    <input type="text"
                           name="username"
                           class="form-control"
                           placeholder="Username">

                    <div class="input-group-append">

                        <div class="input-group-text">
                            <span class="fas fa-id-card"></span>
                        </div>

                    </div>

                </div>

                <div class="input-group mb-3">

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Password">

                    <div class="input-group-append">

                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>

                    </div>

                </div>

                <button type="submit"
                        class="btn btn-primary btn-block">

                    <i class="fas fa-user-plus mr-2"></i>
                    Register

                </button>

            </form>

            <hr>

            <a href="/loginpeminjam"
               class="text-center d-block">

                Sudah punya akun? Login

            </a>

        </div>

    </div>

</div>

<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

</body>
</html>