<x-layout.appMerchantDashboard>
    @section('title', 'Manajemen Menu - Katering Marketplace')

    <div class="container-fluid py-2">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header pb-0">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-1">Manajemen Menu</h5>
                                <p class="text-sm mb-0">
                                    Silahkan kelola menu yang ada untuk layanan makanan anda.
                                </p>
                            </div>

                            <div class="ms-auto my-auto mt-lg-0 mt-4">
                                <div class="ms-auto my-auto">
                                    <a href="{{ route('merchant.menu.create') }}"
                                        class="btn bg-gradient-dark btn-sm mb-0">+&nbsp; Tambah Menu</a>
                                    <button type="button" class="btn btn-outline-primary btn-sm mb-0"
                                        data-bs-toggle="modal" data-bs-target="#import">
                                        Import
                                    </button>
                                    <div class="modal fade" id="import" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog mt-lg-10">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="ModalLabel">Import CSV</h5>
                                                    <i class="material-symbols-rounded ms-3">file_upload</i>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>You can browse your computer for a file.</p>
                                                    <div class="input-group input-group-dynamic mb-3">
                                                        <label class="form-label">Browse file...</label>
                                                        <input type="email" class="form-control"
                                                            onfocus="focused(this)" onfocusout="defocused(this)">
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="importCheck" checked="">
                                                        <label class="custom-control-label" for="importCheck">I
                                                            accept the terms and conditions</label>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn bg-gradient-secondary btn-sm"
                                                        data-bs-dismiss="modal">Close</button>
                                                    <button type="button"
                                                        class="btn bg-gradient-dark btn-sm">Upload</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="btn btn-outline-primary btn-sm export mb-0 mt-sm-0 mt-1"
                                        data-type="csv" type="button" name="button">Export</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-0 pb-0">
                        <div class="table-responsive">
                            @if ($menus->isEmpty())
                                <div class="text-center">
                                    <h5 class="text-dark">Menu anda masih kosong</h5>
                                </div>
                            @else
                                <table class="table align-items-center mb-0" id="products-list">
                                    <thead>
                                        <tr>
                                            <th class="text-dark">No</th>
                                            <th class="text-dark">Nama Menu</th>
                                            <th class="text-dark">Deskripsi</th>
                                            <th class="text-dark">Harga</th>
                                            <th class="text-dark">Kategori</th>
                                            <th class="text-dark">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($menus as $menu)
                                            <tr>
                                                <td>
                                                    {{ $loop->iteration }}
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <div>
                                                            @php
                                                                $imagePath = $menu->image_url;
                                                                $imageExists = Storage::disk('public')->exists(
                                                                    $imagePath,
                                                                );
                                                            @endphp

                                                            @if ($imageExists)
                                                                <img class="avatar"
                                                                    style="object-fit: cover; width: 50px; height: 50px;"
                                                                    src="{{ asset('storage/' . $imagePath) }}"
                                                                    alt="{{ $menu->name }}">
                                                            @else
                                                                <img class="avatar"
                                                                    style="object-fit: cover; width: 50px; height: 50px;"
                                                                    src="{{ asset('storage/default/default-image.jpg') }}"
                                                                    alt="Default Image">
                                                            @endif

                                                        </div>
                                                        <div class="d-flex">
                                                            <h6 class="ms-3 my-auto">{{ $menu->name }}</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-sm text-dark" data-bs-toggle="tooltip"
                                                    data-bs-placement="top"
                                                    title="{{ strip_tags($menu->description) }}">
                                                    {{ Str::words(strip_tags($menu->description), 5, '...') }}
                                                </td>
                                                <td class="text-sm text-dark">
                                                    Rp {{ number_format($menu->price, 2, ',', '.') }}
                                                </td>
                                                <td class="text-sm text-dark">{{ $menu->category->name }}</td>
                                                <td>
                                                    <a href="{{ route('merchant.menu.show', $menu->slug) }}"
                                                        data-bs-toggle="tooltip" data-bs-original-title="Detail Menu">
                                                        <i
                                                            class="material-symbols-rounded text-info position-relative text-lg">visibility</i>
                                                    </a>
                                                    <a href="{{ route('merchant.menu.edit', $menu->slug) }}"
                                                        class="mx-3" data-bs-toggle="tooltip"
                                                        data-bs-original-title="Edit product">
                                                        <i
                                                            class="material-symbols-rounded text-success position-relative text-lg">drive_file_rename_outline</i>
                                                    </a>
                                                    <form action="{{ route('merchant.menu.destroy', $menu->id) }}"
                                                        class="d-inline-block delete-form" method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" data-id="{{ $menu->id }}"
                                                            class="delete-button btn btn-link p-0 border-0"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="Delete product">
                                                            <i
                                                                class="material-symbols-rounded text-danger position-relative text-lg">delete</i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>#</th>
                                            <th>Nama Menu</th>
                                            <th>Deskripsi</th>
                                            <th>Harga</th>
                                            <th>Kategori</th>
                                            <th>Gambar</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('script')
        <script src="{{ asset('assets-dashboard/js/plugins/datatables.js') }}"></script>

        <script>
            if (document.getElementById('products-list')) {
                const dataTableSearch = new simpleDatatables.DataTable("#products-list", {
                    searchable: true,
                    fixedHeight: false,
                    perPage: 5,
                    cache: true
                });

                document.querySelectorAll(".export").forEach(function(el) {
                    el.addEventListener("click", function(e) {
                        var type = el.dataset.type;

                        var data = {
                            type: type,
                            filename: "material-" + type,
                        };

                        if (type === "csv") {
                            data.columnDelimiter = "|";
                        }

                        dataTableSearch.export(data);
                    });
                });
            };
        </script>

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

            document.addEventListener('DOMContentLoaded', function() {
                document.addEventListener('click', function(event) {
                    if (event.target.closest('.delete-button')) {
                        event.preventDefault(); // Hindari submit otomatis
                        const button = event.target.closest('.delete-button');
                        const form = button.closest('.delete-form');

                        Swal.fire({
                            title: 'Apakah Anda yakin?',
                            text: "Menu ini akan dihapus secara permanen!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Ya, Hapus!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    }
                });
            });
        </script>

    @endsection
</x-layout.appMerchantDashboard>
