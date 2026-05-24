{{-- resources/views/layouts/peminjam/navbar.blade.php --}}

<nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom">

    {{-- Left Navbar --}}
    <ul class="navbar-nav">

        <li class="nav-item">

            <a class="nav-link"
               data-widget="pushmenu"
               href="#">

                <i class="fas fa-bars"></i>

            </a>

        </li>

        <li class="nav-item d-none d-sm-inline-block">

            <a href="/dashboardpeminjam"
               class="nav-link font-weight-semibold">

                Dashboard

            </a>

        </li>

    </ul>

    {{-- Right Navbar --}}
    <ul class="navbar-nav ml-auto">

        {{-- Notification --}}
        <li class="nav-item dropdown">

            <a class="nav-link"
               data-toggle="dropdown"
               href="#">

                <i class="far fa-bell"></i>

                <span class="badge badge-danger navbar-badge">
                    2
                </span>

            </a>

            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

                <span class="dropdown-item dropdown-header">
                    2 Notifikasi
                </span>

                <div class="dropdown-divider"></div>

                <a href="#"
                   class="dropdown-item">

                    <i class="fas fa-check-circle mr-2 text-success"></i>

                    Peminjaman disetujui

                </a>

                <div class="dropdown-divider"></div>

                <a href="#"
                   class="dropdown-item">

                    <i class="fas fa-clock mr-2 text-warning"></i>

                    Menunggu approval

                </a>

            </div>

        </li>

        {{-- User --}}
        <li class="nav-item dropdown">

            <a class="nav-link"
               data-toggle="dropdown"
               href="#">

                <i class="far fa-user-circle"></i>

                {{ auth()->user()->nama ?? 'Peminjam' }}

            </a>

            <div class="dropdown-menu dropdown-menu-right">

                <a href="#"
                   class="dropdown-item">

                    <i class="fas fa-user mr-2"></i>

                    Profile

                </a>

                <div class="dropdown-divider"></div>

                <form action="/logout"
                      method="POST">

                    @csrf

                    <button class="dropdown-item text-danger">

                        <i class="fas fa-sign-out-alt mr-2"></i>

                        Logout

                    </button>

                </form>

            </div>

        </li>

    </ul>

</nav>