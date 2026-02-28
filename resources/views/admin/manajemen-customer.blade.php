<!DOCTYPE html>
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
                        Halaman Manajemen Customer.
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

</html>
