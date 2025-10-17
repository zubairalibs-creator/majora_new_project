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
          <a href="#" class="text-black text-decoration-none d-flex align-items-center">
            HOME <i class="bi bi-chevron-right mx-2"></i>
          </a>
        </li>
        <li>
          <a href="#" class="text-black text-decoration-none d-flex align-items-center">
            Casual
          </a>
        </li>
      </ul>

      <div class="row g-4 px-3" >
        <!-- Left Column: Filters / Small Images -->
        <div class="col-12 col-md-3">
          <div class="filter-column border bg-white p-3" style="border-radius: 20px; background-color: #ffe6f0 !important;">
            <!-- Header: Title + Filter Button -->
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0">Filters</h5>

              <!-- Filter Button -->
              <button class="btn d-flex align-items-center justify-content-center p-0"
                style="width:40px; height:40px; border-radius:50%; border:none; background-color:#ffe6f0; color:black;">
                <i class="bi bi-sliders2-vertical fs-5"></i>
              </button>
            </div>

            <!-- Separator Line -->
            <div class="mb-3" style="height: 1px; background-color: #000;"></div>

            <!-- Filter List -->
            <div>
              <ul class="list-unstyled mb-0">
                <li class="d-flex justify-content-between align-items-center py-2">
                  T-shirts
                  <i class="bi bi-chevron-right"></i>
                </li>
                <li class="d-flex justify-content-between align-items-center py-2">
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
                </li>
                <!-- Add more filters as needed -->

              </ul>
            </div>
            <div class="mb-3" style="height: 1px; background-color: #000;"></div>
            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Price</h6>
                <i class="bi bi-chevron-up"></i>
              </div>

              <div class="price-slider-container" style="position: relative; height: 40px;">
                <!-- Min Thumb -->
                <input type="range" min="8" max="100" value="8" id="minRange" class="dual-range">
                <!-- Max Thumb -->
                <input type="range" min="8" max="100" value="100" id="maxRange" class="dual-range">
              </div>

              <div class="d-flex justify-content-between" style="width: 80%; margin: auto;">
                <span id="minPrice">$8</span>
                <span id="maxPrice">$100</span>
              </div>
            </div>

            <div class="mb-3" style="height: 1px; background-color: #000;"></div>



            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Colors</h6>
                <i class="bi bi-chevron-up"></i>
              </div>

              <!-- Color Circles -->
              <div class="d-flex justify-content-between">
                <span class="color-circle selected" style="background-color: #0829A0;">

                  <i class="bi bi-check text-white" style="font-size: 20px;"></i>
                </span>
                <span class="color-circle" style="background-color: #999999;"></span>
                <span class="color-circle" style="background-color: #7A0E55;"></span>
                <span class="color-circle" style="background-color: white;"></span>
                <span class="color-circle" style="background-color: #000000;"></span>
              </div>
            </div>



            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Size</h6>
                <i class="bi bi-chevron-up"></i>
              </div>

              <div class="">
                <div class="d-flex gap-3 mb-2">
                  <button class="size-btn" style="background-color: #dddbdbff;">XX-Small</button>
                  <button class="size-btn" style="background-color: #dddbdbff;">X-Small</button>
                </div>
                <div class="d-flex gap-3 mb-2">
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
                </div>
              </div>
            </div>
            <div class="mb-3" style="height: 1px; background-color: #000;"></div>




            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Dress Style</h6>
                <i class="bi bi-chevron-up"></i>
              </div>

              <div>
                <ul class="list-unstyled mb-0">
                  <li class="d-flex justify-content-between align-items-center py-2">
                    Casual
                    <i class="bi bi-chevron-right"></i>
                  </li>
                  <li class="d-flex justify-content-between align-items-center py-2">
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
                  </li>
                  <!-- Add more filters as needed -->
                </ul>
              </div>
            </div>



            <div class="text-center my-3">
              <button class="apply-btn">Apply Filter</button>
            </div>


          </div>
        </div>

        <!-- Right Column: Product Cards -->
        <div class="col-12 col-md-9">
          <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3 px-3">
            <!-- Left: Category / Title -->
            <div>
              <h5 class="mb-2 mb-md-0">Casual</h5>
            </div>

            <!-- Right: Product Count and Sort Dropdown -->
            <div class="d-flex flex-column flex-md-row align-items-center gap-2">
              <p class="mb-2 mb-md-0">Showing 1-10 of 100 Products</p>

              <!-- Sort Dropdown -->
              <div class="sort-dropdown my-2" style="max-width: 250px; position: relative;">
                <select class="form-select form-select-sm">
                  <option selected>Sort by: Most Popular</option>
                  <option value="1">Price: Low to High</option>
                  <option value="2">Price: High to Low</option>
                  <option value="3">Newest Arrivals</option>
                </select>
                <!-- Bootstrap chevron icon -->
                <i class="bi bi-chevron-down"
                  style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); pointer-events: none; color: #000;"></i>
              </div>



            </div>
          </div>

          <div class="row g-3">
            <!-- Product Card Example -->
            <div class="col-6 col-md-4 col-lg-4">
              <div class="collection-card border h-100 text-dark" style=" border: none  !important; overflow: hidden;">
                <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" class="img-fluid mb-2"
                  alt="Elegant Dress">
                <p class="fw-bold mb-1">Elegant Dress</p>
                <div class="d-flex align-items-center gap-1 mb-2">
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-half text-warning"></i>
                  <span class="ms-2">(4.5)</span>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <span class="fs-5 fw-bold">$260</span>
                  <span class="fs-6 text-muted text-decoration-line-through">$300</span>
                  <button class="discount-badge btn btn-sm btn-danger">-40%</button>
                </div>
              </div>
            </div>

            <!-- Duplicate Product Cards -->
            <div class="col-6 col-md-4 col-lg-4">
              <div class="collection-card border h-100 text-dark" style="border: none  !important; overflow: hidden;">
                <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" class="img-fluid mb-2"
                  alt="Elegant Dress">
                <p class="fw-bold mb-1">Elegant Dress</p>
                <div class="d-flex align-items-center gap-1 mb-2">
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-half text-warning"></i>
                  <span class="ms-2">(4.5)</span>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <span class="fs-5 fw-bold">$260</span>
                  <span class="fs-6 text-muted text-decoration-line-through">$300</span>
                  <button class="discount-badge btn btn-sm btn-danger">-40%</button>
                </div>
              </div>
            </div>
            <!-- Add more cards dynamically as needed -->

            <div class="col-6 col-md-4 col-lg-4">
              <div class="collection-card border  h-100 text-dark" style="border: none  !important; overflow: hidden;">
                <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" class="img-fluid mb-2"
                  alt="Elegant Dress">
                <p class="fw-bold mb-1">Elegant Dress</p>
                <div class="d-flex align-items-center gap-1 mb-2">
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-half text-warning"></i>
                  <span class="ms-2">(4.5)</span>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <span class="fs-5 fw-bold">$260</span>
                  <span class="fs-6 text-muted text-decoration-line-through">$300</span>
                  <button class="discount-badge btn btn-sm btn-danger">-40%</button>
                </div>
              </div>
            </div>
          </div>
          <div class="row g-3 mt-3">
            <!-- Product Card Example -->
            <div class="col-6 col-md-4 col-lg-4">
              <div class="collection-card border  h-100 text-dark" style="border: none  !important; overflow: hidden;">
                <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" class="img-fluid mb-2"
                  alt="Elegant Dress">
                <p class="fw-bold mb-1">Elegant Dress</p>
                <div class="d-flex align-items-center gap-1 mb-2">
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-half text-warning"></i>
                  <span class="ms-2">(4.5)</span>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <span class="fs-5 fw-bold">$260</span>
                  <span class="fs-6 text-muted text-decoration-line-through">$300</span>
                  <button class="discount-badge btn btn-sm btn-danger">-40%</button>
                </div>
              </div>
            </div>

            <!-- Duplicate Product Cards -->
            <div class="col-6 col-md-4 col-lg-4">
              <div class="collection-card border  h-100 text-dark" style="border: none  !important; overflow: hidden;">
                <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" class="img-fluid mb-2"
                  alt="Elegant Dress">
                <p class="fw-bold mb-1">Elegant Dress</p>
                <div class="d-flex align-items-center gap-1 mb-2">
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-half text-warning"></i>
                  <span class="ms-2">(4.5)</span>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <span class="fs-5 fw-bold">$260</span>
                  <span class="fs-6 text-muted text-decoration-line-through">$300</span>
                  <button class="discount-badge btn btn-sm btn-danger">-40%</button>
                </div>
              </div>
            </div>
            <!-- Add more cards dynamically as needed -->
            <div class="col-6 col-md-4 col-lg-4">
              <div class="collection-card border  h-100 text-dark" style="border: none  !important; overflow: hidden;">
                <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" class="img-fluid mb-2"
                  alt="Elegant Dress">
                <p class="fw-bold mb-1">Elegant Dress</p>
                <div class="d-flex align-items-center gap-1 mb-2">
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-half text-warning"></i>
                  <span class="ms-2">(4.5)</span>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <span class="fs-5 fw-bold">$260</span>
                  <span class="fs-6 text-muted text-decoration-line-through">$300</span>
                  <button class="discount-badge btn btn-sm btn-danger">-40%</button>
                </div>
              </div>
            </div>
          </div>

          <div class="row g-3 mt-3">
            <!-- Product Card Example -->
            <div class="col-6 col-md-4 col-lg-4">
              <div class="collection-card border  h-100 text-dark" style="border: none  !important; overflow: hidden;">
                <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" class="img-fluid mb-2"
                  alt="Elegant Dress">
                <p class="fw-bold mb-1">Elegant Dress</p>
                <div class="d-flex align-items-center gap-1 mb-2">
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-half text-warning"></i>
                  <span class="ms-2">(4.5)</span>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <span class="fs-5 fw-bold">$260</span>
                  <span class="fs-6 text-muted text-decoration-line-through">$300</span>
                  <button class="discount-badge btn btn-sm btn-danger">-40%</button>
                </div>
              </div>
            </div>

            <!-- Duplicate Product Cards -->
            <div class="col-6 col-md-4 col-lg-4">
              <div class="collection-card border  h-100 text-dark" style="border: none  !important; overflow: hidden;">
                <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" class="img-fluid mb-2"
                  alt="Elegant Dress">
                <p class="fw-bold mb-1">Elegant Dress</p>
                <div class="d-flex align-items-center gap-1 mb-2">
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-half text-warning"></i>
                  <span class="ms-2">(4.5)</span>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <span class="fs-5 fw-bold">$260</span>
                  <span class="fs-6 text-muted text-decoration-line-through">$300</span>
                  <button class="discount-badge btn btn-sm btn-danger">-40%</button>
                </div>
              </div>
            </div>
            <!-- Add more cards dynamically as needed -->
            <div class="col-6 col-md-4 col-lg-4">
              <div class="collection-card border  h-100 text-dark" style="border: none  !important; overflow: hidden;">
                <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" class="img-fluid mb-2"
                  alt="Elegant Dress">
                <p class="fw-bold mb-1">Elegant Dress</p>
                <div class="d-flex align-items-center gap-1 mb-2">
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-half text-warning"></i>
                  <span class="ms-2">(4.5)</span>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <span class="fs-5 fw-bold">$260</span>
                  <span class="fs-6 text-muted text-decoration-line-through">$300</span>
                  <button class="discount-badge btn btn-sm btn-danger">-40%</button>
                </div>
              </div>
            </div>
          </div>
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
        <div class="col-12 col-md-6 mb-3 mb-md-0">
          <h4 class="fw-bold text-uppercase" style="color: gold;">
            STAY UPTO DATE ABOUT <br> LATEST OFFERS
          </h4>
        </div>
        <div class="col-12 col-md-4 d-flex flex-column align-items-center align-items-md-end">
          <button class="btn d-flex align-items-center justify-content-center gap-2 w-75 mb-2"
            style="background-color: white; color: black; border-radius: 30px; border: 1px solid #000;">
            <i class="bi bi-envelope-fill"></i>
            Enter your email address
          </button>
          <button class="btn w-75"
            style="background-color: gold; color: black; border-radius: 30px; border: 1px solid #000;">
            Subscribe to Newsletter
          </button>
        </div>
      </div>
    </div>
  </section>

  @include('master.footer')

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/script.js') }}"></script>

</body>

</html>