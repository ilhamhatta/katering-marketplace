<x-layout.appMerchantDashboard>
    @section('title', 'Edit Profil - Katering Marketplace')

    <div class="container-fluid py-2">
        <div class="row">
            <div class="col-12">
                <div class="multisteps-form">
                    <!-- Progress bar -->
                    <div class="row">
                        <div class="col-12 col-lg-8 mx-auto my-5">

                            @if (session('status'))
                                <div class="alert alert-success text-white" role="alert">
                                    <span class="alert-icon align-middle">
                                        <span class="material-symbols-rounded text-md">
                                            thumb_up_off_alt
                                        </span>
                                    </span>
                                    <span class="alert-text"><strong>Berhasil!</strong> {{ session('status') }}</span>
                                </div>
                            @endif

                        </div>
                    </div>

                    <!-- Form panels -->
                    <div class="row">
                        <div class="col-12 col-lg-8 m-auto">
                            <div class="card" style="height: 800px;">
                                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                                    <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">

                                        <div class="multisteps-form__progress">
                                            <button class="multisteps-form__progress-btn js-active" type="button"
                                                title="User Info">
                                                <span>Info Profil</span>
                                            </button>
                                            <button class="multisteps-form__progress-btn disabled" type="button"
                                                title="Foto Profil">
                                                <span>Foto Profil</span>
                                            </button>
                                            <button class="multisteps-form__progress-btn disabled" type="button"
                                                title="Preview">
                                                <span>Preview</span>
                                            </button>
                                        </div>

                                    </div>
                                </div>

                                <div class="card-body">

                                    <form class="multisteps-form__form" method="POST"
                                        action="{{ route('merchant.profile.update') }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <!-- Panel User Info -->
                                        <div class="multisteps-form__panel border-radius-xl bg-white js-active"
                                            style="height: 370px;" data-animation="FadeIn">
                                            <h5 class="font-weight-bolder mb-0">About me</h5>
                                            <p class="text-sm">Mandatory informations</p>

                                            <div class="multisteps-form__content">
                                                <div class="col-12">
                                                    <div class="input-group input-group-dynamic mt-5">
                                                        <label class="form-label">Nama katering anda</label>
                                                        <input id="nama_katering" name="nama_katering"
                                                            value="{{ old('nama_katering', $userProfile->catering_name) }}"
                                                            placeholder="Nama katering anda"
                                                            class="multisteps-form__input form-control" type="text"
                                                            required>
                                                    </div>
                                                </div>
                                                <div class="col-12 mt-3">
                                                    <div class="input-group input-group-dynamic">
                                                        <textarea id="deskripsi_katering" class="multisteps-form__textarea form-control" rows="3"
                                                            name="deskripsi_katering" placeholder="Deskripsi yang menarik tentang katering Anda">{{ old('deskripsi_katering', $userProfile->catering_description) }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="input-group input-group-dynamic mt-5">
                                                        <label class="form-label">Alamat katering</label>
                                                        <input id="alamat_katering" name="alamat_katering"
                                                            value="{{ old('alamat_katering', $userProfile->catering_address) }}"
                                                            placeholder="Alamat katering anda"
                                                            class="multisteps-form__input form-control" type="text"
                                                            required>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="input-group input-group-dynamic mt-5">
                                                        <label class="form-label">Nomor telepon</label>
                                                        <input id="nomor_telepon" name="nomor_telepon"
                                                            value="{{ old('nomor_telepon', $userProfile->phone_number) }}"
                                                            placeholder="Nomor telepon anda"
                                                            class="multisteps-form__input form-control" type="tel"
                                                            required>
                                                    </div>
                                                </div>

                                                <span id="error-step1"
                                                    class="badge badge-pill badge-lg bg-gradient-warning mt-4 text-sm text-normal d-none"
                                                    style="text-transform: none;">
                                                    <strong>Perhatikan!!</strong> Semua kolom wajib diisi!
                                                </span>


                                                <div class="button-row d-flex mt-4">
                                                    <button id="nextStep1" class="btn bg-gradient-dark ms-auto mb-0"
                                                        type="button">Next</button>
                                                </div>

                                            </div>
                                        </div>

                                        <!-- Panel Foto Profil -->
                                        <div class="multisteps-form__panel border-radius-xl bg-white"
                                            data-animation="FadeIn">
                                            <h5 class="font-weight-bold mb-0">Foto Profil</h5>
                                            <p class="mb-0 text-sm">Foto profil yang menarik untuk marketplace anda.</p>
                                            <div class="multisteps-form__content text-center" style="height: 360px;">
                                                <!-- Preview Foto -->
                                                <div class="my-4 d-flex justify-content-center">

                                                    @php
                                                        $defaultProfileImage = asset(
                                                            'storage/default/default_profile_image.jpg',
                                                        );
                                                        $profileImage =
                                                            !empty($userProfile->photo_url) &&
                                                            Storage::disk('public')->exists($userProfile->photo_url)
                                                                ? asset('storage/' . $userProfile->photo_url)
                                                                : $defaultProfileImage;
                                                    @endphp
                                                    <img id="profilePreview" src="{{ $profileImage }}"
                                                        alt="Preview Foto" class="rounded-circle border img-fluid"
                                                        style="width: 150px; height: 150px; object-fit: cover;">

                                                </div>

                                                <input type="file" id="profileInput" name="profile" class="d-none"
                                                    accept="image/*">

                                                <button type="button" class="btn bg-gradient-info"
                                                    onclick="document.getElementById('profileInput').click();">Pilih
                                                    Foto</button>

                                                <div>
                                                    <span id="error-step2"
                                                        class="badge badge-pill badge-lg bg-gradient-warning text-sm text-normal d-none"
                                                        style="text-transform: none;">
                                                        <strong>Perhatikan!!</strong> Silakan pilih
                                                        foto terlebih dahulu!
                                                    </span>

                                                </div>

                                                <div class="button-row d-flex mt-4">
                                                    <button class="btn bg-gradient-light mb-0 js-btn-prev"
                                                        type="button">Prev</button>
                                                    <button id="nextStep2" class="btn bg-gradient-dark ms-auto mb-0"
                                                        type="button">Next</button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Panel Preview -->
                                        <div class="multisteps-form__panel border-radius-xl bg-white"
                                            data-animation="FadeIn">

                                            <div class="multisteps-form__content mt-3">

                                                <div
                                                    class="col-lg-6 col-md-6 col-xl-12 mt-md-0 mt-4 position-relative">
                                                    <div class="card card-plain h-100">
                                                        <div class="card-header pb-0 p-3">
                                                            <div class="row">
                                                                <div class="col-md-8 d-flex align-items-center">
                                                                    <h6 class="mb-0">Preview profil</h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="card-body">
                                                            <!-- Preview Foto di Step Preview -->
                                                            <div class="my-4 d-flex justify-content-center">
                                                                <img id="previewProfilePic" src="{{ $profileImage }}"
                                                                    alt="Preview Foto"
                                                                    class="rounded-circle border img-fluid"
                                                                    style="width: 150px; height: 150px; object-fit: cover;">
                                                            </div>

                                                            <ul class="list-group">
                                                                <li
                                                                    class="list-group-item border-0 ps-0 pt-0 text-sm text-dark">
                                                                    <strong class="text-dark">Nama Katering:</strong>
                                                                    <span id="previewNama"></span>
                                                                </li>
                                                                <li
                                                                    class="list-group-item border-0 ps-0 text-sm text-dark">
                                                                    <strong class="text-dark">Deskripsi
                                                                        katering:</strong>
                                                                    <span id="previewDeskripsi"></span>
                                                                </li>
                                                                <li
                                                                    class="list-group-item border-0 ps-0 text-sm text-dark">
                                                                    <strong class="text-dark">Alamat Katering:</strong>
                                                                    <span id="previewAlamat"></span>
                                                                </li>
                                                                <li
                                                                    class="list-group-item border-0 ps-0 text-sm text-dark">
                                                                    <strong class="text-dark">Nomor Telepon:</strong>
                                                                    <span id="previewTelepon"></span>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="button-row d-flex mt-4">
                                                    <button class="btn bg-gradient-light mb-0 js-btn-prev"
                                                        type="button">Prev</button>
                                                    <button class="btn bg-gradient-dark ms-auto mb-0"
                                                        type="submit">Send</button>
                                                </div>
                                            </div>

                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('script')
        <script src="{{ asset('assets-dashboard/js/plugins/multistep-form.js') }}"></script>
        <script src="{{ asset('assets-dashboard/js/plugins/choices.min.js') }}"></script>
        <script src="{{ asset('assets-dashboard/js/plugins/dragula/dragula.min.js') }}"></script>
        <script src="{{ asset('assets-dashboard/js/plugins/jkanban/jkanban.min.js') }}"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let steps = document.querySelectorAll(".multisteps-form__panel");
                let progressButtons = document.querySelectorAll(".multisteps-form__progress-btn");
                let currentStep = 0;

                function updateProgress() {
                    progressButtons.forEach((btn, idx) => {
                        if (idx <= currentStep) {
                            btn.classList.add("js-active");
                            btn.classList.remove("disabled");
                            btn.removeAttribute("disabled"); // Mengaktifkan tombol progress bar
                        } else {
                            btn.classList.remove("js-active");
                            btn.classList.add("disabled");
                            btn.setAttribute("disabled", "true"); // Menonaktifkan tombol progress bar
                        }
                    });
                }

                document.getElementById("nextStep1").addEventListener("click", function() {
                    let nama = document.getElementById("nama_katering").value.trim();
                    let deskripsi = document.getElementById("deskripsi_katering").value.trim();
                    let alamat = document.getElementById("alamat_katering").value.trim();
                    let telepon = document.getElementById("nomor_telepon").value.trim();
                    let errorMsg = document.getElementById("error-step1");

                    if (!nama || !deskripsi || !alamat || !telepon) {
                        errorMsg.classList.remove("d-none");
                    } else {
                        errorMsg.classList.add("d-none");

                        document.getElementById("previewNama").textContent = nama;
                        document.getElementById("previewDeskripsi").textContent = deskripsi;
                        document.getElementById("previewAlamat").textContent = alamat;
                        document.getElementById("previewTelepon").textContent = telepon;

                        currentStep = 1;
                        updateProgress();
                        goToNextStep();
                    }
                });

                document.getElementById("nextStep2").addEventListener("click", function() {
                    let foto = document.getElementById("profileInput").files.length;
                    let errorMsg = document.getElementById("error-step2");

                    // Cek jika foto baru dipilih atau jika foto lama sudah ada
                    if (foto === 0 && document.getElementById("profilePreview").src.includes(
                            'default_profile_image.jpg')) {
                        // Jika foto default ditampilkan dan tidak ada foto yang dipilih, tampilkan pesan error
                        errorMsg.classList.remove("d-none");
                    } else {
                        // Jika foto baru dipilih atau foto lama sudah ada, lanjutkan ke step berikutnya
                        errorMsg.classList.add("d-none");
                        currentStep = 2;
                        updateProgress();
                        goToNextStep();
                    }
                });


                let prevButtons = document.querySelectorAll(".js-btn-prev");
                prevButtons.forEach(function(button) {
                    button.addEventListener("click", function() {
                        if (currentStep > 0) {
                            currentStep--;
                            updateProgress();
                            goToPrevStep();
                        }
                    });
                });

                function goToNextStep() {
                    let steps = document.querySelectorAll(".multisteps-form__panel");
                    steps.forEach((step) => step.classList.remove("js-active"));
                    steps[currentStep].classList.add("js-active");
                }

                function goToPrevStep() {
                    let steps = document.querySelectorAll(".multisteps-form__panel");
                    steps.forEach((step) => step.classList.remove("js-active"));
                    steps[currentStep].classList.add("js-active");
                }

                // **Mencegah Klik Langsung pada Progress Bar Sebelum Waktunya**
                progressButtons.forEach((btn, idx) => {
                    btn.addEventListener("click", function(e) {
                        if (idx > currentStep) {
                            e.preventDefault();
                        }
                    });
                });

                // **Setel progress bar awal supaya hanya step 1 yang aktif**
                updateProgress();
            });

            // document.getElementById("profileInput").addEventListener("change", function(event) {
            //     let file = event.target.files[0];
            //     let errorMsg = document.getElementById("error-step2");

            //     if (file) {
            //         let allowedTypes = ["image/jpeg", "image/png", "image/jpg"];
            //         if (!allowedTypes.includes(file.type)) {
            //             errorMsg.textContent = "Format gambar harus JPG atau PNG!";
            //             errorMsg.classList.remove("d-none");
            //             return;
            //         }
            //         if (file.size > 2 * 1024 * 1024) {
            //             errorMsg.textContent = "Ukuran gambar maksimal 2MB!";
            //             errorMsg.classList.remove("d-none");
            //             return;
            //         }

            //         let reader = new FileReader();
            //         reader.onload = function(e) {
            //             document.getElementById("profilePreview").src = e.target.result;
            //             document.getElementById("previewProfilePic").src = e.target.result;
            //         };
            //         reader.readAsDataURL(file);

            //         errorMsg.classList.add("d-none");
            //     }
            // });

            document.getElementById("profileInput").addEventListener("change", function(event) {
                let file = event.target.files[0];
                let errorMsg = document.getElementById("error-step2");

                if (file) {
                    let allowedTypes = ["image/jpeg", "image/png", "image/jpg"];
                    if (!allowedTypes.includes(file.type)) {
                        errorMsg.textContent = "Format gambar harus JPG atau PNG!";
                        errorMsg.classList.remove("d-none");
                        return;
                    }
                    if (file.size > 2 * 1024 * 1024) { // Max size 2MB
                        errorMsg.textContent = "Ukuran gambar maksimal 2MB!";
                        errorMsg.classList.remove("d-none");
                        return;
                    }

                    let reader = new FileReader();
                    reader.onload = function(e) {
                        // Update the profile preview images for Step 2
                        document.getElementById("profilePreview").src = e.target.result;
                        document.getElementById("previewProfilePic").src = e.target.result;

                        // Update the preview image in Step 3 as well
                        document.getElementById("previewProfilePicStep3").src = e.target.result;
                    };
                    reader.readAsDataURL(file);

                    // Hide error message if the file is valid
                    errorMsg.classList.add("d-none");
                } else {
                    // If no image is selected, display the existing (default or user-uploaded) image
                    let defaultImage = "{{ asset('storage/default/default_profile_image.jpg') }}";
                    let currentImage = "{{ $profileImage }}"; // Current image or default image

                    document.getElementById("profilePreview").src = currentImage;
                    document.getElementById("previewProfilePic").src = currentImage;
                    document.getElementById("previewProfilePicStep3").src = currentImage;
                }
            });


            document.addEventListener("DOMContentLoaded", function() {
                let profileInput = document.getElementById("profileInput");
                let profilePreview = document.getElementById("profilePreview"); // Preview di Step 2
                let previewProfilePic = document.getElementById("previewProfilePic"); // Preview di Step 3 (Preview)

                // Event saat memilih foto
                profileInput.addEventListener("change", function(event) {
                    let file = event.target.files[0];

                    if (file) {
                        let reader = new FileReader();
                        reader.onload = function(e) {
                            profilePreview.src = e.target.result; // Update preview di Step 2
                            previewProfilePic.src = e.target.result; // Update preview di Step 3
                        };
                        reader.readAsDataURL(file);
                    }
                });

                // Event ketika tombol Next Step 2 ditekan
                document.getElementById("nextStep2").addEventListener("click", function() {
                    let foto = profileInput.files.length;
                    let errorMsg = document.getElementById("error-step2");

                    if (foto === 0) {
                        errorMsg.classList.remove("d-none");
                    } else {
                        errorMsg.classList.add("d-none");
                        currentStep = 2;
                        updateProgress();
                        goToNextStep();
                    }
                });
            });
        </script>

    @endsection
</x-layout.appMerchantDashboard>
