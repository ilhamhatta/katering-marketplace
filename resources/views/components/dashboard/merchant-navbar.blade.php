<nav class="navbar navbar-main navbar-expand-lg position-sticky mt-2 top-1 px-0 py-1 mx-3 border-radius-lg z-index-sticky shadow-none"
    id="navbarBlur" data-scroll="true">
    <div class="container-fluid py-1 px-2">
        <div class="sidenav-toggler sidenav-toggler-inner d-xl-block d-none ">
            <a href="javascript:;" class="nav-link p-0 text-body">
                <div class="sidenav-toggler-inner">
                    <i class="sidenav-toggler-line"></i>
                    <i class="sidenav-toggler-line"></i>
                    <i class="sidenav-toggler-line"></i>
                </div>
            </a>
        </div>
        <nav aria-label="breadcrumb" class="ps-2">
            <ol class="breadcrumb bg-transparent mb-0 p-0">
                @foreach ($breadcrumbs as $breadcrumb)
                    @if ($breadcrumb['url'])
                        <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark"
                                href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['name'] }}</a>
                        </li>
                    @else
                        <li class="breadcrumb-item text-sm text-dark active font-weight-bold" aria-current="page">
                            {{ $breadcrumb['name'] }}
                    @endif
                @endforeach
                </li>
            </ol>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                <div class="input-group input-group-outline">
                    <label class="form-label">Search here</label>
                    <input type="text" class="form-control" onfocus="focused(this)" onfocusout="defocused(this)">
                </div>
            </div>
            <ul class="navbar-nav  justify-content-end">
                @auth
                    <li class="nav-item pe-2">
                        <a href="{{ route('merchant.profile.index') }}" class="px-0 py-0 nav-link text-body">
                            <img src="{{ asset('storage/' . $photoUrl) }}" alt="Profil" class="rounded-circle"
                                style="width: 28px; height: 28px; object-fit: cover;">
                        </a>
                    </li>
                @endauth
                <li class="nav-item d-flex align-items-center justify-content-center">
                    <a href="javascript:;" class="nav-link py-0 px-1 line-height-0 text-body">
                        <i class="material-symbols-rounded fixed-plugin-button-nav">
                            settings
                        </i>
                    </a>
                </li>
                <li class="nav-item dropdown py-0 pe-3 d-flex align-items-center justify-content-center">
                    <a href="javascript:;" class="nav-link py-0 px-1 position-relative line-height-0 text-body"
                        id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="material-symbols-rounded">
                            notifications
                        </i>
                        <span
                            class="position-absolute top-5 start-100 translate-middle badge rounded-pill bg-danger border border-white small py-1 px-2">
                            <span class="small">11</span>
                            <span class="visually-hidden">unread notifications</span>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end p-2 me-sm-n4" aria-labelledby="dropdownMenuButton">
                        <li class="mb-2">
                            <a class="dropdown-item border-radius-md" href="javascript:;">
                                <div class="d-flex align-items-center py-1">
                                    <span class="material-symbols-rounded">email</span>
                                    <div class="ms-2">
                                        <h6 class="text-sm font-weight-normal my-auto">
                                            Check new messages
                                        </h6>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a class="dropdown-item border-radius-md" href="javascript:;">
                                <div class="d-flex align-items-center py-1">
                                    <span class="material-symbols-rounded">podcasts</span>
                                    <div class="ms-2">
                                        <h6 class="text-sm font-weight-normal my-auto">
                                            Manage podcast session
                                        </h6>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item border-radius-md" href="javascript:;">
                                <div class="d-flex align-items-center py-1">
                                    <span class="material-symbols-rounded">shopping_cart</span>
                                    <div class="ms-2">
                                        <h6 class="text-sm font-weight-normal my-auto">
                                            Payment successfully completed
                                        </h6>
                                    </div>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                    <a href="javascript:;" class="nav-link p-0 text-body" id="iconNavbarSidenav">
                        <div class="sidenav-toggler-inner">
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                        </div>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
