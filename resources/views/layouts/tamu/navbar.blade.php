{{-- resources/views/layouts/tamu/navbar.blade.php --}}

<nav class="main-header navbar navbar-expand-md navbar-dark">

    <div class="container">

        {{-- Logo --}}
        <a href="/" class="navbar-brand">

            <i class="fas fa-toolbox mr-2"></i>

            <span class="brand-text font-weight-bold">
                PEMINJAMAN ALAT
            </span>

        </a>

        {{-- Toggle --}}
        <button class="navbar-toggler order-1"
                type="button"
                data-toggle="collapse"
                data-target="#navbarCollapse">

            <span class="navbar-toggler-icon"></span>

        </button>

        {{-- Menu --}}
        <div class="collapse navbar-collapse order-3"
             id="navbarCollapse">

            <ul class="navbar-nav">

                <li class="nav-item">
                    <a href="/" class="nav-link">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/tentang" class="nav-link">
                        Tentang
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/kontak" class="nav-link">
                        Kontak
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/daftaralat" class="nav-link">
                        Daftar Alat
                    </a>
                </li>

            </ul>

            {{-- Right Menu --}}
            <ul class="navbar-nav ml-auto">

                <li class="nav-item">

                    <a href="/loginuser"
                       class="btn btn-primary btn-sm mr-2">

                        <i class="fas fa-user-shield mr-1"></i>
                        Login User

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/loginpeminjam"
                       class="btn btn-success btn-sm">

                        <i class="fas fa-user mr-1"></i>
                        Login Peminjam

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>