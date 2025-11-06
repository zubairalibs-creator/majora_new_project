<!DOCTYPE html>
<html lang="en">
<head>
    @include('master.header')
    <style>
        .dual-range {
            -webkit-appearance: none; width: 80%; height: 5px; border-radius: 5px;
             outline: none; position: absolute;
        }
        .dual-range::-webkit-slider-thumb {
            -webkit-appearance: none; width: 18px; height: 18px;
            border-radius: 50%; background: #000; cursor: pointer;
        }
        .color-circle {
            width: 35px; height: 35px; border-radius: 50%; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            border: 2px solid transparent; position: relative;
        }
        .color-circle.selected { border-color: #000; }
        .size-btn {
            padding: 5px 12px; border-radius: 20px; font-size: 14px;
            cursor: pointer; transition: 0.3s;
        }
        #products-container { min-height: 300px; }
        #products-container.loading > * { opacity: 0.5; }


 .custom-select {
    width: 200px;
    background: #fff;
    color: #000;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
    position: relative;
    user-select: none;
}

.custom-select .selected {
    color: #000;
}

.custom-options {
    position: absolute;
    width: 100%;
    left: 0;
    top: 100%;
    
    background: #000;
    color: #fff;
    padding: 0;
    list-style: none;
    border-radius: 6px;
    overflow: hidden;
    z-index: 999;
}

.custom-options li {
    padding: 8px 12px;
    cursor: pointer;
}



    </style>
</head>
<body>
    @include('master.navbar')

    <section class="men-section" style="background-color: #ffe6f0;">
        <div class="container-fluid py-3">
            <!-- Breadcrumb -->
            <ul class="d-flex align-items-center list-unstyled mb-3 flex-wrap px-3">
                <li><a href="{{ route('home.index')}}" class="text-black text-decoration-none d-flex align-items-center">
                    {{ __('changed_lang.home') }} <i class="bi bi-chevron-right mx-2"></i>
                </a></li>
                <li><a href="#" class="text-black text-decoration-none">
                    @if(isset($brand)) {{ $brand->name }}
                    @elseif(isset($category)) {{ $category->category }}
                    @else {{ __('changed_lang.collection') }} @endif
                </a></li>
            </ul>

            <div class="row g-4 px-3">
                <!-- Filters -->
                <div class="col-12 col-md-3">
                    <div class="filter-column border bg-white p-3" style="border-radius: 20px; background-color: #ffe6f0 !important;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0 fount">{{ __('changed_lang.filter') }}</h5>
                            <button class="btn p-0" style="width:40px; height:40px; border-radius:50%; border:none; background:#ffe6f0;">
                                <i class="bi bi-sliders2-vertical fs-5"></i>
                            </button>
                        </div>
                        <div class="mb-3" style="height: 1px; background: #000;"></div>

                        <!-- FILTER FORM (NO ACTION, NO SUBMIT) -->
                        <form id="filterForm" method="GET">
                            @if(isset($category))
                                <input type="hidden" name="category_id" value="{{ $category->id }}">
                            @endif
                            <input type="hidden" name="brand" value="{{ request('brand') }}">

                            <!-- Category List -->
                            @if(isset($allCategories))
                                <div class="mb-3">
                                    <h6>{{ __('changed_lang.category') }}</h6>
                                    <ul class="list-unstyled mb-0">
                                        @foreach($allCategories as $cat)
                                            <li class="d-flex justify-content-between align-items-center py-2">
                                                <a href="{{ route('home.category', $cat->id) }}" class="text-decoration-none text-dark">{{ $cat->category }}</a>
                                                <i class="bi bi-chevron-right"></i>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="mb-3" style="height: 1px; background: #000;"></div>
                            @endif

                            <!-- Price -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0 fount">Price</h6>
                                    <i class="bi bi-chevron-up"></i>
                                </div>
                                <div class="price-slider-container position-relative mb-2" style="height: 40px;">
                                    <input type="range" min="0" max="1000" value="{{ request('min_price', 0) }}" id="minRange" class="dual-range">
                                    <input type="range" min="0" max="1000" value="{{ request('max_price', 1000) }}" id="maxRange" class="dual-range">
                                </div>
                                <!-- SAME PRICE LINE -->
                                <div class="d-flex justify-content-between" style="width: 80%; margin: auto;">
                                    <span id="minPrice">${{ request('min_price', 8) }}</span>
                                    <span id="maxPrice">${{ request('max_price', 100) }}</span>
                                </div>
                                <input type="hidden" id="minRangeInput" name="min_price" value="{{ request('min_price', 8) }}">
                                <input type="hidden" id="maxRangeInput" name="max_price" value="{{ request('max_price', 100) }}">
                            </div>
                            <div class="mb-3" style="height: 1px; background: #000;"></div>

                            <!-- Colors -->
                            @if(isset($colors) && $colors->count())
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0 fount">Colors</h6>
                                    <i class="bi bi-chevron-up"></i>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($colors as $color)
                                    <label class="color-circle {{ request('color') == $color ? 'selected' : '' }}"
                                           style="background-color: {{ strtolower($color) }};" title="{{ $color }}">
                                        <input type="radio" name="color" value="{{ $color }}" class="d-none"
                                               {{ request('color') == $color ? 'checked' : '' }}>
                                        @if(request('color') == $color)<i class="bi bi-check text-white"></i>@endif
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mb-3" style="height: 1px; background: #000;"></div>
                            @endif

                            <!-- Sizes -->
                            @if(isset($sizes) && $sizes->count())
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0 fount">Size</h6>
                                    <i class="bi bi-chevron-up"></i>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($sizes as $size)
                                    <label>
                                        <input type="radio" name="size" value="{{ $size }}" class="d-none"
                                               {{ request('size') == $size ? 'checked' : '' }}>
                                        <span class="size-btn {{ request('size') == $size ? 'bg-dark text-white' : '' }}"
                                              style="background-color: #e6e6e6;">{{ $size }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mb-3" style="height: 1px; background: #000;"></div>
                            @endif

                            <!-- Dress Style -->
                            @if(isset($dressStyles) && $dressStyles->count())
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0 fount">Dress Style</h6>
                                    <i class="bi bi-chevron-up"></i>
                                </div>
                                <ul class="list-unstyled mb-0">
                                    @foreach($dressStyles as $style)
                                    <li class="py-1">
                                        <label class="w-100 d-flex align-items-center" style="cursor:pointer;">
                                            <input type="checkbox" name="style[]" value="{{ $style }}" class="d-none"
                                                   {{ (is_array(request('style')) && in_array($style, request('style'))) ? 'checked' : '' }}>
                                            <span>{{ $style }}</span>
                                        </label>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            <!-- SAME FILTER BUTTON -->
                            <div class="text-center my-3">
                                <button type="button" id="applyFilterBtn" class="apply-btn btn btn-dark w-100">Apply Filter</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Products -->
                <div class="col-12 col-md-9">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3 px-3">
                        <h5 class="mb-2 mb-md-0 fount">
                            @if(isset($brand)) {{ $brand->name }} {{ __('changed_lang.collection') }}
                            @elseif(isset($category)) {{ $category->category }}
                            @else {{ __('changed_lang.all_categories') }} @endif
                        </h5>
                      <div class="d-flex align-items-center gap-2 position-relative">
                        <p class="mb-0">
                            {{ __('changed_lang.showing') }} {{ $products->count() }} {{ __('changed_lang.products') }}
                        </p>

                        <div class="custom-select" id="sortSelectBox">
                            <div class="selected">
                                {{ request('sort')=='low_high' ? __('changed_lang.low_high') :
                                (request('sort')=='high_low' ? __('changed_lang.high_low') :
                                (request('sort')=='newest' ? __('changed_lang.newest') : __('changed_lang.most_popular')))
                                }}
                            </div>
                            <ul class="custom-options d-none">
                                <li data-value="">{{ __('changed_lang.most_popular') }}</li>
                                <li data-value="low_high">{{ __('changed_lang.low_high') }}</li>
                                <li data-value="high_low">{{ __('changed_lang.high_low') }}</li>
                                <li data-value="newest">{{ __('changed_lang.newest') }}</li>
                            </ul>
                        </div>

                        <!-- Hidden input to submit value -->
                        <input type="hidden" name="sort" id="sortInput" value="{{ request('sort') }}">
                    </div>

                    </div>

                    <!-- PRODUCTS GRID (AJAX TARGET) -->
                    <div id="products-container" class="row g-4">
                        @forelse($products as $product)
                        <div class="col-6 col-md-4 col-lg-4">
                            <a href="{{ route('home.product', $product->id) }}" class="text-decoration-none text-dark">
                                <div class="collection-card border h-100 text-dark" style="border: none !important; overflow: hidden;">
                                    @php
                                        $imagePath = $product->variant_image ? public_path($product->variant_image) : null;
                                    @endphp
                                    <img
                                        src="{{ $product->variant_image && file_exists($imagePath)
                                            ? asset($product->variant_image)
                                            : asset('images/no-image.png') }}"
                                        alt="{{ $product->title }}"
                                        class="img-fluid mb-2 category-img"
                                        style="border-radius: 10px;"
                                    >
                                    <p>{{ $product->title }}</p>
                                    <div class="d-flex align-items-center gap-1 mb-2">
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-half text-warning"></i>
                                        <span class="ms-2">(4.5)</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="fs-5 fw-bold">${{ $product->price }}</span>
                                        @if($product->old_price)
                                            <span class="fs-6 text-muted text-decoration-line-through">${{ $product->old_price }}</span>
                                        @endif
                                        @if($product->discount)
                                            <button class="discount-badge btn btn-sm btn-danger">-{{ $product->discount }}%</button>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                        @empty
                        <p class="text-center col-12">{{ __('changed_lang.no_products_found') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('master.footer')
       <!-- JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- FULL AJAX SCRIPT -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('filterForm');
        const container = document.getElementById('products-container');
        const sort = document.getElementById('sortSelect');
        const applyBtn = document.getElementById('applyFilterBtn');
        const minRange = document.getElementById('minRange');
        const maxRange = document.getElementById('maxRange');
        const minPrice = document.getElementById('minPrice');
        const maxPrice = document.getElementById('maxPrice');
        const minInput = document.getElementById('minRangeInput');
        const maxInput = document.getElementById('maxRangeInput');

        const currentPath = window.location.pathname;

        function updatePrice() {
            let min = parseInt(minRange.value), max = parseInt(maxRange.value);
            if (min > max) [minRange.value, maxRange.value] = [maxRange.value, minRange.value];
            minPrice.textContent = `$${minRange.value}`;
            maxPrice.textContent = `$${maxRange.value}`;
            minInput.value = minRange.value;
            maxInput.value = maxRange.value;
        }

        function applyFilters() {
            const data = new FormData(form);
            const params = new URLSearchParams();
            for (let [k, v] of data) if (v) params.append(k, v);
            if (sort.value) params.set('sort', sort.value);

            const url = `${currentPath}?${params.toString()}`;
            container.classList.add('loading');

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.text())
                .then(html => {
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const newContainer = doc.querySelector('#products-container');
                    if (newContainer) container.innerHTML = newContainer.innerHTML;
                    history.replaceState({}, '', url);
                })
                .catch(() => {
                    container.innerHTML = '<p class="text-center col-12">Error loading products.</p>';
                })
                .finally(() => container.classList.remove('loading'));
        }

        // Events
        form.addEventListener('change', () => {
            updatePrice();
            applyFilters();
        });
        applyBtn.addEventListener('click', () => {
            updatePrice();
            applyFilters();
        });
        sort.addEventListener('change', applyFilters);
        minRange.addEventListener('input', updatePrice);
        maxRange.addEventListener('input', updatePrice);

        // Color & Size Click
        document.querySelectorAll('.color-circle').forEach(l => l.addEventListener('click', () => {
            document.querySelectorAll('.color-circle').forEach(x => x.classList.remove('selected'));
            l.classList.add('selected'); l.querySelector('input').checked = true;
            updatePrice(); applyFilters();
        }));
        document.querySelectorAll('.size-btn').forEach(b => b.addEventListener('click', () => {
            document.querySelectorAll('.size-btn').forEach(x => x.classList.remove('bg-dark','text-white'));
            b.classList.add('bg-dark','text-white'); b.previousElementSibling.checked = true;
            updatePrice(); applyFilters();
        }));

        updatePrice();
    });


   const box = document.getElementById('sortSelectBox');
const selected = box.querySelector('.selected');
const optionList = box.querySelector('.custom-options');
const input = document.getElementById('sortInput');

box.addEventListener('click', () => {
    optionList.classList.toggle('d-none');
});

// ✅ Option click
optionList.querySelectorAll('li').forEach(li => {
    li.addEventListener('click', () => {
        selected.innerText = li.innerText;
        input.value = li.getAttribute('data-value');
        optionList.classList.add('d-none');
        document.getElementById('sortInput').form?.submit();
    });
});

// ✅ Cursor bahir jate hi dropdown close
box.addEventListener('mouseleave', () => {
    optionList.classList.add('d-none');
});


    </script>
</body>
</html>
