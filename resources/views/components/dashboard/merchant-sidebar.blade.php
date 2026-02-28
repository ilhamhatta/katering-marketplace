<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2 bg-white my-2"
    id="sidenav-main">
    <div class="sidenav-header text-center">
        <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>
        <a href="{{ route('home') }}">
            <img src="{{ asset('assets-home/img/logo-katering.jpg') }}" class="img-fluid p-2" alt="main_logo" />
        </a>
    </div>
    <hr class="horizontal dark mt-0 mb-2" />
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <div class="nav-item mb-2 mt-0">
                <a href="{{ route('merchant.profile.index') }}" class="nav-link text-dark" role="button">
                    @php
                        $defaultProfileImage = asset('storage/default/default_profile_image.jpg');

                        // Ambil path dari database
                        $profileImagePath = Auth::user()->profile->photo_url ?? null;

                        // Pastikan path tidak kosong dan file ada di storage
                        $profileImage =
                            $profileImagePath && Storage::disk('public')->exists($profileImagePath)
                                ? asset('storage/' . $profileImagePath)
                                : $defaultProfileImage;
                    @endphp
                    <img src="{{ $profileImage }}" class="avatar">
                    <span class="nav-link-text ms-2 ps-1">{{ Auth::user()->profile->catering_name }}</span>
                </a>
            </div>
            <hr class="horizontal dark mt-0">
            <li class="nav-item">
                <a class="nav-link {{ Route::is('merchant.dashboard') ? 'active bg-gradient-dark text-white' : 'text-dark' }}"
                    href="{{ route('merchant.dashboard') }}">
                    <i class="material-symbols-rounded opacity-5">dashboard</i>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is(['merchant.menu.index', 'merchant.menu.create', 'merchant.menu.edit', 'merchant.menu.show']) ? 'active bg-gradient-dark text-white' : 'text-dark' }}"
                    href="{{ route('merchant.menu.index') }}">
                    <i class="material-symbols-rounded opacity-5">local_dining</i>
                    <span class="nav-link-text ms-1">Manajemen Menu</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is('merchant.pesanan') ? 'active bg-gradient-dark text-white' : 'text-dark' }}"
                    href="{{ route('merchant.pesanan') }}">
                    <i class="material-symbols-rounded opacity-5">receipt_long</i>
                    <span class="nav-link-text ms-1">Pesanan dan Invoice</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is('merchant.laporan') ? 'active bg-gradient-dark text-white' : 'text-dark' }}"
                    href="{{ route('merchant.laporan') }}">
                    <i class="material-symbols-rounded opacity-5">view_in_ar</i>
                    <span class="nav-link-text ms-1">Laporan Transaksi</span>
                </a>
            </li>
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">
                    Account pages
                </h6>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is(['merchant.profile.index', 'merchant.profile.edit']) ? 'active bg-gradient-dark text-white' : 'text-dark' }}"
                    href="{{ route('merchant.profile.index') }}">
                    <i class="material-symbols-rounded opacity-5">person</i>
                    <span class="nav-link-text ms-1">Profile</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is('merchant.password') ? 'active bg-gradient-dark text-white' : 'text-dark' }}"
                    href="{{ route('merchant.password') }}">
                    <i class="material-symbols-rounded opacity-5">password</i>
                    <span class="nav-link-text ms-1">Ubah Password</span>
                </a>
            </li>
        </ul>
    </div>
    <div class="sidenav-footer position-absolute w-100 bottom-0">
        <div class="mx-3">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn bg-gradient-dark w-100" type="submit">Logout</button>
            </form>
        </div>
    </div>
</aside>
