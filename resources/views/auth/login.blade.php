<!DOCTYPE html>
<html lang="en" itemscope itemtype="http://schema.org/WebPage">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets-home/img/logo.jpg') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets-home/img/logo.jpg') }}">
    <title>
        Login - Katering Marketplace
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

<body class="sign-in-illustration">

    <div class="container position-sticky z-index-sticky top-0">
        <div class="row">
            <div class="col-12">
                <x-navbar-home></x-navbar-home>
            </div>
        </div>
    </div>

    <section>
        <div class="page-header min-vh-100">
            <div class="container">
                <div class="row">
                    <div
                        class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 start-0 text-center justify-content-center flex-column">
                        <div class="position-relative h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center"
                            style="background-image: url('{{ asset('assets-home/img/illustrations/login-bg.jpeg') }}'); background-size: cover;"
                            loading="lazy"></div>
                    </div>
                    <div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column ms-auto me-auto ms-lg-auto me-lg-5">
                        <div class="card card-plain">
                            <div class="mt-8 card-header text-center">
                                <h4 class="font-weight-bolder mb-0">Login</h4>
                                <p class="mb-0">Enter your email and password to sign in</p>
                                <p class="mb-0">Email : <b>admin-katering@example.com</b></p>
                                <p class="mb-0">Password : <b>Admin070301@</b></p>
                                <p class="mb-0">Email : <b>merchant-katering@example.com</b></p>
                                <p class="mb-0">Password : <b>Merchant1@</b></p>
                                <p class="mb-0">Email : <b>customer-katering@example.com</b></p>
                                <p class="mb-0">Password : <b>Customer1@</b></p>
                            </div>

                            <div class="card-body">

                                @if (session('success'))
                                    <div class="alert alert-success text-white" role="alert">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                @if (session('status'))
                                    <div class="alert alert-success text-white text-sm" role="alert">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <form role="form" method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <!-- Menampilkan pesan error umum -->
                                    @if ($errors->has('message'))
                                        <div class="alert alert-danger text-white text-sm" role="alert">
                                            {{ $errors->first('message') }}
                                        </div>
                                    @endif

                                    <div class="input-group input-group-outline mb-3">
                                        <label class="form-label">Email</label>
                                        <input name="email" value="{{ old('email') }}" type="email"
                                            class="form-control">
                                    </div>
                                    @error('email')
                                        <span class="text-danger text-sm">{{ $message }}</span>
                                    @enderror

                                    <div class="input-group input-group-outline my-3 position-relative">
                                        <label class="form-label">Password</label>
                                        <input name="password" id="password" type="password" class="form-control">
                                        <!-- Ikon toggle visibility password -->
                                        <span class="position-absolute end-0 translate-middle-y me-3"
                                            style="cursor: pointer; right: 10px; top: 50%; transform: translateY(-50%); display: none; z-index: 5;"
                                            id="togglePassword">
                                            <i class="fa fa-eye" id="eyeIcon"></i>
                                        </span>
                                    </div>
                                    @error('password')
                                        <span class="text-danger text-sm">{{ $message }}</span>
                                    @enderror

                                    <div class="d-flex align-items-center">
                                        <div class="form-check form-switch d-flex align-items-center mt-3">
                                            <input class="form-check-input" name="remember" type="checkbox"
                                                id="rememberMe">
                                            <label class="form-check-label mb-0 ms-3" for="rememberMe">Remember
                                                me</label>
                                        </div>
                                        <a class="text-xs font-weight-bold ms-auto mt-3"
                                            href="{{ route('password.request') }}">Forgot Password</a>
                                    </div>
                                    <div class="text-center">
                                        <button type="submit"
                                            class="btn btn-lg bg-gradient-info btn-lg w-100 mt-3 mb-2">Login</button>
                                        <div class="d-flex align-items-center ">
                                            <hr class="flex-grow-1" style="border-top: 2px solid #96999e;">
                                            <span class="text-xs mx-3 text-dark"
                                                style="white-space: nowrap;">atau</span>
                                            <hr class="flex-grow-1" style="border-top: 2px solid #96999e;">
                                        </div>
                                        <a href="{{ route('register.form') }}"
                                            class="btn btn-outline-info btn-lg w-100 mt-2 mb-0">
                                            Daftar
                                        </a>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--   Core JS Files   -->
    <script src="{{ asset('assets-home/js/core/popper.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets-home/js/core/bootstrap.min.js') }}" type="text/javascript"></script>

    <!--   Core Plugins Files   -->
    <script src="{{ asset('assets-home/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/typedjs.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/parallax.min.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/nouislider.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets-home/js/plugins/anime.min.js') }}" type="text/javascript"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Field Password
            const passwordInput = document.getElementById("password");
            const togglePassword = document.getElementById("togglePassword");
            const eyeIcon = document.getElementById("eyeIcon");

            // Update visibility of toggle icon for password field
            const updatePasswordIconVisibility = () => {
                togglePassword.style.display = passwordInput.value.length > 0 ? "block" : "none";
            };

            // Update icon visibility for password field when input changes or field is focused
            passwordInput.addEventListener("input", updatePasswordIconVisibility);
            passwordInput.addEventListener("focus", updatePasswordIconVisibility);
            passwordInput.addEventListener("blur", () => {
                if (passwordInput.value.length === 0) {
                    togglePassword.style.display = "none";
                }
            });

            // Toggle password visibility
            togglePassword.addEventListener("click", () => {
                const isPasswordVisible = passwordInput.type === "password";
                passwordInput.type = isPasswordVisible ? "text" : "password";
                eyeIcon.classList.toggle("fa-eye", !isPasswordVisible);
                eyeIcon.classList.toggle("fa-eye-slash", isPasswordVisible);
            });
        });
    </script>

    <!--  Google Maps Plugin    -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTTfWur0PDbZWPr7Pmq8K3jiDp0_xUziI"></script>
    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script src="{{ asset('assets-home/js/material-kit-pro.min.js') }}" type="text/javascript"></script>
</body>

</html>
