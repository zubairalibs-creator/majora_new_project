<!DOCTYPE html>
<html lang="en">

<head>
@include('master.header')
</head>

<body>

  @include('master.navbar')

  <!-- Men Section -->
  <section class="men-section" style="background-color: #ffe6f0;">
    <div class="container-fluid py-3">
      <!-- Breadcrumb -->
      <ul class="d-flex align-items-center list-unstyled mb-3 flex-wrap px-3">
        <li>
          <a href="{{ route('home.index')}}" class="text-black text-decoration-none d-flex align-items-center">
            HOME <i class="bi bi-chevron-right mx-2"></i>
          </a>
        </li>
        <li>
          <a href="#" class="text-black text-decoration-none d-flex align-items-center">
            @if(isset($brand))
              {{ $brand->name }}
            @elseif(isset($category))
              {{ $category->category }}
            @else
              COLLECTION
            @endif
          </a>
        </li>
      </ul>

      <div class="row g-4 px-3" >
        <!-- Left Column: Filters / Small Images -->
        {{-- <div class="col-12 col-md-3">
          <div class="filter-column border bg-white p-3" style="border-radius: 20px; background-color: #ffe6f0 !important;">
            <!-- Header: Title + Filter Button -->
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0 fount">Filters</h5>

              <!-- Filter Button -->
              <button class="btn d-flex align-items-center justify-content-center p-0"
                style="width:40px; height:40px; border-radius:50%; border:none; background-color:#ffe6f0; color:black;">
                <i class="bi bi-sliders2-vertical fs-5"></i>
              </button>
            </div>

            <!-- Separator Line -->
            <div class="mb-3" style="height: 1px; background-color: #000;"></div>

            <!-- Filter List -->
            @if(isset($allCategories))
            <div class="mb-3">
              <h6 class="fount">Category</h6>
              <ul class="list-unstyled mb-0">
                @foreach($allCategories as $cat)
                  <li class="d-flex justify-content-between align-items-center py-2">
                    <a href="{{ route('home.category', $cat->id) }}" class="text-decoration-none text-dark">{{ $cat->category }}</a>
                    <i class="bi bi-chevron-right"></i>
                  </li>
                @endforeach
                <!-- <li class="d-flex justify-content-between align-items-center py-2">
                  Jeans
                  <i class="bi bi-chevron-right"></i>
                </li>
                <li class="d-flex justify-content-between align-items-center py-2 ">
                  Jackets
                  <i class="bi bi-chevron-right"></i>
                </li>

                <li class="d-flex justify-content-between align-items-center py-2">
                  Jeans
                  <i class="bi bi-chevron-right"></i>
                </li>
                <li class="d-flex justify-content-between align-items-center py-2 ">
                  Jackets
                  <i class="bi bi-chevron-right"></i>
                </li> -->
                <!-- Add more filters as needed -->
              </ul>
            </div>
            @endif

            <div class="mb-3" style="height: 1px; background-color: #000;"></div>
            
            <div class="mb-4">
              <form method="GET" action="{{ url('category') }}">
                <!-- Keep brand and category in request -->
                <input type="hidden" name="brand" value="{{ request('brand') }}">
                @if(isset($category))
                  <input type="hidden" name="category_id" value="{{ $category->id }}">
                @endif

                <div class="d-flex justify-content-between align-items-center mb-2">
                  <h6 class="fount mb-0">Price</h6>
                  <i class="bi bi-chevron-up"></i>
                </div>

                <div class="price-slider-container position-relative mb-2" style="height: 40px;">
                  <!-- Min Thumb -->
                  <input type="range" min="0" max="1000" value="{{ request('min_price', 0) }}" id="minRange" class="dual-range">
                  <!-- Max Thumb -->
                  <input type="range" min="0" max="1000" value="{{ request('max_price', 1000) }}" id="maxRange" class="dual-range">
                </div>

                <div class="d-flex justify-content-between" style="width: 80%; margin: auto;">
                  <span id="minPrice">${{ request('min_price', 8) }}</span>
                  <span id="maxPrice">${{ request('max_price', 100) }}</span>
                </div>

                <!-- Hidden inputs to submit -->
                <input type="hidden" id="minRangeInput" name="min_price" value="{{ request('min_price', 8) }}">
                <input type="hidden" id="maxRangeInput" name="max_price" value="{{ request('max_price', 100) }}">

                <button type="submit" class="btn btn-sm btn-primary mt-2 w-100">Apply Filter</button>
              </form>
            </div>

            <div class="mb-3" style="height: 1px; background-color: #000;"></div>

            <!-- Colors -->
            @if(isset($colors) && count($colors))
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Colors</h6>
                <i class="bi bi-chevron-up"></i>
              </div>

              <!-- Color Circles -->
              <div class="d-flex justify-content-between">
                @foreach($colors as $color)
                  <span class="color-circle {{ request('color') == $color ? 'selected' : '' }}" 
                    style="background-color: {{ $color }};">
                    @if(request('color') == $color)
                      <i class="bi bi-check text-white" style="font-size: 20px;"></i>
                    @endif
                  </span>
                @endforeach
                  <!-- <i class="bi bi-check text-white" style="font-size: 20px;"></i>
                </span>
                <span class="color-circle" style="background-color: #999999;"></span>
                <span class="color-circle" style="background-color: #7A0E55;"></span>
                <span class="color-circle" style="background-color: white;"></span>
                <span class="color-circle" style="background-color: #000000;"></span> -->
              </div>
            </div>
            @endif

            <!-- Sizes -->
            @if(isset($sizes) && count($sizes))
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0 fount">Size</h6>
                <i class="bi bi-chevron-up"></i>
              </div>

              <div class="">
                <div class="d-flex gap-3 mb-2">
                  @foreach($sizes as $size)
                    <button type="button" class="size-btn {{ request('size') == $size ? 'bg-dark text-white' : '' }}" style="background-color: #dddbdbff;">
                      {{ $size }}
                    </button>
                  @endforeach
                </div>
                <!-- <div class="d-flex gap-3 mb-2">
                  <button class="size-btn" style="background-color: #dddbdbff;">Small</button>
                  <button class="size-btn" style="background-color: #dddbdbff;">Medium</button>
                </div>
                <div class="d-flex gap-3 mb-2">
                  <button class="size-btn bg-dark text-white">Large</button>
                  <button class="size-btn" style="background-color: #dddbdbff;">X-Large</button>
                </div>
                <div class="d-flex gap-3 mb-2">
                  <button class="size-btn" style="background-color: #dddbdbff;">XX-Large</button>
                  <button class="size-btn" style="background-color: #dddbdbff;">3X-Large</button>
                </div>
                <div class="d-flex gap-3 mb-2">
                  <button class="size-btn" style="background-color: #dddbdbff;">4X-Large</button>
                </div> -->
              </div>
            </div>
            <div class="mb-3" style="height: 1px; background-color: #000;"></div>
            @endif


            <!-- Dress Styles -->
            @if(isset($dressStyles) && count($dressStyles))
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0 fount">Dress Style</h6>
                <i class="bi bi-chevron-up"></i>
              </div>

              <div>
                <ul class="list-unstyled mb-0">
                  @foreach($dressStyles as $style)
                    <li class="d-flex justify-content-between align-items-center py-2">
                      <a href="{{ url()->current() }}?style={{ $style }}" class="text-decoration-none text-dark">{{ $style }}</a>
                      <i class="bi bi-chevron-right"></i>
                    </li>
                  @endforeach
                  <!-- <li class="d-flex justify-content-between align-items-center py-2">
                    Formal
                    <i class="bi bi-chevron-right"></i>
                  </li>
                  <li class="d-flex justify-content-between align-items-center py-2">
                    Party
                    <i class="bi bi-chevron-right"></i>
                  </li>
                  <li class="d-flex justify-content-between align-items-center py-2">
                    Gym
                    <i class="bi bi-chevron-right"></i>
                  </li> -->
                  <!-- Add more filters as needed -->
                </ul>
              </div>
            </div>
            @endif


            <!-- Apply Filter Button -->
            <div class="text-center my-3">
              <button class="apply-btn" type="submit">Apply Filter</button>
            </div>


          </div>
        </div> --}}

        <!-- Filter Sidebar -->
        <div class="col-12 col-md-3">
          <div class="filter-column border bg-white p-3" style="border-radius: 20px; background-color: #ffe6f0 !important;">
            
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0 fount">Filters</h5>
              <button class="btn d-flex align-items-center justify-content-center p-0"
                style="width:40px; height:40px; border-radius:50%; border:none; background-color:#ffe6f0; color:black;">
                <i class="bi bi-sliders2-vertical fs-5"></i>
              </button>
            </div>

            <div class="mb-3" style="height: 1px; background-color: #000;"></div>

            <!-- Entire filter sidebar inside one form -->
            <form method="GET" action="{{ url('category') }}">
              
              <!-- Keep hidden inputs for brand/category -->
              <input type="hidden" name="brand" value="{{ request('brand') }}">
              @if(isset($category))
                <input type="hidden" name="category_id" value="{{ $category->id }}">
              @endif

              <!-- Category List -->
              @if(isset($allCategories))
                <div class="mb-3">
                  <h6>Category</h6>
                  <ul class="list-unstyled mb-0">
                    @foreach($allCategories as $cat)
                      <li class="d-flex justify-content-between align-items-center py-2">
                        <a href="{{ route('home.category', $cat->id) }}" class="text-decoration-none text-dark">{{ $cat->category }}</a>
                        <i class="bi bi-chevron-right"></i>
                      </li>
                    @endforeach
                  </ul>
                </div>
                <div class="mb-3" style="height: 1px; background-color: #000;"></div>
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

                <div class="d-flex justify-content-between" style="width: 80%; margin: auto;">
                  <span id="minPrice">${{ request('min_price', 8) }}</span>
                  <span id="maxPrice">${{ request('max_price', 100) }}</span>
                </div>

                <!-- Hidden inputs to submit -->
                <input type="hidden" id="minRangeInput" name="min_price" value="{{ request('min_price', 8) }}">
                <input type="hidden" id="maxRangeInput" name="max_price" value="{{ request('max_price', 100) }}">
              </div>

              <div class="mb-3" style="height: 1px; background-color: #000;"></div>

              <!-- ================== COLOR FILTER ================== -->
              @if(isset($colors) && count($colors))
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0 fount">Colors</h6>
                    <i class="bi bi-chevron-up"></i>
                  </div>

                  <div class="d-flex flex-wrap gap-2">
                    @foreach($colors as $color)
                      <label class="color-circle {{ request('color') == $color ? 'selected' : '' }}"
                            style="background-color: {{ strtolower($color) }};"
                            title="{{ $color }}">
                        <input type="radio" name="color" value="{{ $color }}" class="d-none"
                              {{ request('color') == $color ? 'checked' : '' }}>
                        @if(request('color') == $color)
                          <i class="bi bi-check text-white"></i>
                        @endif
                      </label>
                    @endforeach
                  </div>
                </div>
                <div class="mb-3" style="height: 1px; background-color: #000;"></div>
              @endif

              {{-- <div class="d-flex justify-content-between">
                @foreach($colors as $color)
                  <label class="color-circle {{ request('color') == $color ? 'selected' : '' }}" 
                        style="background-color: {{ $color }}; cursor:pointer;">
                    <input type="radio" name="color" value="{{ $color }}" class="d-none" {{ request('color') == $color ? 'checked' : '' }}>
                    @if(request('color') == $color)
                      <i class="bi bi-check text-white" style="font-size: 20px;"></i>
                    @endif
                  </label>
                @endforeach
              </div> --}}


              <!-- ================== SIZE FILTER ================== -->
              @if(isset($sizes) && count($sizes))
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
                              style="background-color: #e6e6e6; cursor:pointer;">{{ $size }}</span>
                      </label>
                    @endforeach
                  </div>
                </div>
                <div class="mb-3" style="height: 1px; background-color: #000;"></div>
              @endif

              {{-- <div class="d-flex justify-content-between">
                @foreach($colors as $color)
                  <label class="color-circle {{ request('color') == $color ? 'selected' : '' }}" 
                        style="background-color: {{ $color }}; cursor:pointer;">
                    <input type="radio" name="color" value="{{ $color }}" class="d-none" {{ request('color') == $color ? 'checked' : '' }}>
                    @if(request('color') == $color)
                      <i class="bi bi-check text-white" style="font-size: 20px;"></i>
                    @endif
                  </label>
                @endforeach
              </div> --}}

              <!-- ================== DRESS STYLE FILTER ================== -->
              @if(isset($dressStyles) && count($dressStyles))
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0 fount">Dress Style</h6>
                    <i class="bi bi-chevron-up"></i>
                  </div>

                  <ul class="list-unstyled mb-0">
                    @foreach($dressStyles as $style)
                      <li class="d-flex justify-content-between align-items-center py-1">
                        <label class="w-100 d-flex align-items-center" style="cursor:pointer;">
                          <input type="checkbox" name="style[]" value="{{ $style }}" class="d-none"
                                {{ (is_array(request('style')) && in_array($style, request('style'))) ? 'checked' : '' }}>
                          <span>{{ $style }}</span>
                        </label>
                      </li>
                    @endforeach
                  </ul>
                </div>
                <div class="mb-3" style="height: 1px; background-color: #000;"></div>
              @endif

              {{-- <ul class="list-unstyled mb-0">
                @foreach($dressStyles as $style)
                  <li class="d-flex justify-content-between align-items-center py-2">
                    <label class="w-100">
                      <input type="checkbox" name="style[]" value="{{ $style }}" class="d-none" {{ (is_array(request('style')) && in_array($style, request('style'))) ? 'checked' : '' }}>
                      <span class="text-dark">{{ $style }}</span>
                    </label>
                  </li>
                @endforeach
              </ul> --}}

              <!-- Submit Button -->
              <div class="text-center my-3">
                <button class="apply-btn btn btn-dark w-100" type="submit">Apply Filter</button>
              </div>

            </form>
          </div>
        </div>

        <!-- Right Column: Product Cards -->
        <div class="col-12 col-md-9">
          <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3 px-3">
            <!-- Left: Category / Title -->
            <div>
              <h5 class="mb-2 mb-md-0 fount">
                @if(isset($brand))
                  {{ $brand->name }} Collection
                @elseif(isset($category))
                  {{ $category->category }}
                @else
                  All Categories
                @endif
              </h5>
            </div>

            <!-- Right: Product Count and Sort Dropdown -->
            <div class="d-flex flex-column flex-md-row align-items-center gap-2">
              <p class="mb-2 mb-md-0">
                @if(isset($products))
                  Showing {{ count($products) }} Products
                @else
                  Select a Category or Brand
                @endif
              </p>

              <!-- Sort Dropdown -->
              <div class="sort-dropdown my-2" style="max-width: 250px; position: relative;">
                <form method="GET" action="{{ url('category') }}">
                  <!-- Preserve current filters -->
                  <input type="hidden" name="brand" value="{{ request('brand') }}">
                  <input type="hidden" name="min_price" value="{{ request('min_price', 8) }}">
                  <input type="hidden" name="max_price" value="{{ request('max_price', 100) }}">
                  @if(isset($category))
                    <input type="hidden" name="category_id" value="{{ $category->id }}">
                  @endif

                  <select class="form-select form-select-sm" name="sort" onchange="this.form.submit()">
                    <option value="" {{ request('sort') == '' ? 'selected' : '' }}>Sort by: Most Popular</option>
                    <option value="low_high" {{ request('sort') == 'low_high' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="high_low" {{ request('sort') == 'high_low' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Arrivals</option>
                  </select>

                  <i class="bi bi-chevron-down"
                    style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); pointer-events: none; color: #000;"></i>
                </form>
              </div>



            </div>
          </div>
          {{-- If all categories are being shown (when "COLLECTION" clicked) --}}
          @if(isset($categories) && !isset($products))
          <div class="row g-3">
            <!-- Product Card Example -->
            @foreach($categories as $category)
              <div class="col-6 col-md-4 col-lg-4">
                <a href="{{ route('home.category', $category->id) }}" class="text-decoration-none text-dark">
                  <div class="collection-card border h-100 text-dark" style=" border: none  !important; overflow: hidden;">
                    <img 
                          src="{{ asset('uploads/categories/' . $category->image) }}" 
                          class="img-fluid mb-2 category-img" 
                          alt="{{ $category->category }}"
                      >
                    <p class="fw-bold mb-1">{{ $category->category }}</p>
                  </div>
                </a>
              </div>
            @endforeach
          </div>

          {{-- If products of a specific category are being shown --}}
          @elseif(isset($products))
            <div class="row g-4">
              @foreach($products as $product)
                <div class="col-6 col-md-4 col-lg-4">
                  <a href="{{ route('home.product', $product->id) }}" class="text-decoration-none text-dark">
                    <div class="collection-card border h-100 text-dark" style="border: none  !important; overflow: hidden;">
                      @php
                          $imagePath = $product->variant_image ? public_path($product->variant_image) : null;
                      @endphp

                      <img 
                          src="{{ $product->variant_image && file_exists($imagePath) ? asset($product->variant_image) : asset('images/no-image.png') }}" 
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
                @endforeach
            </div>
          @endif
          <div class="mb-3 mt-3" style="height: 1px; background-color: #000;"></div>

          <nav aria-label="Page navigation">
            <ul class="pagination d-flex justify-content-between">
              <!-- Previous -->
              <li class="page-item disabled ">
                <a class="page-link bg-white text-dark" style="border-radius: 10px;" href="#" tabindex="-1"
                  aria-disabled="true">
                  <i class="bi bi-arrow-left"></i> Previous
                </a>
              </li>

              <!-- Page numbers -->
              <div class="d-flex gap-2">
                <li class="page-item active">
                  <a class="page-link text-dark border-0" href="#" style="background-color: #e0e0e0;">1</a>
                </li>
                <li class="page-item"><a class="page-link text-dark border-0 bg-transparent" href="#">2</a></li>
                <li class="page-item"><a class="page-link text-dark border-0 bg-transparent" href="#">3</a></li>
                <li class="page-item"><a class="page-link text-dark border-0 bg-transparent" href="#">...</a></li>
                <li class="page-item"><a class="page-link text-dark border-0 bg-transparent" href="#">8</a></li>
                <li class="page-item"><a class="page-link text-dark border-0 bg-transparent" href="#">9</a></li>
                <li class="page-item"><a class="page-link text-dark border-0 bg-transparent" href="#">10</a></li>


              </div>

              <!-- Next -->
              <li class="page-item">
                <a class="page-link bg-white text-dark" style="border-radius: 10px;" href="#">Next <i
                    class="bi bi-arrow-right"></i></a>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
    </div>
  </section>


  <!-- Newsletter Section -->
  <section class="litel py-4" style="background-color: #ffe6f0;">
      <div class="container">
        <div class="row justify-content-center align-items-center bg-black text-center text-md-start"
          style="border-radius: 15px; padding: 30px;">

          <!-- Left Column -->
          <div class="col-12 col-md-6 mb-3 mb-md-0">
            <h4 class="fount fw-bold text-uppercase text-md-start text-center" style="color: gold;">
              STAY UPTO DATE ABOUT <br> LATEST OFFERS
            </h4>
          </div>

          <!-- Right Column -->
          <div class="col-12 col-md-4 d-flex flex-column align-items-center align-items-md-end">
            <form method="POST" action="{{ route('newsletter.store') }}" class="w-75">
              @csrf
              <!-- Email Input -->
              <div class="position-relative mb-2">
                <i class="bi bi-envelope-fill position-absolute"
                  style="left: 20px; top: 50%; transform: translatey(-50%); color: black;"></i>
                <input type="email" name="email" placeholder="Enter your email address" required
                  class="form-control text-center bg-light"
                  style="border-radius: 30px; border: 1px solid #000; padding: 10px 10px 10px 15px;">
              </div>

              <!-- Subscribe Button -->
              <button type="submit" class="btn w-100"
                style="background-color: gold; color: black; border-radius: 30px; border: 1px solid #000; padding: 10px 10px 10px 10px;">
                Subscribe to Newsletter
              </button>
            </form>
          </div>

        </div>
      </div>
    </section>

  @include('master.footer')

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/script.js') }}"></script>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
        const minRange = document.getElementById('minRange');
        const maxRange = document.getElementById('maxRange');
        const minPriceLabel = document.getElementById('minPrice');
        const maxPriceLabel = document.getElementById('maxPrice');
        const minInput = document.getElementById('minRangeInput');
        const maxInput = document.getElementById('maxRangeInput');

        function updateValues() {
            let minVal = parseInt(minRange.value);
            let maxVal = parseInt(maxRange.value);

            // Prevent overlap
            if (minVal > maxVal) {
                const temp = minVal;
                minVal = maxVal;
                maxVal = temp;
            }

            minPriceLabel.textContent = `$${minVal}`;
            maxPriceLabel.textContent = `$${maxVal}`;
            minInput.value = minVal;
            maxInput.value = maxVal;
        }

        minRange.addEventListener('input', updateValues);
        maxRange.addEventListener('input', updateValues);

        updateValues();
    });

    document.addEventListener('DOMContentLoaded', () => {
      // Handle color selection
      document.querySelectorAll('.color-circle').forEach(label => {
        label.addEventListener('click', () => {
          document.querySelectorAll('.color-circle').forEach(l => l.classList.remove('selected'));
          label.classList.add('selected');
          label.querySelector('input').checked = true;
        });
      });

      // Handle size selection
      document.querySelectorAll('.size-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('bg-dark','text-white'));
          btn.classList.add('bg-dark','text-white');
          btn.previousElementSibling.checked = true;
        });
      });
    });
  </script>
</body>

</html>