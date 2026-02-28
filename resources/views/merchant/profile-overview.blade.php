<x-layout.appMerchantDashboard>
    @section('title', 'Profile - Katering Marketplace')

    <div class="container-fluid px-2 px-md-4">

        <div class="page-header min-height-300 border-radius-xl mt-4"
            style="background-image: url('https://images.unsplash.com/photo-1531512073830-ba890ca4eba2?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');">
            <span class="mask  bg-gradient-dark  opacity-6"></span>
        </div>

        <div class="card card-body mx-2 mx-md-2 mt-n6">
            <div class="row gx-4 mb-2">
                <div class="col-auto">
                    <div class="avatar avatar-xl position-relative">
                        @php
                            $defaultProfileImage = asset('storage/default/default_profile_image.jpg');

                            // Ambil path dari database
                            $profileImagePath = Auth::user()->profile->photo_url ?? null;

                            // Pastikan path tidak kosong dan file ada di storage
                            $profileImage =
                                $profileImagePath && Storage::disk('public')->exists($profileImagePath)
                                    ? asset('storage/' . $profileImagePath)
                                    : $defaultProfileImage;
                        @endphp

                        <img src="{{ $profileImage }}" alt="Profile Image" class="w-100 border-radius-lg shadow-sm">
                    </div>
                </div>
                <div class="col-auto my-auto">
                    <div class="h-100">
                        <h5 class="mb-1">
                            {{ Auth::user()->profile->catering_name }}
                        </h5>
                        <p class="mb-0 font-weight-normal text-sm">
                            {{ Auth::user()->name }}
                        </p>
                    </div>
                </div>

                <div class="col-auto ms-auto d-flex align-items-center me-3">
                    <a href="{{ route('merchant.profile.edit') }}" class="btn bg-gradient-info">Edit Profil</a>
                </div>

            </div>

            <div class="col-lg-6 col-md-6 col-xl-12 mt-md-0 mt-4 position-relative">
                <div class="card card-plain h-100">
                    <div class="card-header pb-0 p-3">
                        <div class="row">
                            <div class="col-md-8 d-flex align-items-center">
                                <h6 class="mb-0">Informasi Profil</h6>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-sm text-dark">
                            {{ Auth::user()->profile->catering_description }}
                        </p>
                        <ul class="list-group">
                            <li class="list-group-item border-0 ps-0 text-sm text-dark"><strong
                                    class="text-dark">Alamat:</strong>
                                &nbsp; {{ Auth::user()->profile->catering_address }}</li>
                            <li class="list-group-item border-0 ps-0 text-sm text-dark"><strong
                                    class="text-dark">Email:</strong>
                                &nbsp; {{ Auth::user()->email }}</li>
                            </li>
                            <li class="list-group-item border-0 ps-0 text-sm text-dark"><strong class="text-dark">Nomor
                                    Telpon:</strong>
                                &nbsp; {{ Auth::user()->profile->phone_number }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="mt-4 mb-4 ps-3">
                        <h6 class="mb-1">Menu Katering Anda</h6>
                        <p class="text-sm">Menu terbaru</p>
                    </div>
                    <div class="row">
                        @foreach ($latestMenus as $menu)
                            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                                <!-- Membuat seluruh card menjadi link -->
                                <a href="{{ route('merchant.menu.show', $menu->slug) }}" class="text-decoration-none">
                                    <div class="card h-100 shadow-sm">
                                        <div class="card-header card-img-top text-center p-2 overflow-hidden"
                                            style="height: 200px; position: relative;">
                                            @if (file_exists(storage_path('app/public/' . $menu->image_url)))
                                                <img src="{{ asset('storage/' . $menu->image_url) }}"
                                                    alt="{{ $menu->name }}"
                                                    class="img-fluid shadow border-radius-lg w-100 h-100"
                                                    style="object-fit: cover;">
                                            @else
                                                <img src="{{ asset('storage/default/default-image.jpg') }}"
                                                    alt="Default Image"
                                                    class="img-fluid shadow border-radius-lg w-100 h-100"
                                                    style="object-fit: cover;">
                                            @endif
                                        </div>

                                        <div class="card-body pt-2">
                                            <span
                                                class="badge badge-sm bg-gradient-success mb-2">{{ $menu->category->name }}</span>
                                            <h5 class="text-dark">{{ $menu->name }}</h5>
                                            <p class="text-sm text-dark">
                                                {{ Str::words(strip_tags($menu->description), 12, '...') }}</p>
                                        </div>

                                        <div class="card-footer d-flex pt-0">
                                            <p class="font-weight-bold text-dark my-auto">Rp
                                                {{ number_format($menu->price, 2, ',', '.') }}</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('merchant.menu.index') }}" class="btn bg-gradient-info">Semua menu saya</a>
            </div>
        </div>
    </div>

    @section('script')
        <script src="{{ asset('assets-dashboard/js/plugins/dragula/dragula.min.js') }}"></script>
        <script src="{{ asset('assets-dashboard/js/plugins/jkanban/jkanban.min.js') }}"></script>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Cek apakah ada flash message di Laravel
                @if (session('success'))
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: '{{ session('success') }}',
                        // timer: 3000, // Durasi otomatis close (3 detik)
                        // showConfirmButton: false
                    });
                @endif

                @if (session('error'))
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: '{{ session('error') }}',
                        timer: 3000,
                        showConfirmButton: false
                    });
                @endif
            });
        </script>
    @endsection
</x-layout.appMerchantDashboard>
