{{-- <x-layout.appHome headerImage="{{ asset('assets-home/img/bg-home.jpeg') }}" headerTitle="Mau katering mudah dan enak?"
    headerDescription="Pesen di Marketplace Katering aja. Pesan makanan favoritmu langsung di sini, semudah di aplikasi. Cepat, praktis, dan banyak pilihan menunya!">

    @section('title', 'Kategori Menu - Katering Marketplace')

    <section class="pt-5 pb-0">
        <div class="container">
            <h3 class="mb-5">Menu Kategori: {{ $category->name }}</h3> <!-- Menampilkan nama kategori -->

            <div class="row">
                @foreach ($menus as $menu)
                    <!-- Menampilkan seluruh menu dalam kategori -->
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <a href="{{ route('menu.show', $menu->slug) }}" class="text-decoration-none">
                            <div class="card h-100 shadow-sm">

                                <div class="card-header card-img-top text-center p-2 overflow-hidden"
                                    style="height: 200px; position: relative;">
                                    @if (file_exists(storage_path('app/public/' . $menu->image_url)))
                                        <img src="{{ asset('storage/' . $menu->image_url) }}" alt="{{ $menu->name }}"
                                            class="img-fluid shadow border-radius-lg w-100 h-100"
                                            style="object-fit: cover;">
                                    @else
                                        <img src="{{ asset('storage/default/default-image.jpg') }}" alt="Default Image"
                                            class="img-fluid shadow border-radius-lg w-100 h-100"
                                            style="object-fit: cover;">
                                    @endif
                                </div>

                                <div class="card-body pt-2">
                                    <span
                                        class="badge badge-sm bg-gradient-success mb-2">{{ $menu->category->name }}</span>
                                    <h5>{{ $menu->name }}</h5>
                                    <p class="text-sm text-dark">
                                        {{ Str::words(strip_tags($menu->description), 12, '...') }}
                                    </p>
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

            <div class="text-center mt-0">
                <a href="{{ route('menu') }}" class="btn btn-primary">Lihat menu lainnya</a>
            </div>
        </div>
    </section>
</x-layout.appHome> --}}

<x-layout.appHome headerImage="{{ asset('assets-home/img/bg-home.jpeg') }}" headerTitle="Mau katering mudah dan enak?"
    headerDescription="Pesen di Marketplace Katering aja. Pesan makanan favoritmu langsung di sini, semudah di aplikasi. Cepat, praktis, dan banyak pilihan menunya!">

    @section('title', 'Kategori Menu - Katering Marketplace')

    <section class="pt-5 pb-0">
        <div class="container">
            <h3 class="mb-5">Menu Kategori: {{ $category->name }}</h3>

            <div id="menu-list" class="row">
                @foreach ($menus as $menu)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <a href="{{ route('menu.show', $menu->slug) }}" class="text-decoration-none">
                            <div class="card h-100 shadow-sm">
                                <div class="card-header card-img-top text-center p-2 overflow-hidden"
                                    style="height: 200px; position: relative;">
                                    @if (file_exists(storage_path('app/public/' . $menu->image_url)))
                                        <img src="{{ asset('storage/' . $menu->image_url) }}" alt="{{ $menu->name }}"
                                            class="img-fluid shadow border-radius-lg w-100 h-100"
                                            style="object-fit: cover;">
                                    @else
                                        <img src="{{ asset('storage/default/default-image.jpg') }}" alt="Default Image"
                                            class="img-fluid shadow border-radius-lg w-100 h-100"
                                            style="object-fit: cover;">
                                    @endif
                                </div>
                                <div class="card-body pt-2">
                                    <span
                                        class="badge badge-sm bg-gradient-success mb-2">{{ $menu->category->name }}</span>
                                    <h5>{{ $menu->name }}</h5>
                                    <p class="text-sm text-dark">
                                        {{ Str::words(strip_tags($menu->description), 12, '...') }}
                                    </p>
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

            <!-- Tombol "Tampilkan Lebih Banyak" -->
            @if ($menus->hasMorePages())
                <div class="text-center mt-4">
                    <button id="load-more" class="btn btn-primary" data-next-page="{{ $menus->nextPageUrl() }}">
                        Tampilkan Lebih Banyak
                    </button>
                </div>
            @endif
        </div>
    </section>

    @section('script')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const loadMoreButton = document.getElementById('load-more');
                if (loadMoreButton) {
                    loadMoreButton.addEventListener('click', function() {
                        const nextPageUrl = loadMoreButton.getAttribute('data-next-page');

                        if (nextPageUrl) {
                            fetch(nextPageUrl)
                                .then(response => response.text())
                                .then(data => {
                                    const parser = new DOMParser();
                                    const doc = parser.parseFromString(data, 'text/html');
                                    const newMenus = doc.querySelector('#menu-list').innerHTML;
                                    const newButton = doc.querySelector('#load-more');

                                    document.querySelector('#menu-list').innerHTML += newMenus;

                                    if (newButton) {
                                        loadMoreButton.setAttribute('data-next-page', newButton
                                            .getAttribute('data-next-page'));
                                    } else {
                                        loadMoreButton.remove();
                                    }
                                })
                                .catch(error => console.error('Error:', error));
                        }
                    });
                }
            });
        </script>
    @endsection

</x-layout.appHome>
