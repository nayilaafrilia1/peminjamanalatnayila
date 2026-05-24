{{-- resources/views/layouts/user/sidebarpetugas.blade.php --}}

<aside class="main-sidebar sidebar-dark-primary elevation-4"
       style="background:linear-gradient(180deg,#111827,#334155);">

    {{-- Logo --}}
    <a href="/dashboardpetugas"
       class="brand-link text-center">

        <img src="{{ asset('dist/img/AdminLTELogo.png') }}"
             class="brand-image img-circle elevation-3">

        <span class="brand-text font-weight-bold">
            PETUGAS PANEL
        </span>

    </a>

    {{-- Sidebar --}}
    <div class="sidebar">

        {{-- User Panel --}}
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">

            <div class="image">

                <img src="{{ asset('dist/img/user2-160x160.jpg') }}"
                     class="img-circle elevation-2">

            </div>

            <div class="info">

                <a href="#"
                   class="d-block">

                    {{ auth()->user()->nama ?? 'Petugas' }}

                </a>

                <small class="text-success">
                    Online
                </small>

            </div>

        </div>

        {{-- Menu --}}
        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview">

                <li class="nav-item">

                    <a href="/dashboardpetugas"
                       class="nav-link">

                        <i class="nav-icon fas fa-home"></i>

                        <p>Dashboard</p>

                    </a>

                </li>

                <li class="nav-header">
                    DATA ALAT
                </li>

                <li class="nav-item">

                    <a href="/kategori"
                       class="nav-link">

                        <i class="nav-icon fas fa-tags"></i>

                        <p>Kategori</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/alat"
                       class="nav-link">

                        <i class="nav-icon fas fa-tools"></i>

                        <p>Data Alat</p>

                    </a>

                </li>

                <li class="nav-header">
                    TRANSAKSI
                </li>

                <li class="nav-item">

                    <a href="/peminjaman"
                       class="nav-link">

                        <i class="nav-icon fas fa-book-reader"></i>

                        <p>Peminjaman</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/pengembalian"
                       class="nav-link">

                        <i class="nav-icon fas fa-exchange-alt"></i>

                        <p>Pengembalian</p>

                    </a>

                </li>

            </ul>

        </nav>

    </div>

</aside>