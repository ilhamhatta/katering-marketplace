{{-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets-dashboard/img/apple-icon.png') }}" />
    <link rel="icon" type="image/png" href="{{ asset('assets-dashboard/img/favicon.png') }}" />
    <title>Material Dashboard 3 by Creative Tim</title>
    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
    <!-- Nucleo Icons -->
    <link href="{{ asset('assets-dashboard/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets-dashboard/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/cc0612eb3d.js" crossorigin="anonymous"></script>
    <!-- Material Icons -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <!-- CSS Files -->
    <link id="pagestyle" href="{{ asset('assets-dashboard/css/material-dashboard.min.css') }}" rel="stylesheet" />
</head>

<body class="g-sidenav-show bg-gray-100">

    <!-- Sidebar -->
    <x-dashboard.admin-sidebar></x-dashboard.admin-sidebar>
    <!-- End Sidebar -->

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">

        <!-- Navbar -->
        <x-dashboard.admin-navbar></x-dashboard.admin-navbar>
        <!-- End Navbar -->

        <div class="container-fluid py-2">

            <div class="row">
                <div class="ms-3">
                    <h3 class="mb-0 h4 font-weight-bolder">Hallo, {{ Auth::user()->name }}</h3>
                    <p class="mb-4">
                        Halaman Manajemen Merchant.
                    </p>
                </div>
                <div></div>
            </div>

        </div>

    </main>

    <!--   Core JS Files   -->
    <script src="{{ asset('assets-dashboard/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/core/bootstrap.min.js') }}"></script>

    <!--   Core Plugins Files   -->
    <script src="{{ asset('assets-dashboard/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/plugins/smooth-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/plugins/chartjs.min.js') }}"></script>

    <script>
        var win = navigator.platform.indexOf("Win") > -1;
        if (win && document.querySelector("#sidenav-scrollbar")) {
            var options = {
                damping: "0.5",
            };
            Scrollbar.init(document.querySelector("#sidenav-scrollbar"), options);
        }
    </script>

    <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="{{ asset('assets-dashboard/js/material-dashboard.min.js') }}"></script>
</body>

</html> --}}

<x-layout.appAdminDashboard>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <!-- Card header -->
                <div class="card-header pb-0">
                    <div class="d-lg-flex">
                        <div>
                            <h5 class="mb-0">Manajement Merchant</h5>
                            <p class="text-sm mb-0">
                                A lightweight, extendable, dependency-free javascript HTML table plugin.
                            </p>
                        </div>
                        <div class="ms-auto my-auto mt-lg-0 mt-4">
                            <div class="ms-auto my-auto">
                                <a href="./new-product.html" class="btn bg-gradient-dark btn-sm mb-0"
                                    target="_blank">+&nbsp; New Product</a>
                                <button type="button" class="btn btn-outline-primary btn-sm mb-0"
                                    data-bs-toggle="modal" data-bs-target="#import">
                                    Import
                                </button>
                                <div class="modal fade" id="import" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog mt-lg-10">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="ModalLabel">Import CSV</h5>
                                                <i class="material-symbols-rounded ms-3">file_upload</i>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>You can browse your computer for a file.</p>
                                                <div class="input-group input-group-dynamic mb-3">
                                                    <label class="form-label">Browse file...</label>
                                                    <input type="email" class="form-control" onfocus="focused(this)"
                                                        onfocusout="defocused(this)">
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        id="importCheck" checked="">
                                                    <label class="custom-control-label" for="importCheck">I
                                                        accept the terms and conditions</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn bg-gradient-secondary btn-sm"
                                                    data-bs-dismiss="modal">Close</button>
                                                <button type="button"
                                                    class="btn bg-gradient-dark btn-sm">Upload</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-outline-primary btn-sm export mb-0 mt-sm-0 mt-1" data-type="csv"
                                    type="button" name="button">Export</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pb-0">
                    <div class="table-responsive">
                        <table class="table table-flush" id="products-list">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nama Merchant</th>
                                    <th>Price</th>
                                    <th>SKU</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($merchants as $merchant)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex">
                                                <img class="w-10 ms-3"
                                                    src="https://raw.githubusercontent.com/creativetimofficial/public-assets/master/soft-ui-design-system/assets/img/ecommerce/burberry.jpg"
                                                    alt="undercover">
                                                <h6 class="ms-3 my-auto">{{ $merchant->name }}</h6>
                                            </div>
                                        </td>
                                        <td class="text-sm">Shoes</td>
                                        <td class="text-sm">$869</td>
                                        <td class="text-sm">634729</td>
                                        <td class="text-sm">725</td>
                                        <td>
                                            <span class="badge badge-success badge-sm">in Stock</span>
                                        </td>
                                        <td class="text-sm">
                                            <a href="javascript:;" data-bs-toggle="tooltip"
                                                data-bs-original-title="Preview product">
                                                <i
                                                    class="material-symbols-rounded text-secondary position-relative text-lg">visibility</i>
                                            </a>
                                            <a href="javascript:;" class="mx-3" data-bs-toggle="tooltip"
                                                data-bs-original-title="Edit product">
                                                <i
                                                    class="material-symbols-rounded text-secondary position-relative text-lg">drive_file_rename_outline</i>
                                            </a>
                                            <a href="javascript:;" data-bs-toggle="tooltip"
                                                data-bs-original-title="Delete product">
                                                <i
                                                    class="material-symbols-rounded text-secondary position-relative text-lg">delete</i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            {{-- <tfoot>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>SKU</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </tfoot> --}}
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @section('script')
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
    @endsection

</x-layout.appAdminDashboard>
