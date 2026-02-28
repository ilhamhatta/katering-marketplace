<x-layout.appHome :headerImage="asset('assets-home/img/bg-rekomendasi.jpeg')" headerTitle="Rekomendasi Katering"
    headerDescription="Temukan katering terbaik yang sesuai dengan kebutuhan Anda.">
    @section('title', 'Rekomendasi - Marketplace Katering')

    <section class="pt-3 pb-4" id="count-stats">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 z-index-2 border-radius-xl mx-auto py-3">
                    <h3 class="text-center">Cari makanan enak? Jelajahi pilihan terbaik di sini!</h3>
                    <div class="input-group input-group-outline my-3">
                        <label class="form-label">Cari makanan anda disini</label>
                        <input type="text" id="search-input" class="form-control">
                    </div>

                    <div class="d-flex flex-column justify-content-center align-items-center">
                        <img src="{{ asset('assets-home/img/not-found.png') }}" alt="not-found" class="img-fluid"
                            style="max-width: 400px; width: 50%; height: auto;">
                        <h4 class="text-center">Tidak ada menu yang ditemukan untuk "Makanan ape tu man".</h4>
                    </div>

                    <!-- spinner 1 -->
                    {{-- <div class=" text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <div class="spinner-border text-success" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <div class="spinner-border text-danger" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <div class="spinner-border text-warning" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <div class="spinner-border text-info" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <div class="spinner-border text-light" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <div class="spinner-border text-default" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div> --}}

                    {{-- <!-- spinner 2 -->
                    <div class="spinner-grow text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="spinner-grow text-success" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="spinner-grow text-danger" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="spinner-grow text-warning" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="spinner-grow text-info" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="spinner-grow text-light" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="spinner-grow text-dark" role="status">
                        <span class="sr-only">Loading...</span>
                    </div> --}}

                    {{-- <div class="row" id="search-results">
                        <h4 class=" mx-1">Menu hasil pencarian</h4>
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <!-- Membuat seluruh card menjadi link -->
                            <a href="#" class="text-decoration-none">
                                <div class="card h-100 shadow-sm">
                                    <div class="card-header card-img-top text-center p-2 overflow-hidden"
                                        style="height: 200px; position: relative;">
                                        <img src="{{ asset('assets-home/img/bg9.jpg') }}" alt="adwawfdwadwa"
                                            class="img-fluid shadow border-radius-lg w-100 h-100"
                                            style="object-fit: cover;">
                                    </div>

                                    <div class="card-body pt-2">
                                        <span class="badge badge-sm bg-gradient-success mb-2">wdwhduwduw</span>
                                        <h5 class="text-dark">Ikan</h5>
                                        <p class="text-sm text-dark">
                                            Qui pariatur nostrud in est ipsum et cillum ea fugiat duis incididunt.
                                            Consequat aliquip ex ex duis ipsum et est id.
                                        </p>
                                    </div>

                                    <div class="card-footer d-flex pt-0">
                                        <p class="font-weight-bold text-dark my-auto">Rp 1200</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <p class="text-center">Tidak ada menu yang ditemukan.</p>
                    </div> --}}

                </div>
            </div>
        </div>
    </section>

</x-layout.appHome>
