<x-layout.appHome headerImage="{{ asset('assets-home/img/bg-home.jpeg') }}" headerTitle="Mau katering mudah dan enak?"
    headerDescription="Pesen di Marketplace Katering aja. Pesan makanan favoritmu langsung di sini, semudah di aplikasi. Cepat, praktis, dan banyak pilihan menunya!">
    @section('title', 'Katering Marketplace')

    <section class="py-5">
        <div class="container mt-5">

            <div class="d-block text-center mb-5">
                <h3>Pilih Kategori Favoritmu</h3>
                <a class="text-dark font-weight-bold" href="{{ route('menu') }}">Cek semua kategori yang menarik disini
                    &gt;</a>
            </div>

            <div class="row mb-5">
                @foreach ($categories as $category)
                    <div class="col-md-6 col-lg-3 mb-3">
                        <a href="{{ route('category.show.all', $category->slug) }}" class="text-decoration-none">
                            <div class="card card-background align-items-start mb-4 mb-lg-0">
                                <div class="full-background"
                                    style="background-image: url({{ asset('storage/' . $category->image_url) }}); background-size: cover;">
                                </div>
                                <div class="card-body text-center w-100 pt-8">
                                    <div class="d-block mt-10">
                                        {{-- <p class="text-white font-weight-bold mb-1">{{ $category->name }}</p> --}}
                                        <h4 class="text-white font-weight-bolder">{{ $category->name }}</h4>
                                        <span class="text-white text-sm font-weight-semibold mb-0">Lihat semua
                                            &gt;</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach

            </div>

    </section>

</x-layout.appHome>
