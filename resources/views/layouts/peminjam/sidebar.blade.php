{{-- resources/views/layouts/peminjam/sidebar.blade.php --}}

<aside class="main-sidebar sidebar-dark-primary elevation-4"
    style="background:linear-gradient(180deg,#0f172a,#1e293b);">

    {{-- Logo --}}
    <a href="/dashboardpeminjam"
        class="brand-link text-center">

        <img src="{{ asset('dist/img/AdminLTELogo.png') }}"
            alt="Logo"
            class="brand-image img-circle elevation-3"
            style="opacity:.9">

        <span class="brand-text font-weight-bold">
            PEMINJAM
        </span>

    </a>

    {{-- Sidebar --}}
    <div class="sidebar">

        {{-- User Panel --}}
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">

            <div class="image">

                <img src="{{ asset('dist/img/user2-160x160.jpg') }}"
                    class="img-circle elevation-2"
                    alt="User Image">

            </div>

            <div class="info">

                <a href="#"
                    class="d-block">

                    {{ auth()->user()->nama ?? 'Peminjam' }}

                </a>

                <small class="text-success">
                    Online
                </small>

            </div>

        </div>

        {{-- Menu --}}
        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu">

                {{-- Dashboard --}}
                <li class="nav-item">

                    <a href="/dashboardpeminjam"
                        class="nav-link">

                        <i class="nav-icon fas fa-home"></i>

                        <p>Dashboard</p>

                    </a>

                </li>

                {{-- Header --}}
                <li class="nav-header">
                    MENU PEMINJAM
                </li>

                {{-- Daftar Alat --}}
                <li class="nav-item">

                    <a href="/alat"
                        class="nav-link">

                        <i class="nav-icon fas fa-tools"></i>

                        <p>Daftar Alat</p>

                    </a>

                </li>

                {{-- Pinjam Alat --}}
                <li class="nav-item">

                    <a href="/peminjaman-saya/create"
                        class="nav-link">

                        <i class="nav-icon fas fa-plus-circle"></i>

                        <p>Pinjam Alat</p>

                    </a>

                </li>

                {{-- Riwayat --}}
                <li class="nav-item">

                    <a href="/peminjaman-saya"
                        class="nav-link">

                        <i class="nav-icon fas fa-clipboard-list"></i>

                        <p>Riwayat Peminjaman</p>

                    </a>

                </li>

                {{-- Pengembalian --}}
                <li class="nav-item">

                    <a href="/pengembalian-saya" class="nav-link">

                        <i class="nav-icon fas fa-undo-alt"></i>

                        <p>Pengembalian</p>

                    </a>

                </li>
            </ul>

        </nav>

    </div>

</aside>