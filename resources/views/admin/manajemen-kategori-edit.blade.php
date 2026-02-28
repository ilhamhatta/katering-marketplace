<x-layout.appAdminDashboard>
    @section('title', 'Edit Kategori - Katering Marketplace')

    <div class="container-fluid py-2">

        <div class="row">
            <div class="ms-3">
                <h3 class="mb-0 h4 font-weight-bolder">Edit Kategori</h3>
                <p class="mb-4">
                    Perbarui kategori untuk kemudahan merchant.
                </p>
            </div>
        </div>

        <form action="{{ route('admin.category.update', $category->slug) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row mt-4">

                <!-- Kolom untuk Foto Menu -->
                <div class="col-lg-4">
                    <div class="card p-3 text-center">
                        <div class="card-header p-0 position-relative">
                            <img src="{{ $category->image_url ? asset('storage/' . $category->image_url) : asset('storage/default/default-image.jpg') }}"
                                alt="{{ $category->name }}" id="previewImage" class="img-fluid shadow border-radius-lg"
                                style="object-fit: cover;">
                        </div>
                        <div class="card-body text-center">
                            <div class="d-flex flex-column align-items-center">
                                <button id="uploadButton" class="btn bg-gradient-info btn-sm mb-0 me-2" type="button">
                                    Tambahkan Foto Kategori
                                </button>
                                <input type="file" id="image_url" name="image_url" class="form-control"
                                    style="display: none;" onchange="previewImage(event)" accept="image/*">
                                <small class="text-muted d-block mt-2">Unggah gambar dengan format JPG, PNG, atau
                                    JPEG.</small>
                                @if ($errors->has('image_url'))
                                    <small class="text-danger d-block">{{ $errors->first('image_url') }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom untuk Informasi Menu -->
                <div class="col-lg-8 mt-lg-0 mt-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="font-weight-bolder">Informasi Kategori</h5>


                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="mb-4">
                                        <div class="input-group input-group-dynamic">
                                            <label class="form-label">Nama</label>
                                            <input value="{{ old('name', $category->name) }}" type="text"
                                                name="name" id="name" class="form-control" required>
                                        </div>
                                        @if ($errors->has('name'))
                                            <small class="text-danger">{{ $errors->first('name') }}</small>
                                        @endif
                                    </div>

                                    <div class="text-end mt-4">
                                        <button type="submit" class="btn bg-gradient-dark">Perbarui Kategori</button>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>

            </div>

        </form>

    </div>

    @section('script')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('uploadButton').addEventListener('click', function() {
                    document.getElementById('image_url').click();
                });

                function previewImage(event) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            document.getElementById('previewImage').src = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                }

                document.getElementById('image_url').addEventListener('change', previewImage);
            });
        </script>
    @endsection

</x-layout.appAdminDashboard>
