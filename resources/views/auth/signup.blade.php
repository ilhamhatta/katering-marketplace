<!DOCTYPE html>
<html lang="en" itemscope itemtype="http://schema.org/WebPage">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets-home/img/logo.jpg') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets-home/img/logo.jpg') }}">
    <title>
        Daftar - Katering Marketplace
    </title>

    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
    <!-- Nucleo Icons -->
    <link href="{{ asset('/assets-home/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets-home/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/cc0612eb3d.js" crossorigin="anonymous"></script>
    <!-- Material Icons -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <!-- CSS Files -->
    <link id="pagestyle" href="{{ asset('assets-home/css/material-kit-pro.min.css') }}" rel="stylesheet" />

</head>

<body class="sign-up-illustration">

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
                        <div class="position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center"
                            style="background-image: url('{{ asset('assets-home/img/illustrations/register-bg.jpeg') }}'); background-size: cover;"
                            loading="lazy">
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column ms-auto me-auto ms-lg-auto me-lg-5">
                        <div class="card card-plain mt-7">
                            <div class="card-header">
                                <h4 class="font-weight-bolder">Daftar</h4>
                                <p class="mb-0">Lengkapi data pendaftaran dibawah.</p>
                            </div>
                            <div class="card-body">
                                <form role="form" method="POST" action="{{ route('register.submit') }}">
                                    @csrf
                                    <div
                                        class="input-group input-group-outline mb-3 @error('name') is-invalid @enderror">
                                        <label class="form-label">Nama</label>
                                        <input name="name" value="{{ old('name') }}" type="text"
                                            class="form-control" autofocus required>
                                    </div>
                                    @error('name')
                                        <span class="text-danger text-sm">{{ $message }}</span>
                                    @enderror

                                    <div
                                        class="input-group input-group-outline my-3 @error('email') is-invalid @enderror">
                                        <label class="form-label">
                                            Email</label>
                                        <input name="email" value="{{ old('email') }}" type="email"
                                            class="form-control" required>
                                    </div>
                                    @error('email')
                                        <div class="text-danger text-sm">{{ $message }}</div>
                                    @enderror

                                    <!-- Password -->
                                    <div
                                        class="input-group input-group-outline my-3 @error('password') is-invalid @enderror position-relative">
                                        <label class="form-label">Password</label>
                                        <input id="password" name="password" type="password" class="form-control"
                                            required>
                                        <span class="position-absolute end-0 translate-middle-y me-3"
                                            style="cursor: pointer; right: 10px; top: 50%; transform: translateY(-50%); display: none; z-index: 5;"
                                            id="togglePassword">
                                            <i class="fa fa-eye" id="eyeIcon"></i>
                                        </span>
                                    </div>
                                    @error('password')
                                        <div class="text-danger text-sm">{{ $message }}</div>
                                    @enderror

                                    <!-- Persyaratan Password -->
                                    <div class="password-requirements">
                                        <small class="text-dark">
                                            <ul>
                                                <li id="length" class="invalid">Minimal 8 karakter</li>
                                                <li id="uppercase" class="invalid">Termasuk huruf besar</li>
                                                <li id="lowercase" class="invalid">Termasuk huruf kecil</li>
                                                <li id="number" class="invalid">Termasuk angka</li>
                                                <li id="special" class="invalid">Termasuk karakter khusus (misalnya !,
                                                    @, #, $)</li>
                                            </ul>
                                        </small>
                                    </div>

                                    <!-- Konfirmasi Password -->
                                    <div class="input-group input-group-outline my-3 position-relative">
                                        <label class="form-label">Konfirmasi Password</label>
                                        <input id="password_confirmation" name="password_confirmation" type="password"
                                            class="form-control" required>
                                        <span class="position-absolute end-0 translate-middle-y me-3"
                                            style="cursor: pointer; right: 10px; top: 50%; transform: translateY(-50%); display: none; z-index: 5;"
                                            id="togglePasswordConfirmation">
                                            <i class="fa fa-eye" id="eyeIconConfirmation"></i>
                                        </span>
                                    </div>

                                    <div class="input-group input-group-static my-3">
                                        <label for="exampleFormControlSelect1" class="ms-0 text-bold text-dark">Daftar
                                            Sebagai</label>
                                        <select name="role" class="form-control" id="exampleFormControlSelect1">
                                            <option disabled selected>Pilih opsi ini</option>
                                            <option value="merchant" {{ old('role') == 'merchant' ? 'selected' : '' }}>
                                                Saya ingin menyedia makanan (Merchant)</option>
                                            <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>
                                                Saya ingin mencari makanan (Customer)</option>
                                        </select>
                                    </div>
                                    @error('role')
                                        <div class="text-danger text-sm">{{ $message }}</div>
                                    @enderror

                                    <div class="form-check form-check-info text-start ps-0 my-3">
                                        <input class="form-check-input" type="checkbox" name="terms"
                                            id="flexCheckDefault" {{ old('terms') ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="flexCheckDefault">
                                            I agree the <a href="javascript:;"
                                                class="text-dark font-weight-bolder">Terms and Conditions</a>
                                        </label>
                                        @error('terms')
                                            <span class="text-danger text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="text-center">
                                        <button type="submit"
                                            class="btn btn-lg bg-gradient-info btn-lg w-100 mb-4">Daftar</button>
                                        <a href="{{ route('login') }}" class="text-bold text-success mx-auto">Sudah
                                            mempunyai akun?</a>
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

    <script src="{{ asset('assets-home/js/material-kit-pro.min.js') }}" type="text/javascript"></script>

</body>

</html>
