<!DOCTYPE html>
<html lang="en" itemscope itemtype="http://schema.org/WebPage">

<head head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets-home/img/logo.jpg') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets-home/img/logo.jpg') }}">

    <title>@yield('title', 'Marketplace Katering')</title>

    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />

    <!-- Nucleo Icons -->
    <link href="{{ asset('assets-home/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets-home/css/nucleo-svg.css') }}" rel="stylesheet" />

    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/cc0612eb3d.js" crossorigin="anonymous"></script>

    <!-- Material Icons -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />

    <!-- CSS Files -->
    <link id="pagestyle" href="{{ asset('assets-home/css/material-kit.css') }}" rel="stylesheet" />

</head>

<body class="index-page bg-gray-200">

    <div class="container position-sticky z-index-sticky top-0">
        <div class="row">
            <div class="col-12">
                <x-navbar-home></x-navbar-home>
            </div>
        </div>
    </div>

    @if (!isset($noHeader))
        <header class="header-2">
            <div class="page-header min-vh-75 relative"
                style="background-image: url('{{ $headerImage ?? asset('assets-home/img/bg-home.jpeg') }}')">
                <span class="mask bg-gradient-dark opacity-4"></span>
                <div class="container">
                    <div class="row">
                        <div class="col-lg-7 text-center mx-auto">
                            <h1 class="text-white font-weight-black pt-3 mt-n5">{{ $headerTitle ?? 'Judul Default' }}
                            </h1>
                            <p class="lead text-white mt-3">
                                {{ $headerDescription ?? 'Deskripsi default untuk halaman ini.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </header>
    @endif

    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <div class="card card-body blur shadow-blur mx-3 mx-md-4 {{ $extraMargin ?? '' }}">

            {{ $slot }}
        </div>
    </div>

    <x-footer></x-footer>

    <!-- Core JS Files -->
    <script src="{{ asset('assets-home/js/core/popper.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets-home/js/core/bootstrap.min.js') }}" type="text/javascript"></script>

    <!-- Plugins JS Files -->
    <script src="{{ asset('assets-home/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/countup.min.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/choices.min.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/prism.min.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/highlight.min.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/rellax.min.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/tilt.min.js') }}"></script>

    <!-- Template JS Files -->
    <script src="{{ asset('assets-home/js/material-kit.min.js') }}" type="text/javascript"></script>

    <script type="text/javascript">
        if (document.getElementById('state1')) {
            const countUp = new CountUp('state1', document.getElementById("state1").getAttribute("countTo"));
            if (!countUp.error) {
                countUp.start();
            } else {
                console.error(countUp.error);
            }
        }
        if (document.getElementById('state2')) {
            const countUp1 = new CountUp('state2', document.getElementById("state2").getAttribute("countTo"));
            if (!countUp1.error) {
                countUp1.start();
            } else {
                console.error(countUp1.error);
            }
        }
        if (document.getElementById('state3')) {
            const countUp2 = new CountUp('state3', document.getElementById("state3").getAttribute("countTo"));
            if (!countUp2.error) {
                countUp2.start();
            } else {
                console.error(countUp2.error);
            };
        }
    </script>

    @yield('script')
</body>

</html>
