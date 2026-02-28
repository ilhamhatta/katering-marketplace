<!DOCTYPE html>
<html lang="en" itemscope itemtype="http://schema.org/WebPage">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets-home/img/logo.jpg') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets-home/img/logo.jpg') }}">

    <title>
        Detail Menu - Katering Marketplace
    </title>

    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
    <!-- Nucleo Icons -->
    <link href="../assets-home/css/nucleo-icons.css" rel="stylesheet" />
    <link href="../assets-home/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/cc0612eb3d.js" crossorigin="anonymous"></script>
    <!-- Material Icons -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <!-- CSS Files -->
    <link id="pagestyle" href="{{ asset('assets-home/css/material-kit-pro.min.css') }}" rel="stylesheet" />
</head>

<body class="product-page bg-gray-100">

    <div class="container position-sticky z-index-sticky top-0">
        <div class="row">
            <div class="col-12">
                <x-navbar-home></x-navbar-home>
            </div>
        </div>
    </div>
    <!-- -------- START HEADER 10 w/ floating img and bg  ------- -->
    <header class="position-relative">
        <div class="page-header min-vh-50 position-relative"
            style="background-image: url('{{ asset('assets-home/img/bg6.jpg') }}');" loading="lazy">
            <span class="mask bg-gradient-dark opacity-6"></span>
        </div>
    </header>

    <!-- -------- END HEADER 10 w/ floating img and bg  ------- -->
    <div class="card card-body blur shadow-blur mx-4 mx-md-5 mx-lg-10 mt-n9">
        <button class="btn btn-white ms-auto mt-n6 me-n3" type="button" name="button"><i
                class="material-symbols-rounded me-2">shopping_cart</i>0 items</button>
        <div class="section my-4 my-lg-4">
            <div class="container">
                <div class="row flex-row">

                    <!-- image -->
                    <div class="col-lg-5 mt-2 ps-1">
                        @if (file_exists(storage_path('app/public/' . $menu->image_url)))
                            <img src="{{ asset('storage/' . $menu->image_url) }}" alt="{{ $menu->name }}"
                                class="w-100 border-radius-lg ms-2" style="object-fit: cover;">
                        @else
                            <img src="{{ asset('storage/default/default-image.jpg') }}" alt="Default Image"
                                class="w-100 border-radius-lg ms-2" style="object-fit: cover;">
                        @endif
                    </div>
                    <!-- end Image -->

                    <div class="col-lg-7">
                        <div>
                            <h3 class="mt-lg-0 mt-4">{{ $menu->name }}</h3>
                            @if ($menu->is_available)
                                <span class="badge badge-success">Tersedia</span>
                            @else
                                <span class="badge badge-danger">Habis</span>
                            @endif
                            <h6 class="mb-0 mt-2">Harga</h6>
                            <h5>Rp {{ number_format($menu->price, 2, ',', '.') }}</h5>

                            <div class="accordion" id="accordionProduct">
                                <div class="accordion-item mb-1">
                                    <h6 class="accordion-header" id="headingOne">
                                        <button class="accordion-button border-bottom font-weight-bold text-start"
                                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                            aria-expanded="true" aria-controls="collapseOne">
                                            Deskripsi
                                            <i
                                                class="collapse-close fa fa-plus text-xs pt-1 position-absolute end-0"></i>
                                            <i
                                                class="collapse-open fa fa-minus text-xs pt-1 position-absolute end-0"></i>
                                        </button>
                                    </h6>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        aria-labelledby="headingOne" data-bs-parent="#accordionProduct">
                                        <div class="accordion-body text-sm opacity-8">
                                            <p class="text-sm text-dark">{{ $menu->description }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-lg-6 mt-lg-0 mt-2">
                                    <label class="ms-0 text-dark">Select Color</label>
                                    <select class="form-control" name="choices-material" id="choices-material">
                                        <option value="Choice 1" selected>Black</option>
                                        <option value="Choice 2">Blue</option>
                                        <option value="Choice 3">Gray</option>
                                        <option value="Choice 4">Brown</option>
                                    </select>
                                </div>
                                <div class="col-lg-6 mt-lg-0 mt-2">
                                    <label class="ms-0">Select Size</label>
                                    <select class="form-control" name="choices-colors" id="choices-colors">
                                        <option value="Choice 1" selected>Small</option>
                                        <option value="Choice 2">Extra Small</option>
                                        <option value="Choice 3">Medium</option>
                                        <option value="Choice 4">Large</option>
                                        <option value="Choice 5">XXL</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-lg-4 ms-auto">
                                    <button class="btn bg-gradient-dark mb-0 mt-lg-auto w-100" type="button"
                                        name="button">Tambahkan</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="py-5">
        <div class="container">
            <h3 class="text-center mb-5">Menu menarik lainnya: </h3>

            <div class="row">
                @foreach ($relatedMenus as $relatedMenu)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <!-- Membuat seluruh card menjadi link -->
                        <a href="{{ route('menu.show', $relatedMenu->slug) }}" class="text-decoration-none">
                            <div class="card h-100 shadow-sm">

                                <div class="card-header card-img-top text-center p-2 overflow-hidden"
                                    style="height: 200px; position: relative;">
                                    @if (file_exists(storage_path('app/public/' . $relatedMenu->image_url)))
                                        <img src="{{ asset('storage/' . $relatedMenu->image_url) }}"
                                            alt="{{ $relatedMenu->name }}"
                                            class="img-fluid shadow border-radius-lg w-100 h-100"
                                            style="object-fit: cover;">
                                    @else
                                        <img src="{{ asset('storage/default/default-image.jpg') }}" alt="Placeholder"
                                            class="img-fluid shadow border-radius-lg w-100 h-100"
                                            style="object-fit: cover;">
                                    @endif
                                </div>

                                <div class="card-body pt-2">
                                    <span
                                        class="badge badge-sm bg-gradient-success mb-2">{{ $relatedMenu->category->name }}</span>
                                    <h5 class="text-dark">{{ $relatedMenu->name }}</h5>
                                    <p class="text-sm text-dark">
                                        {{ Str::words(strip_tags($relatedMenu->description), 12, '...') }}</p>
                                </div>

                                <div class="card-footer d-flex pt-0">
                                    <p class="font-weight-bold text-dark my-auto">Rp
                                        {{ number_format($relatedMenu->price, 2, ',', '.') }}</p>
                                </div>

                            </div>
                        </a>
                    </div>
                @endforeach
                <div class="text-center mt-3 mb-0">
                    <a class="btn btn-primary" href="{{ route('menu') }}">Lihat Menu lainnya</a>
                </div>
            </div>
        </div>
    </section>

    <x-footer></x-footer>

    <!--   Core JS Files   -->
    <script src="{{ asset('assets-home/js/core/popper.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets-home/js/core/bootstrap.min.js') }}" type="text/javascript"></script>

    <!-- Plugins JS Files -->
    <script src="{{ asset('assets-home/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/typedjs.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/parallax.min.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/nouislider.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets-home/js/plugins/anime.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets-home/js/plugins/choices.min.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/photoswipe.min.js') }}"></script>
    <script src="{{ asset('assets-home/js/plugins/photoswipe-ui-default.min.js') }}"></script>

    <script>
        if (document.getElementById('choices-quantity')) {
            var element = document.getElementById('choices-quantity');
            const example = new Choices(element, {
                searchEnabled: false,
                itemSelectText: ''
            });
        };

        if (document.getElementById('choices-material')) {
            var element = document.getElementById('choices-material');
            const example = new Choices(element, {
                searchEnabled: false,
                itemSelectText: ''
            });
        };

        if (document.getElementById('choices-colors')) {
            var element = document.getElementById('choices-colors');
            const example = new Choices(element, {
                searchEnabled: false,
                itemSelectText: ''
            });
        };

        // Gallery Carousel
        if (document.getElementById('products-carousel')) {
            var myCarousel = document.querySelector('#products-carousel')
            var carousel = new bootstrap.Carousel(myCarousel)
        }


        // Products gallery

        var initPhotoSwipeFromDOM = function(gallerySelector) {

            // parse slide data (url, title, size ...) from DOM elements
            // (children of gallerySelector)
            var parseThumbnailElements = function(el) {
                var thumbElements = el.childNodes,
                    numNodes = thumbElements.length,
                    items = [],
                    figureEl,
                    linkEl,
                    size,
                    item;

                for (var i = 0; i < numNodes; i++) {

                    figureEl = thumbElements[i]; // <figure> element
                    // include only element nodes
                    if (figureEl.nodeType !== 1) {
                        continue;
                    }

                    linkEl = figureEl.children[0]; // <a> element

                    size = linkEl.getAttribute('data-size').split('x');

                    // create slide object
                    item = {
                        src: linkEl.getAttribute('href'),
                        w: parseInt(size[0], 10),
                        h: parseInt(size[1], 10)
                    };

                    if (figureEl.children.length > 1) {
                        // <figcaption> content
                        item.title = figureEl.children[1].innerHTML;
                    }

                    if (linkEl.children.length > 0) {
                        // <img> thumbnail element, retrieving thumbnail url
                        item.msrc = linkEl.children[0].getAttribute('src');
                    }

                    item.el = figureEl; // save link to element for getThumbBoundsFn
                    items.push(item);
                }

                return items;
            };

            // find nearest parent element
            var closest = function closest(el, fn) {
                return el && (fn(el) ? el : closest(el.parentNode, fn));
            };

            // triggers when user clicks on thumbnail
            var onThumbnailsClick = function(e) {
                e = e || window.event;
                e.preventDefault ? e.preventDefault() : e.returnValue = false;

                var eTarget = e.target || e.srcElement;

                // find root element of slide
                var clickedListItem = closest(eTarget, function(el) {
                    return (el.tagName && el.tagName.toUpperCase() === 'FIGURE');
                });

                if (!clickedListItem) {
                    return;
                }

                // find index of clicked item by looping through all child nodes
                // alternatively, you may define index via data- attribute
                var clickedGallery = clickedListItem.parentNode,
                    childNodes = clickedListItem.parentNode.childNodes,
                    numChildNodes = childNodes.length,
                    nodeIndex = 0,
                    index;

                for (var i = 0; i < numChildNodes; i++) {
                    if (childNodes[i].nodeType !== 1) {
                        continue;
                    }

                    if (childNodes[i] === clickedListItem) {
                        index = nodeIndex;
                        break;
                    }
                    nodeIndex++;
                }



                if (index >= 0) {
                    // open PhotoSwipe if valid index found
                    openPhotoSwipe(index, clickedGallery);
                }
                return false;
            };

            // parse picture index and gallery index from URL (#&pid=1&gid=2)
            var photoswipeParseHash = function() {
                var hash = window.location.hash.substring(1),
                    params = {};

                if (hash.length < 5) {
                    return params;
                }

                var vars = hash.split('&');
                for (var i = 0; i < vars.length; i++) {
                    if (!vars[i]) {
                        continue;
                    }
                    var pair = vars[i].split('=');
                    if (pair.length < 2) {
                        continue;
                    }
                    params[pair[0]] = pair[1];
                }

                if (params.gid) {
                    params.gid = parseInt(params.gid, 10);
                }

                return params;
            };

            var openPhotoSwipe = function(index, galleryElement, disableAnimation, fromURL) {
                var pswpElement = document.querySelectorAll('.pswp')[0],
                    gallery,
                    options,
                    items;

                items = parseThumbnailElements(galleryElement);

                // define options (if needed)
                options = {

                    // define gallery index (for URL)
                    galleryUID: galleryElement.getAttribute('data-pswp-uid'),

                    getThumbBoundsFn: function(index) {
                        // See Options -> getThumbBoundsFn section of documentation for more info
                        var thumbnail = items[index].el.getElementsByTagName('img')[0], // find thumbnail
                            pageYScroll = window.pageYOffset || document.documentElement.scrollTop,
                            rect = thumbnail.getBoundingClientRect();

                        return {
                            x: rect.left,
                            y: rect.top + pageYScroll,
                            w: rect.width
                        };
                    }

                };

                // PhotoSwipe opened from URL
                if (fromURL) {
                    if (options.galleryPIDs) {
                        // parse real index when custom PIDs are used
                        // http://photoswipe.com/documentation/faq.html#custom-pid-in-url
                        for (var j = 0; j < items.length; j++) {
                            if (items[j].pid == index) {
                                options.index = j;
                                break;
                            }
                        }
                    } else {
                        // in URL indexes start from 1
                        options.index = parseInt(index, 10) - 1;
                    }
                } else {
                    options.index = parseInt(index, 10);
                }

                // exit if index not found
                if (isNaN(options.index)) {
                    return;
                }

                if (disableAnimation) {
                    options.showAnimationDuration = 0;
                }

                // Pass data to PhotoSwipe and initialize it
                gallery = new PhotoSwipe(pswpElement, PhotoSwipeUI_Default, items, options);
                gallery.init();
            };

            // loop through all gallery elements and bind events
            var galleryElements = document.querySelectorAll(gallerySelector);

            for (var i = 0, l = galleryElements.length; i < l; i++) {
                galleryElements[i].setAttribute('data-pswp-uid', i + 1);
                galleryElements[i].onclick = onThumbnailsClick;
            }

            // Parse URL and open gallery if it contains #&pid=3&gid=1
            var hashData = photoswipeParseHash();
            if (hashData.pid && hashData.gid) {
                openPhotoSwipe(hashData.pid, galleryElements[hashData.gid - 1], true, true);
            }
        };

        // execute above function
        initPhotoSwipeFromDOM('.my-gallery');
    </script>

    <script src="{{ asset('assets-home/js/material-kit-pro.min.js') }}" type="text/javascript"></script>

</body>

</html>
