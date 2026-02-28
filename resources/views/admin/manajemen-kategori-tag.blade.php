<x-layout.appAdminDashboard>
    @section('title', 'Kategori dan Tag - Katering Marketplace')


    <div class="container-fluid py-2">
        <div class="row mt-4">
            <!-- Tabel Kategori -->
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-header">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-0">Manajemen Kategori</h5>
                                <p class="text-sm mb-0">
                                    Daftar kategori yang tersedia.
                                </p>
                            </div>

                            <div class="ms-auto my-auto mt-lg-0 mt-4">
                                <div class="ms-auto my-auto">
                                    <a href="{{ route('admin.category.create') }}"
                                        class="btn bg-gradient-dark btn-sm mb-0">+&nbsp; Tambah
                                        Kategori</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        @if ($categories->isEmpty())
                            <div class="text-center">
                                <h5 class="text-dark mb-3">Belum ada kategori yang tersedia.</h5>
                            </div>
                        @else
                            <table class="table table-flush" id="datatable-basic">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder opacity-7">No
                                        </th>
                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder opacity-7">
                                            Nama Kategori</th>
                                        <th class="text-uppercase text-dark text-xxs font-weight-bolder opacity-7">
                                            Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($categories as $category)
                                        <tr>
                                            <td class="text-sm font-weight-normal">{{ $loop->iteration }}</td>
                                            <td class="text-sm font-weight-normal">
                                                {{-- <div>
                                                    <img src="../../assets/img/team-2.jpg" class="avatar avatar-sm me-3"
                                                        alt="avatar image">
                                                </div>
                                                <span
                                                    class="badge badge-pill bg-gradient-primary">{{ $category->name }}</span> --}}
                                                <div class="d-flex px-2 py-1">
                                                    <div>
                                                        <img src="{{ asset('storage/' . $category->image_url) }}"
                                                            class="avatar avatar-sm me-3" alt="avatar image">
                                                    </div>
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 font-weight-normal text-sm">
                                                            {{ $category->name }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                <a href="{{ route('admin.category.edit', $category->slug) }}"
                                                    class="me-2" data-bs-toggle="tooltip"
                                                    data-bs-original-title="Edit kategori">
                                                    <i
                                                        class="material-symbols-rounded text-success ms-0">drive_file_rename_outline</i>
                                                </a>
                                                <form action="{{ route('admin.category.destroy', $category->slug) }}"
                                                    class="d-inline-block delete-form" method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" data-id="{{ $category->slug }}"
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
                            </table>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tabel Tag -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-0">Manajemen Tag</h5>
                                <p class="text-sm mb-0">Daftar tag yang tersedia.</p>
                            </div>
                            <div class="ms-auto my-auto mt-lg-0 mt-4">
                                <a href="{{ route('admin.tag.create') }}" class="btn bg-gradient-dark btn-sm mb-0">
                                    +&nbsp; Tambah Tag
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        @if ($tags->isEmpty())
                            <div class="text-center">
                                <h5 class="text-dark mb-3">Belum ada tag yang tersedia.</h5>
                            </div>
                        @else
                            <table class="table table-flush" id="datatable-tag">
                                <thead class="thead-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Tag</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tags as $tag)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><span class="badge bg-gradient-secondary">{{ $tag->name }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.tag.edit', $tag->slug) }}" class="me-2">
                                                    <i class="material-symbols-rounded text-success">edit</i>
                                                </a>
                                                <form action="{{ route('admin.tag.destroy', $tag->slug) }}"
                                                    class="d-inline-block delete-form" method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="delete-button btn btn-link p-0 border-0">
                                                        <i class="material-symbols-rounded text-danger">delete</i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    @section('script')
        <script src="{{ asset('assets-dashboard/js/plugins/datatables.js') }}"></script>
        <script src="{{ asset('assets-dashboard/js/plugins/dragula/dragula.min.js') }}"></script>
        <script src="{{ asset('assets-dashboard/js/plugins/jkanban/jkanban.min.js') }}"></script>
        <script>
            new simpleDatatables.DataTable("#datatable-basic", {
                searchable: true,
                perPage: 5
            });
        </script>

        <script>
            new simpleDatatables.DataTable("#datatable-tag", {
                searchable: true,
                perPage: 5
            });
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
                            text: "Kategori ini akan dihapus secara permanen!",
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

</x-layout.appAdminDashboard>
