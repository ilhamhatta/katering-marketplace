<nav class="navbar navbar-main navbar-expand-lg position-sticky mt-2 top-1 px-0 mx-3 shadow-none border-radius-xl z-index-sticky"
    id="navbarBlur" data-scroll="true">
    <div class="container-fluid py-1 px-3">
        <div class="sidenav-toggler sidenav-toggler-inner d-xl-block d-none ">
            <a href="javascript:;" class="nav-link text-body p-0">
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
                        <!-- Breadcrumb dengan tautan -->
                        <li class="breadcrumb-item text-sm">
                            <a class="opacity-5 text-dark" href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['name'] }}</a>
                        </li>
                    @else
                        <!-- Breadcrumb tanpa tautan (halaman aktif) -->
                        <li class="breadcrumb-item text-sm text-dark active font-weight-bold" aria-current="page">
                            {{ $breadcrumb['name'] }}
                        </li>
                    @endif
                @endforeach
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
                <li class="nav-item">
                    <a href="javascript:;" class="nav-link text-body p-0 position-relative">
                        <i class="material-symbols-rounded me-sm-1">
                            account_circle
                        </i>
                    </a>
                </li>

                <li class="nav-item px-3">
                    <a href="javascript:;" class="nav-link text-body p-0">
                        <i class="material-symbols-rounded fixed-plugin-button-nav cursor-pointer">
                            settings
                        </i>
                    </a>
                </li>

                <li class="nav-item dropdown pe-2">
                    <a href="javascript:;" class="nav-link text-body p-0 position-relative" id="dropdownMenuButton"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="material-symbols-rounded cursor-pointer">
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
                                    <div class="my-auto">
                                        <span class="material-symbols-rounded">
                                            email
                                        </span>
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="text-sm font-weight-normal mb-0">
                                            New message from Laur
                                        </h6>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a class="dropdown-item border-radius-md" href="javascript:;">
                                <div class="d-flex align-items-center py-1">
                                    <div class="my-auto">
                                        <span class="material-symbols-rounded">
                                            headphones
                                        </span>
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="text-sm font-weight-normal mb-0">
                                            New album by Travis Scott
                                        </h6>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item border-radius-md" href="javascript:;">
                                <div class="d-flex align-items-center py-1">
                                    <div class="my-auto">
                                        <span class="material-symbols-rounded">
                                            shopping_cart
                                        </span>
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="text-sm font-weight-normal mb-0">
                                            Payment successfully completed
                                        </h6>
                                    </div>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item mb-2 d-xl-none ps-3 d-flex align-items-center">
                    <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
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
