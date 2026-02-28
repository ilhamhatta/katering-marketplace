<x-layout.appMerchantDashboard>
    @section('title', 'Edit Menu - Katering Marketplace')

    <div class="container-fluid py-2">
        <div class="row">
            <div class="ms-3">
                <h3 class="mb-0 h4 font-weight-bolder">Edit Menu</h3>
                <p class="mb-4">
                    Sesuaikan menu Anda sesuai selera. Perbarui menu anda dengan mudah di sini.
                </p>
            </div>
        </div>

        <form action="{{ route('merchant.menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row mt-4">
                <!-- Kolom untuk Foto Menu -->
                <div class="col-lg-4">
                    <div class="card p-3 text-center">
                        <div class="card-header p-0 position-relative">
                            <img src="{{ asset('storage/' . $menu->image_url) }}" alt="{{ $menu->name }}"
                                id="previewImage" class="img-fluid shadow border-radius-lg" style="object-fit: cover;">
                        </div>
                        <div class="card-body text-center">
                            <div class="d-flex flex-column align-items-center">
                                <!-- Tombol Trigger Foto -->
                                <button id="uploadButton" class="btn bg-gradient-info btn-sm mb-0 me-2" type="button">
                                    Upload Foto Menu
                                </button>
                                <!-- Input File (Disembunyikan) -->
                                <input type="file" id="image_url" name="image_url" class="form-control"
                                    style="display: none;" onchange="previewImage(event)" accept="image/*">
                                <small class="text-muted d-block mt-2">Unggah gambar dengan format JPG, PNG, atau
                                    JPEG.</small>
                                @error('image_url')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom untuk Informasi Menu -->
                <div class="col-lg-8 mt-lg-0 mt-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="font-weight-bolder">Informasi Menu</h5>

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <div class="input-group input-group-dynamic">
                                            <label class="form-label">Nama</label>
                                            <input value="{{ old('name', $menu->name) }}" type="text" name="name"
                                                id="name" class="form-control" required>
                                            @error('name')
                                                <div class="text-danger mt-2">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <div class="input-group input-group-dynamic">
                                            <label class="form-label">Harga</label>
                                            <input type="number" name="price" id="price"
                                                class="form-control w-100" value="{{ old('price', $menu->price) }}"
                                                required min="0">
                                            @error('price')
                                                <div class="text-danger mt-2">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="input-group input-group-static mb-4">
                                        <label for="exampleFormControlSelect1" class="ms-0">Kategori Menu</label>
                                        <select name="category_id" id="category_id" class="form-control" required>
                                            <option disabled selected>-- Pilih Kategori --</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ old('category_id', $menu->category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <div class="text-danger text-sm">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="inputEmail">Deskripsi Menu</label>
                                        <div id="quill-editor" class="mb-3" style="height: 200px;">
                                        </div>
                                        <textarea rows="3" class="mb-3 d-none" name="description" id="quill-editor-area">{{ old('description', $menu->description) }}</textarea>

                                        @error('description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="text-end mt-4">
                                        <button type="submit" class="btn bg-gradient-dark">Perbarui Menu</button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </form>

        @section('script')
            <script src="{{ asset('assets-dashboard/js/plugins/quill.min.js') }}"></script>

            <!-- quill editor -->
            <script type="text/javascript">
                document.addEventListener('DOMContentLoaded', function() {
                    if (document.getElementById('quill-editor-area')) {
                        var editor = new Quill('#quill-editor', {
                            theme: 'snow'
                        });
                        var quillEditor = document.getElementById('quill-editor-area');
                        if (quillEditor.value) editor.root.innerHTML = quillEditor.value;
                        editor.on('text-change', function() {
                            quillEditor.value = editor.root.innerHTML;
                        });

                        document.querySelector('form').addEventListener('submit', function(e) {
                            if (editor.getText().trim().length === 0) {
                                e.preventDefault();
                                alert('Deskripsi tidak boleh kosong!');
                            }
                        });
                    }
                });
            </script>

            <!-- preview Image -->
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
    </div>

</x-layout.appMerchantDashboard>
