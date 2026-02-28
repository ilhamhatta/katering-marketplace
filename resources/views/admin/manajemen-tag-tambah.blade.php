<x-layout.appAdminDashboard>
    @section('title', 'Tambah Tag - Katering Marketplace')

    <div class="container-fluid py-2">
        <div class="row mt-5">
            <div class="col-lg-8 mt-lg-0 mt-4 mx-auto">
                <div class="card">
                    <div class="card-body">
                        <h5 class="font-weight-bolder">Tambah Tag</h5>
                        <p class="mb-4">
                            Tambahkan tag baru untuk kemudahan merchant anda.
                        </p>

                        <form action="{{ route('admin.tag.store') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <div class="input-group input-group-dynamic">
                                    <label class="form-label">Nama kategori</label>
                                    <input type="text" name="name" id="name" class="form-control" required>
                                </div>
                            </div>
                            @error('name')
                                <div class="alert alert-danger text-light">{{ $message }}</div>
                            @enderror


                            <div class="text-end mt-4">
                                <button type="submit" class="btn bg-gradient-dark">Tambah Tag</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout.appAdminDashboard>
