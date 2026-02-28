<x-layout.appMerchantDashboard>
    @section('title', 'Ubah Password - Katering Marketplace')

    <div class="container-fluid py-2">
        <div class="row">
            <div class="col-12 col-lg-6 m-auto mt-5">
                <div class="card">
                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                            <h6 class="mb-0 text-white text-center font-weight-bolder">Ubah password</h6>
                            <p class="text-sm text-center mb-0">
                                Ubah password akun anda disini.
                            </p>
                        </div>
                    </div>

                    <div class="card-body pt-3 pb-3">
                        @if ($errors->any())
                            <div class="alert alert-danger text-white" role="alert">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('merchant.update.password') }}">
                            @csrf
                            <!-- Password Lama -->
                            <div class="input-group input-group-static my-4">
                                <label>Password lama</label>
                                <div class="input-group">
                                    <input type="password" name="current_password" id="current_password"
                                        class="form-control" placeholder="Password lama anda">
                                    <span class="input-group-text toggle-password"
                                        style="cursor: pointer; display: none; z-index: 10; padding-right: 5px; top: 30%; transform: translateY(-50%);"
                                        id="toggleCurrentPassword">
                                        <i class="fa fa-eye" id="eyeCurrentIcon"></i>
                                    </span>
                                </div>
                            </div>

                            <!-- Password Baru -->
                            <div class="input-group input-group-static my-4">
                                <label>Password baru</label>
                                <div class="input-group">
                                    <input type="password" name="new_password" id="new_password" class="form-control"
                                        placeholder="Password baru anda">
                                    <span class="input-group-text toggle-password"
                                        style="cursor: pointer; display: none; z-index: 10; padding-right: 5px; top: 30%; transform: translateY(-50%);"
                                        id="toggleNewPassword">
                                        <i class="fa fa-eye" id="eyeNewIcon"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="password-requirements">
                                <small class="text-muted">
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


                            <!-- Konfirmasi Password Baru -->
                            <div class="input-group input-group-static my-4">
                                <label>Konfirmasi password baru</label>
                                <div class="input-group">
                                    <input type="password" name="new_password_confirmation"
                                        id="new_password_confirmation" class="form-control"
                                        placeholder="Konfirmasi password baru">
                                    <span class="input-group-text toggle-password"
                                        style="cursor: pointer; display: none; z-index: 10; padding-right: 5px; top: 30%; transform: translateY(-50%);"
                                        id="toggleConfirmPassword">
                                        <i class="fa fa-eye" id="eyeConfirmIcon"></i>
                                    </span>
                                </div>
                            </div>

                            <button type="submit" class="btn bg-gradient-dark mb-0 float-end">Perbarui
                                Password</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @section('script')

        <!-- function toggle visibility -->
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Password fields
                const passwordFields = [{
                        input: document.getElementById("current_password"),
                        toggle: document.getElementById("toggleCurrentPassword"),
                        icon: document.getElementById("eyeCurrentIcon")
                    },
                    {
                        input: document.getElementById("new_password"),
                        toggle: document.getElementById("toggleNewPassword"),
                        icon: document.getElementById("eyeNewIcon")
                    },
                    {
                        input: document.getElementById("new_password_confirmation"),
                        toggle: document.getElementById("toggleConfirmPassword"),
                        icon: document.getElementById("eyeConfirmIcon")
                    }
                ];

                // Function to update visibility of toggle icon
                const updatePasswordIconVisibility = (inputField, toggleIcon) => {
                    toggleIcon.style.display = inputField.value.length > 0 ? "block" : "none";
                };

                // Add event listeners to update visibility
                passwordFields.forEach(({
                    input,
                    toggle,
                    icon
                }) => {
                    input.addEventListener("input", function() {
                        updatePasswordIconVisibility(input, toggle);
                    });

                    input.addEventListener("focus", function() {
                        updatePasswordIconVisibility(input, toggle);
                    });

                    input.addEventListener("blur", function() {
                        if (input.value.length === 0) {
                            toggle.style.display = "none";
                        }
                    });

                    // Toggle password visibility
                    toggle.addEventListener("click", function() {
                        const isPasswordVisible = input.type === "password";
                        input.type = isPasswordVisible ? "text" : "password";
                        icon.classList.toggle("fa-eye", !isPasswordVisible);
                        icon.classList.toggle("fa-eye-slash", isPasswordVisible);
                    });
                });
            });
        </script>

        <!-- function persyaratan password -->
        <script>
            document.getElementById('new_password').addEventListener('input', function() {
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
        </script>

    @endsection
</x-layout.appMerchantDashboard>
