<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets-home/img/apple-icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets-home/img/favicon.png') }}">
    <title>
        Katering - Login
    </title>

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
    <link id="pagestyle" href="{{ asset('assets-home/css/material-kit-pro.min.css') }}" rel="stylesheet" />

</head>

<body>

    <main class="main-content mt-0 ps">
        <div class="page-header min-vh-100" style="background-image: url({{ asset('assets-home/img/bg-gray.jpg') }});">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-7">
                        <div class="card">
                            <div class="card-body px-lg-5 py-lg-5 text-center">
                                <div class="text-center text-muted mb-4">
                                    <h2>Verifikasi Email</h2>

                                    @if (session('message'))
                                        <div class="text-white alert alert-info">
                                            {{ session('message') }}
                                        </div>
                                    @endif

                                    @if (session('status'))
                                        <div class="text-white alert alert-info">
                                            {{ session('status') }}
                                        </div>
                                    @endif

                                </div>

                                <div class="text-center">
                                    <form action="{{ route('verification.send') }}" method="POST" id="resend-form">
                                        @csrf
                                        <button type="submit" class="btn bg-gradient-dark w-100" id="resend-button"
                                            disabled>Kirim Ulang Verifikasi</button>
                                        <p id="countdown-message" class="mt-2">
                                            Anda dapat mengirim ulang email dalam <span id="countdown">60</span> detik.
                                        </p>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
            <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
        </div>
        <div class="ps__rail-y" style="top: 0px; right: 0px;">
            <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div>
        </div>
    </main>

    <script>
        // Durasi countdown dalam detik (misalnya 1 menit = 60 detik)
        let countdownTime = 60;

        // Elemen yang diperlukan
        const countdownElement = document.getElementById("countdown");
        const resendButton = document.getElementById("resend-button");
        const countdownMessage = document.getElementById("countdown-message");

        // Fungsi untuk memperbarui countdown timer
        const timer = setInterval(() => {
            if (countdownTime <= 0) {
                clearInterval(timer); // Hentikan timer jika countdown selesai
                countdownMessage.style.display = "none"; // Sembunyikan pesan countdown
                resendButton.removeAttribute("disabled"); // Aktifkan tombol
            } else {
                countdownTime--;
                countdownElement.textContent = countdownTime; // Update waktu pada UI
            }
        }, 1000);
    </script>
    <!--   Core JS Files   -->
    <script src="{{ asset('assets-home/js/core/popper.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets-home/js/core/bootstrap.min.js') }}" type="text/javascript"></script>

    <!--   Core Plugins Files   -->
    <script src="{{ asset('assets-home/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/typedjs.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/parallax.min.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/nouislider.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets-home/js/plugins/anime.min.js') }}" type="text/javascript"></script>

    <!--  Google Maps Plugin    -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTTfWur0PDbZWPr7Pmq8K3jiDp0_xUziI"></script>
    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script src="{{ asset('assets-home/js/material-kit-pro.min.js') }}" type="text/javascript"></script>
</body>

</html>
