<nav
    class="navbar navbar-expand-lg  blur border-radius-lg top-0 z-index-fixed shadow position-absolute my-3 p-2 start-0 end-0 mx-4">
    <div class="container-fluid px-0">

        <a class="navbar-brand font-weight-bolder ms-1 text-sm" href="{{ route('home') }}">
            Katering Marketplace
        </a>

        <a href="{{ route('search') }}" class="btn btn-outline-success btn-sm ms-auto mb-0 me-1 d-lg-none d-block">
            <i class="material-symbols-rounded fs-4">search</i>
        </a>

        <!-- Untuk Halaman Kecil -->
        @auth
            @if (Auth::check() && Auth::user()->role === 'admin')
                <div class="btn-group ms-2 me-2 d-lg-none d-block">
                    <button type="button" class="btn bg-transparent ps-0 mb-0 pe-0" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <img src="{{ asset('assets-home/img/team-1.jpg') }}" class="avatar avatar-sm" alt="avatar">
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end px-2 py-3 mt-0">
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="dropdown-item border-radius-md">Dashboard</a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item border-radius-md">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @elseif (Auth::check() && Auth::user()->role === 'merchant')
                <div class="btn-group ms-2 me-2 d-lg-none d-block">
                    <button type="button" class="btn bg-transparent ps-0 mb-0 pe-0" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <img src="{{ asset('assets-home/img/team-2.jpg') }}" class="avatar avatar-sm" alt="avatar">
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end px-2 py-3 mt-0">
                        <li>
                            <a href="{{ route('merchant.dashboard') }}" class="dropdown-item border-radius-md">Dashboard</a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item border-radius-md">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @elseif (Auth::check() && Auth::user()->role === 'customer')
                <div class="btn-group ms-2 me-2 d-lg-none d-block">
                    <button type="button" class="btn bg-transparent ps-0 mb-0 pe-0" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <img src="{{ asset('assets-home/img/team-3.jpg') }}" class="avatar avatar-sm" alt="avatar">
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end px-2 py-3 mt-0">
                        <li>
                            <a href="{{ route('customer.dashboard') }}" class="dropdown-item border-radius-md">Dashboard</a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item border-radius-md">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endif
        @endauth

        <button class="navbar-toggler shadow-none ms-1" type="button" data-bs-toggle="collapse"
            data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon mt-2">
                <span class="navbar-toggler-bar bar1"></span>
                <span class="navbar-toggler-bar bar2"></span>
                <span class="navbar-toggler-bar bar3"></span>
            </span>
        </button>

        <div class="collapse navbar-collapse" id="navigation">
            <ul class="navbar-nav navbar-nav-hover mx-auto">

                <li class="nav-item mx-2">
                    <a href="{{ route('home') }}"
                        class="nav-link ps-2 d-flex cursor-pointer align-items-center font-weight-bolder
                    {{ Route::is('home') ? '' : 'text-secondary' }}"
                        aria-expanded="false">
                        Home
                    </a>
                </li>

                <li class="nav-item mx-2">
                    <a href="{{ route('menu') }}"
                        class="nav-link ps-2 d-flex cursor-pointer align-items-center font-weight-bolder
                    {{ Route::is(['menu', 'menu.show', 'category.show.all']) ? '' : 'text-secondary' }}"
                        aria-expanded="false">
                        Menu
                    </a>
                </li>

                <li class="nav-item mx-2">
                    <a href="{{ route('rekomendasi') }}"
                        class="nav-link ps-2 d-flex cursor-pointer align-items-center font-weight-bolder
                    {{ Route::is('rekomendasi') ? '' : 'text-secondary' }}"
                        aria-expanded="false">
                        Rekomendasi
                    </a>
                </li>

                @guest
                    <li class="nav-item mx-2 d-lg-none">
                        <a href="{{ route('login') }}"
                            class="nav-link ps-2 d-flex cursor-pointer align-items-center font-weight-bolder {{ Route::is('login') ? '' : 'text-secondary' }}">
                            Login
                        </a>
                    </li>
                @endguest
            </ul>

            <ul class="navbar-nav">
                <li class="nav-item my-auto me-1 ms-lg-0">
                    <div class="d-flex align-items-center justify-content-center">

                        <a href="{{ route('search') }}"
                            class="btn btn-outline-success ms-auto btn-sm mb-0 me-1 d-none d-lg-block">
                            <i class="material-symbols-rounded fs-4">search</i>
                        </a>

                        <!-- Ikon User -->
                        @auth
                            @if (Auth::check() && Auth::user()->role === 'admin')
                                <div class="btn-group d-none d-lg-block">
                                    <button class="btn bg-transparent mt-0 mb-0 p-0" type="button"
                                        data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                                        <img src="{{ asset('assets-home/img/team-1.jpg') }}" class="avatar avatar-sm"
                                            alt="avatar">
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-lg-end px-2 py-3 mt-2">
                                        <li><a class="dropdown-item border-radius-md"
                                                href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                                        <form action="{{ route('logout') }}" method="post">
                                            @csrf
                                            <li><button type="submit"
                                                    class="dropdown-item border-radius-md">Logout</button></li>
                                        </form>
                                    </ul>
                                </div>
                            @elseif (Auth::check() && Auth::user()->role === 'merchant')
                                <div class="btn-group d-none d-lg-block">
                                    <button class="btn bg-transparent mt-0 mb-0 p-0" type="button"
                                        data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                                        <img src="{{ asset('assets-home/img/team-2.jpg') }}" class="avatar avatar-sm"
                                            alt="avatar">
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-lg-end px-2 py-3 mt-2">
                                        <li><a class="dropdown-item border-radius-md"
                                                href="{{ route('merchant.dashboard') }}">Dashboard</a></li>
                                        <form action="{{ route('logout') }}" method="post">
                                            @csrf
                                            <li><button type="submit"
                                                    class="dropdown-item border-radius-md">Logout</button></li>
                                        </form>
                                    </ul>
                                </div>
                            @elseif (Auth::check() && Auth::user()->role === 'customer')
                                <div class="btn-group d-none d-lg-block">
                                    <button class="btn bg-transparent mt-0 mb-0 p-0" type="button"
                                        data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                                        <img src="{{ asset('assets-home/img/team-3.jpg') }}" class="avatar avatar-sm"
                                            alt="avatar">
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-lg-end px-2 py-3 mt-2">
                                        <li><a class="dropdown-item border-radius-md"
                                                href="{{ route('customer.dashboard') }}">Dashboard</a></li>
                                        <form action="{{ route('logout') }}" method="post">
                                            @csrf
                                            <li><button type="submit"
                                                    class="dropdown-item border-radius-md">Logout</button></li>
                                        </form>
                                    </ul>
                                </div>
                            @endif
                        @endauth
                        @guest
                            <!-- Login -->
                            <a href="{{ route('login') }}"
                                class="btn bg-gradient-success text-bolder btn-sm mb-0 ms-1 mt-2 mt-md-0 d-none d-lg-block">
                                Login
                            </a>
                        @endguest
                    </div>
                </li>
            </ul>

        </div>
    </div>
</nav>
