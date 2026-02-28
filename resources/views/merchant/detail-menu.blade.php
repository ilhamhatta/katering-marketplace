<x-layout.appMerchantDashboard>
    @section('title', 'Detail Menu - Katering Marketplace')

    <div class="container-fluid py-2">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-4">Detail Menu : {{ $menu->name }}</h5>
                        <div class="row">
                            <div class="col-xl-5 col-lg-6 text-center">
                                @if (file_exists(storage_path('app/public/' . $menu->image_url)))
                                    <img class="w-100 border-radius-lg shadow-lg mx-auto"
                                        src="{{ asset('storage/' . $menu->image_url) }}" alt="{{ $menu->name }}">
                                @else
                                    <img class="w-100 border-radius-lg shadow-lg mx-auto"
                                        src="{{ asset('storage/default/default-image.jpg') }}" alt="Default Menu">
                                @endif
                            </div>
                            <div class="col-lg-5 mx-auto">
                                <h3 class="mt-lg-0 mt-4">{{ $menu->name }}</h3>
                                <div class="rating">
                                    <i class="material-symbols-rounded text-lg">grade</i>
                                    <i class="material-symbols-rounded text-lg">grade</i>
                                    <i class="material-symbols-rounded text-lg">grade</i>
                                    <i class="material-symbols-rounded text-lg">grade</i>
                                    <i class="material-symbols-rounded text-lg">star_outline</i>
                                </div>
                                <br>
                                <h6 class="mb-0 mt-3">Price</h6>
                                <h5>Rp {{ number_format($menu->price, 0, ',', '.') }}</h5>
                                <span class="badge badge-success">In Stock</span>
                                <br>
                                <label class="mt-4 text-dark text-bolder">Deskripsi</label>
                                <ul>
                                    {!! $menu->description !!}
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-12">
                            <h5 class="ms-3">Menu Lainnya</h5>
                            <div class="table table-responsive">
                                <table class="table align-items-center mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-uppercase text-dark text-xxs font-weight-bolder opacity-7">
                                                Menu</th>
                                            <th
                                                class="text-center text-uppercase text-dark text-xxs font-weight-bolder opacity-7">
                                                Kategori</th>
                                            <th
                                                class="text-uppercase text-dark text-xxs font-weight-bolder opacity-7 ps-2">
                                                Harga</th>
                                            <th
                                                class="text-uppercase text-dark text-xxs font-weight-bolder opacity-7 ps-2">
                                                Review</th>
                                            <th
                                                class="text-center text-uppercase text-dark text-xxs font-weight-bolder opacity-7">
                                                Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($latestMenus as $menu)
                                            <tr>
                                                <td>
                                                    <div class="d-flex px-2 py-1">
                                                        <div>
                                                            @php
                                                                $imagePath = $menu->image_url;
                                                                $imageExists = Storage::disk('public')->exists(
                                                                    $imagePath,
                                                                );
                                                            @endphp

                                                            @if ($imageExists)
                                                                <img src="{{ asset('storage/' . $menu->image_url) }}"
                                                                    class="avatar avatar-md me-3"
                                                                    alt="{{ $menu->name }}">
                                                            @else
                                                                <img class="avatar avatar-md me-3"
                                                                    src="{{ asset('storage/default/default-image.jpg') }}"
                                                                    alt="Default Image">
                                                            @endif

                                                        </div>
                                                        <div class="d-flex flex-column justify-content-center">
                                                            <h6 class="mb-0 text-sm">{{ $menu->name }}</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="align-middle text-sm text-center">
                                                    <span class="text-dark text-sm">{{ $menu->category->name }}</span>
                                                </td>
                                                <td>
                                                    <p class="text-sm text-dark mb-0">Rp
                                                        {{ number_format($menu->price, 2, ',', '.') }}</p>
                                                </td>
                                                <td>
                                                    <div class="rating ms-lg-n4">
                                                        <i class="material-symbols-rounded text-lg">grade</i>
                                                        <i class="material-symbols-rounded text-lg">grade</i>
                                                        <i class="material-symbols-rounded text-lg">grade</i>
                                                        <i class="material-symbols-rounded text-lg">grade</i>
                                                        <i class="material-symbols-rounded text-lg">star_outline</i>
                                                    </div>
                                                </td>

                                                <td class="align-middle text-center">
                                                    <a href="{{ route('merchant.menu.show', $menu->slug) }}"
                                                        data-bs-toggle="tooltip" data-bs-original-title="Detail Menu">
                                                        <i
                                                            class="material-symbols-rounded text-info position-relative text-lg">visibility</i>
                                                    </a>
                                                    {{-- <span class="text-secondary text-sm">230019</span> --}}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>


