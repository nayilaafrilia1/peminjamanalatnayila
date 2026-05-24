{{-- resources/views/layouts/tamu/sidebar.blade.php --}}

<aside class="main-sidebar sidebar-dark-primary elevation-4"
       style="background:linear-gradient(180deg,#0f172a,#1e293b);">

    {{-- Brand Logo --}}
    <a href="/" class="brand-link text-center">

        <i class="fas fa-toolbox text-white mr-2"></i>

        <span class="brand-text font-weight-bold">
            PEMINJAMAN
        </span>

    </a>

    {{-- Sidebar --}}
    <div class="sidebar">

        {{-- Menu --}}
        <nav class="mt-3">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview">

                <li class="nav-item">

                    <a href="/"
                       class="nav-link">

                        <i class="nav-icon fas fa-home"></i>

                        <p>Home</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/daftaralat"
                       class="nav-link">

                        <i class="nav-icon fas fa-tools"></i>

                        <p>Daftar Alat</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/tentang"
                       class="nav-link">

                        <i class="nav-icon fas fa-info-circle"></i>

                        <p>Tentang</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/kontak"
                       class="nav-link">

                        <i class="nav-icon fas fa-phone"></i>

                        <p>Kontak</p>

                    </a>

                </li>

                <li class="nav-header">
                    AUTHENTICATION
                </li>

                <li class="nav-item">

                    <a href="/loginuser"
                       class="nav-link">

                        <i class="nav-icon fas fa-user-shield"></i>

                        <p>Login User</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/loginpeminjam"
                       class="nav-link">

                        <i class="nav-icon fas fa-user"></i>

                        <p>Login Peminjam</p>

                    </a>

                </li>

            </ul>

        </nav>

    </div>

</aside>