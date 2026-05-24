{{-- resources/views/layouts/user/navbar.blade.php --}}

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

            <a href="/dashboardadmin"
               class="nav-link font-weight-bold">

                Dashboard

            </a>

        </li>

    </ul>

    {{-- Right Navbar --}}
    <ul class="navbar-nav ml-auto">

        {{-- Fullscreen --}}
        <li class="nav-item">

            <a class="nav-link"
               data-widget="fullscreen"
               href="#">

                <i class="fas fa-expand-arrows-alt"></i>

            </a>

        </li>

        {{-- User Dropdown --}}
        <li class="nav-item dropdown">

            <a class="nav-link"
               data-toggle="dropdown"
               href="#">

                <i class="far fa-user-circle"></i>

                {{ auth()->user()->nama ?? 'User' }}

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