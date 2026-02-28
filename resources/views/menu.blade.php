<x-layout.appHome headerImage="{{ asset('assets-home/img/menu-bg.jpeg') }}" headerTitle="Daftar Menu"
    headerDescription="Nikmati berbagai pilihan hidangan lezat yang kami tawarkan. Temukan favorit Anda dan mari mulai petualangan kuliner yang memuaskan!">

    @section('title', 'Menu - Katering Marketplace')

    <section class="pt-5 pb-0">
        <div class="container">
            <div class="row">
                @foreach ($groupedMenus as $categoryId => $menus)
                    <div class="col-12">
                        <h3 class="mb-5">{{ $menus->first()->category->name }}</h3>
                        <!-- Menampilkan Nama Kategori -->

                        <div class="row">
                            @foreach ($menus->take(8) as $menu)
                                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                                    <!-- Membuat seluruh card menjadi link -->
                                    <a href="{{ route('menu.show', $menu->slug) }}" class="text-decoration-none">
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

                        <div class="text-center mt-0 mb-3">
                            <a href="{{ route('category.show.all', $menus->first()->category->slug) }}"
                                class="btn btn-primary">Lihat semua</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</x-layout.appHome>
