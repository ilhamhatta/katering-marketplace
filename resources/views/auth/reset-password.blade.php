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

<body class="">

    <!-- Navbar -->
    <x-navbar-home></x-navbar-home>
    <!-- End Navbar -->

    <main class="main-content  mt-0">
        <section>
            <div class="page-header min-vh-100">
                <div class="container">
                    <div class="row">
                        <div
                            class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 start-0 text-center justify-content-center flex-column">
                            <div class="position-relative bg-gradient-dark h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center"
                                style="background-image: url('{{ asset('assets-dashboard/img/illustrations/illustration-reset.jpg') }}'); background-size: cover;">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column ms-auto me-auto ms-lg-auto me-lg-5">
                            <div class="card card-plain">
                                <div class="card-header">
                                    <h4 class="font-weight-bolder">Reset password</h4>
                                    <p class="mb-0">You will receive an e-mail in maximum 60 seconds</p>
                                </div>
                                @if ($errors->any())
                                    <div class="alert alert-danger text-white text-sm" role="alert">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <form role="form" method="POST" action="{{ route('password.update') }}">
                                        @csrf

                                        <input type="hidden" name="token" value="{{ $token }}">

                                        <div class="input-group input-group-outline mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control"
                                                value="{{ $email ?? old('email') }}" required autofocus>
                                        </div>

                                        <!-- Password -->
                                        <div class="input-group input-group-outline my-3 position-relative">
                                            <label class="form-label">Password</label>
                                            <input id="password" name="password" type="password" class="form-control"
                                                required>
                                            <span class="position-absolute end-0 translate-middle-y me-3"
                                                style="cursor: pointer; right: 10px; top: 50%; transform: translateY(-50%); display: none; z-index: 5;"
                                                id="togglePassword">
                                                <i class="fa fa-eye" id="eyeIcon"></i>
                                            </span>
                                        </div>

                                        <!-- Persyaratan Password -->
                                        <div class="password-requirements">
                                            <small class="text-muted">
                                                <ul>
                                                    <li id="length" class="invalid">Minimal 8 karakter</li>
                                                    <li id="uppercase" class="invalid">Termasuk huruf besar</li>
                                                    <li id="lowercase" class="invalid">Termasuk huruf kecil</li>
                                                    <li id="number" class="invalid">Termasuk angka</li>
                                                    <li id="special" class="invalid">Termasuk karakter khusus
                                                        (misalnya !,
                                                        @, #, $)</li>
                                                </ul>
                                            </small>
                                        </div>

                                        <!-- Konfirmasi Password -->
                                        <div class="input-group input-group-outline my-3 position-relative">
                                            <label class="form-label">Konfirmasi Password</label>
                                            <input id="password_confirmation" name="password_confirmation"
                                                type="password" class="form-control" required>
                                            <span class="position-absolute end-0 translate-middle-y me-3"
                                                style="cursor: pointer; right: 10px; top: 50%; transform: translateY(-50%); display: none; z-index: 5;"
                                                id="togglePasswordConfirmation">
                                                <i class="fa fa-eye" id="eyeIconConfirmation"></i>
                                            </span>
                                        </div>

                                        <div class="text-center">
                                            <button type="submit"
                                                class="btn btn-lg bg-gradient-info btn-lg w-100 mt-4 mb-0">Reset
                                                Password</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!--   Core JS Files   -->
    <script src="{{ asset('assets-dashboardPro/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets-dashboardPro/js/core/bootstrap.min.js') }}"></script>

    <!--  Plugins JS Files -->
    <script src="{{ asset('assets-dashboardPro/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets-dashboardPro/js/plugins/smooth-scrollbar.min.js') }}"></script>
    <!-- Kanban scripts -->
    <script src="{{ asset('assets-dashboardPro/js/plugins/dragula/dragula.min.js') }}"></script>
    <script src="{{ asset('assets-dashboardPro/js/plugins/jkanban/jkanban.min.js') }}"></script>


    <script>
        //check password
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;

            // Cek panjang password (min 8 karakter)
            const lengthValid = password.length >= 8;
            document.getElementById('length').classList.toggle('text-success', lengthValid);
            document.getElementById('length').classList.toggle('text-danger', !lengthValid);

            // Cek apakah password mengandung huruf besar
            const uppercaseValid = /[A-Z]/.test(password);
            document.getElementById('uppercase').classList.toggle('text-success', uppercaseValid);
            document.getElementById('uppercase').classList.toggle('text-danger', !uppercaseValid);

            // Cek apakah password mengandung huruf kecil
            const lowercaseValid = /[a-z]/.test(password);
            document.getElementById('lowercase').classList.toggle('text-success', lowercaseValid);
            document.getElementById('lowercase').classList.toggle('text-danger', !lowercaseValid);

            // Cek apakah password mengandung angka
            const numberValid = /\d/.test(password);
            document.getElementById('number').classList.toggle('text-success', numberValid);
            document.getElementById('number').classList.toggle('text-danger', !numberValid);

            // Cek apakah password mengandung karakter khusus
            const specialValid = /[!@#$%^&*(),.?":{}|<>]/.test(password);
            document.getElementById('special').classList.toggle('text-success', specialValid);
            document.getElementById('special').classList.toggle('text-danger', !specialValid);
        });

        // validasi konfirmasi password
        document.getElementById('password_confirmation').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const passwordConfirmation = this.value;

            if (password !== passwordConfirmation) {
                document.getElementById('password-match').style.display = 'block';
            } else {
                document.getElementById('password-match').style.display = 'none';
            }
        });

        document.addEventListener("DOMContentLoaded", function() {
            const passwordInput = document.getElementById("password");
            const togglePassword = document.getElementById("togglePassword");
            const eyeIcon = document.getElementById("eyeIcon");

            const passwordConfirmationInput = document.getElementById("password_confirmation");
            const togglePasswordConfirmation = document.getElementById("togglePasswordConfirmation");
            const eyeIconConfirmation = document.getElementById("eyeIconConfirmation");

            // Update visibility of toggle icon for password field
            const updatePasswordIconVisibility = () => {
                togglePassword.style.display = passwordInput.value.length > 0 ? "block" : "none";
            };

            // Update visibility of toggle icon for confirmation password field
            const updateConfirmationPasswordIconVisibility = () => {
                togglePasswordConfirmation.style.display = passwordConfirmationInput.value.length > 0 ?
                    "block" : "none";
            };

            // Saat field password mendapatkan fokus atau nilai berubah
            passwordInput.addEventListener("input", updatePasswordIconVisibility);
            passwordInput.addEventListener("focus", updatePasswordIconVisibility);
            passwordInput.addEventListener("blur", () => {
                if (passwordInput.value.length === 0) {
                    togglePassword.style.display = "none";
                }
            });

            // Saat field konfirmasi password mendapatkan fokus atau nilai berubah
            passwordConfirmationInput.addEventListener("input", updateConfirmationPasswordIconVisibility);
            passwordConfirmationInput.addEventListener("focus", updateConfirmationPasswordIconVisibility);
            passwordConfirmationInput.addEventListener("blur", () => {
                if (passwordConfirmationInput.value.length === 0) {
                    togglePasswordConfirmation.style.display = "none";
                }
            });

            // Fungsi toggle untuk melihat/menyembunyikan password
            togglePassword.addEventListener("click", () => {
                const isPasswordVisible = passwordInput.type === "password";
                passwordInput.type = isPasswordVisible ? "text" : "password";
                eyeIcon.classList.toggle("fa-eye", !isPasswordVisible);
                eyeIcon.classList.toggle("fa-eye-slash", isPasswordVisible);
            });

            // Fungsi toggle untuk melihat/menyembunyikan konfirmasi password
            togglePasswordConfirmation.addEventListener("click", () => {
                const isPasswordVisible = passwordConfirmationInput.type === "password";
                passwordConfirmationInput.type = isPasswordVisible ? "text" : "password";
                eyeIconConfirmation.classList.toggle("fa-eye", !isPasswordVisible);
                eyeIconConfirmation.classList.toggle("fa-eye-slash", isPasswordVisible);
            });
        });
    </script>

    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="{{ asset('assets-home/js/material-kit-pro.min.js') }}" type="text/javascript"></script>
</body>

</html>
