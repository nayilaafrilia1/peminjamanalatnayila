{{-- resources/views/auth/loginpeminjam.blade.php --}}

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login Peminjam</title>

    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        body{
            font-family:'Poppins',sans-serif;
            background:linear-gradient(135deg,#0f766e,#0f172a);
        }

        .login-box{
            width:400px;
        }

        .card{
            border:none;
            border-radius:20px;
            overflow:hidden;
        }

        .login-logo{
            color:white;
            font-weight:700;
        }

        .btn-success{
            border-radius:10px;
        }

    </style>

</head>

<body class="hold-transition login-page">

<div class="login-box">

    <div class="login-logo">

        <b>LOGIN</b> PEMINJAM

    </div>

    <div class="card shadow">

        <div class="card-body login-card-body">

            <p class="login-box-msg">

                Login untuk melakukan peminjaman alat

            </p>

            <form action="/loginpeminjam" method="POST">

                @csrf

                <div class="input-group mb-3">

                    <input type="text"
                           name="username"
                           class="form-control"
                           placeholder="Username">

                    <div class="input-group-append">

                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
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
                        class="btn btn-success btn-block">

                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Login

                </button>

            </form>

            <hr>

            <a href="/registerpeminjam"
               class="text-center d-block">

                Belum punya akun? Register

            </a>

        </div>

    </div>

</div>

<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

</body>
</html>