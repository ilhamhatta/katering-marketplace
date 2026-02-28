<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets-home/img/logo.jpg') }}" />
    <link rel="icon" type="image/png" href="{{ asset('assets-home/img/logo.jpg') }}" />
    <title>@yield('title', 'Katering Marketplace')</title>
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
    @yield('css')
</head>

<body class="g-sidenav-show bg-gray-100 d-flex flex-column min-vh-100">
    <!-- Sidebar -->
    <x-dashboard.merchant-sidebar></x-dashboard.merchant-sidebar>
    <!-- End Sidebar -->

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg flex-grow-1">
        <!-- Navbar -->
        <x-dashboard.merchant-navbar></x-dashboard.merchant-navbar>


        {{ $slot }}

    </main>

    <!-- Footer -->
    <x-dashboard.dashboard-footer></x-dashboard.dashboard-footer>
    <!-- End Footer -->

    <!--   Core JS Files   -->
    <script src="{{ asset('assets-dashboard/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/core/bootstrap.min.js') }}"></script>

    <!--   Core Plugins Files   -->
    <script src="{{ asset('assets-dashboard/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets-dashboard/js/plugins/smooth-scrollbar.min.js') }}"></script>

    @yield('script')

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