</x-layout.appMerchantDashboard>
{{-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="../../../assets/img/apple-icon.png">
    <link rel="icon" type="image/png" href="../../../assets/img/favicon.png">
    <title>
        Material Dashboard 2 PRO by Creative Tim
    </title>
    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
    <!-- Nucleo Icons -->
    <link href="{{ asset('assets-dashboard/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets-dashboard/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <!-- Material Icons -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <!-- CSS Files -->
    <link id="pagestyle" href="{{ asset('assets-dashboard/css/material-dashboard.min.css') }}" rel="stylesheet" />
</head>

<body class="g-sidenav-show  bg-gray-100">

    <!-- Sidebar -->
    <x-dashboard.merchant-sidebar></x-dashboard.merchant-sidebar>
    <!-- End Sidebar -->


    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">

        <!-- Navbar -->
        <x-dashboard.merchant-navbar></x-dashboard.merchant-navbar>
        <!-- End Navbar -->

        <div class="container-fluid py-2">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-4">Detail Menu : {{ $menu->name }}</h5>
                            <div class="row">
                                <div class="col-xl-5 col-lg-6 text-center">
                                    @if ($menu->image_url)
                                        <img class="w-100 border-radius-lg shadow-lg mx-auto"
                                            src="{{ asset('storage/' . $menu->image_url) }}" alt="{{ $menu->name }}">
                                    @else
                                        <img class="w-100 border-radius-lg shadow-lg mx-auto"
                                            src="{{ asset('images/default-menu.png') }}" alt="Default Menu">
                                    @endif

                                </div>
                                <div class="col-lg-5 mx-auto">
                                    <h3 class="mt-lg-0 mt-4">{{ $menu->name }}</h3>
                                    <div class="rating">
                                        <i class="material-symbols-rounded text-lg">grade</i>
                                        <i class="material-symbols-rounded text-lg">grade</i>
                                        <i class="material-symbols-rounded text-lg">grade</i>
                                        <i class="material-symbols-rounded text-lg">grade</i>
                                        <i class="material-symbols-rounded text-lg">star_outline</i>
                                    </div>
                                    <br>
                                    <h6 class="mb-0 mt-3">Price</h6>
                                    <h5>Rp {{ number_format($menu->price, 0, ',', '.') }}</h5>
                                    <span class="badge badge-success">In Stock</span>
                                    <br>
                                    <label class="mt-4 text-dark text-bolder">Deskripsi</label>
                                    <ul>
                                        {!! $menu->description !!}
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <x-dashboard.dashboard-footer></x-dashboard.dashboard-footer>
        </div>
    </main>


    <!--   Core JS Files   -->
    <script src="{{ asset('assets-dashboard/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/plugins/smooth-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/plugins/datatables.js') }}"></script>
    <script>
        if (document.getElementById('products-list')) {
            const dataTableSearch = new simpleDatatables.DataTable("#products-list", {
                searchable: true,
                fixedHeight: false,
                perPage: 7
            });

            document.querySelectorAll(".export").forEach(function(el) {
                el.addEventListener("click", function(e) {
                    var type = el.dataset.type;

                    var data = {
                        type: type,
                        filename: "material-" + type,
                    };

                    if (type === "csv") {
                        data.columnDelimiter = "|";
                    }

                    dataTableSearch.export(data);
                });
            });
        };
    </script>
    <!-- Kanban scripts -->
    <script src="{{ asset('assets-dashboard/js/plugins/dragula/dragula.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/plugins/jkanban/jkanban.min.js') }}"></script>
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="{{ asset('assets-dashboard/js/material-dashboard.min.js') }}"></script>
</body>

</html> --}}
