@php $extraMargin = 'mt-7'; @endphp
<x-layout.appHome :noHeader="true" :extraMargin="$extraMargin">
    @section('title', 'Cari Makanan - Katering Marketplace')

    <section class="pt-3 pb-4" id="count-stats">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 z-index-2 border-radius-xl mx-auto py-3">
                    <h3 class="text-center">Cari makanan enak? Jelajahi pilihan terbaik di sini!</h3>
                    <div class="input-group input-group-outline my-3">
                        <label class="form-label">Cari makanan anda disini</label>
                        <input type="text" id="search-input" class="form-control" value="{{ $query }}"
                            autofocus>
                    </div>

                    <div class="row" id="search-results">
                        <div id="loading-indicator" class="text-center my-3" style="display: none;">
                            <div class="spinner-border text-primary" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </div>

                        @if (!empty($query)) <!-- Jika ada pencarian -->
                            @if (strlen($query) >= 3)
                                @foreach ($menus as $menu)
                                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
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
                                                        class="badge badge-sm bg-gradient-success mb-2">{{ $menu->category->name ?? 'Uncategorized' }}</span>
                                                    <h5 class="text-dark">{{ $menu->name }}</h5>
                                                    <p class="text-sm text-dark">{{ $menu->description }}</p>
                                                </div>
                                                <div class="card-footer d-flex pt-0">
                                                    <p class="font-weight-bold text-dark my-auto">Rp
                                                        {{ number_format($menu->price, 0, ',', '.') }}</p>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-center">Masukkan minimal 3 karakter untuk melakukan pencarian.</p>
                            @endif
                        @endif

                        @if (empty($menus) && strlen($query) >= 3)
                            <div class="d-flex flex-column justify-content-center align-items-center">
                                <img src="{{ asset('assets-home/img/not-found.png') }}" alt="not-found"
                                    class="img-fluid" style="max-width: 400px; width: 50%; height: auto;">
                                <h4 class="text-center">Tidak ada menu yang ditemukan untuk "{{ $query }}".</h4>
                            </div>
                        @endif
                    </div>

                    <!-- Indikator loading untuk infinite scroll -->
                    <div id="load-more" class="text-center my-4" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @section('script')
        <script>
            function debounce(func, delay) {
                let timeout;
                return function() {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, arguments), delay);
                };
            }

            const searchInput = document.getElementById('search-input');
            const searchResults = document.getElementById('search-results');
            const loadingIndicator = document.getElementById('loading-indicator');
            const loadMoreIndicator = document.getElementById('load-more');

            let lastQuery = '';
            let currentPage = 1;
            let isLoading = false;

            function performSearch() {
                const query = searchInput.value.trim();

                if (query === lastQuery || query.length < 3) {
                    return; // Jangan lakukan pencarian jika query tidak berubah atau kurang dari 3 karakter
                }

                lastQuery = query;

                currentPage = 1;
                searchResults.innerHTML = '';
                loadMoreIndicator.style.display = 'none';

                fetchResults(query);
            }

            function fetchResults(query) {
                if (isLoading) return;
                isLoading = true;
                loadingIndicator.style.display = 'block';

                const newUrl = new URL(window.location.href);
                newUrl.searchParams.set('q', query);
                history.pushState(null, '', newUrl);

                fetch(`/search?q=${encodeURIComponent(query)}&page=${currentPage}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        isLoading = false;
                        loadingIndicator.style.display = 'none';

                        if (data.data.length === 0) {
                            // Menampilkan pesan jika tidak ada data
                            if (currentPage === 1) {
                                searchResults.innerHTML = `
                                    <div class="d-flex flex-column justify-content-center align-items-center">
                                        <img src="{{ asset('assets-home/img/not-found.png') }}" alt="not-found" class="img-fluid"
                                            style="max-width: 400px; width: 50%; height: auto;">
                                        <h4 class="text-center">Tidak ada menu yang ditemukan untuk "${searchInput.value}".</h4>
                                    </div>
                                `;
                            }
                            loadMoreIndicator.style.display = 'none';
                        } else {
                            data.data.forEach(menu => {
                                const imageUrl = menu.image_url ? `/storage/${menu.image_url}` :
                                    `/storage/default/default-image.jpg`;

                                const menuCard = `
                                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                                        <a href="${menu.route}" class="text-decoration-none">
                                            <div class="card h-100 shadow-sm">
                                                <div class="card-header card-img-top text-center p-2 overflow-hidden" style="height: 200px; position: relative;">
                                                    <img src="${imageUrl}" alt="${menu.name}" class="img-fluid shadow border-radius-lg w-100 h-100" style="object-fit: cover;">
                                                </div>
                                                <div class="card-body pt-2">
                                                    <span class="badge badge-sm bg-gradient-success mb-2">${menu.category?.name || 'Uncategorized'}</span>
                                                    <h5 class="text-dark">${menu.name}</h5>
                                                    <p class="text-sm text-dark">${menu.description}</p>
                                                </div>
                                                <div class="card-footer d-flex pt-0">
                                                    <p class="font-weight-bold text-dark my-auto">Rp ${menu.price.toLocaleString('id-ID')}</p>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                `;
                                searchResults.innerHTML += menuCard;
                            });

                            if (data.has_more_pages) {
                                loadMoreIndicator.style.display = 'block';
                            }
                        }
                    })
                    .catch(error => {
                        isLoading = false;
                        loadingIndicator.style.display = 'none';
                        console.error('Error:', error);
                    });
            }

            window.addEventListener('scroll', () => {
                if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 100 && !isLoading) {
                    currentPage++;
                    fetchResults(searchInput.value.trim());
                }
            });

            searchInput.addEventListener('input', debounce(performSearch, 2500));
        </script>
    @endsection
</x-layout.appHome>
