<!DOCTYPE html>
<html lang="en">
<head>
@include('master.header')
</head>
<body>

  <!-- Navbar -->
 @include('master.navbar')
<ul class="navbar-nav mx-auto">
  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle text-white d-flex align-items-center gap-1"
       href="#"
       id="collectionDropdown"
       role="button"
       data-bs-toggle="dropdown"
       aria-expanded="false">
      COLLECTION <i class="bi bi-chevron-down"></i>
    </a>

    <ul class="dropdown-menu bg-dark border-0 shadow text-center" aria-labelledby="collectionDropdown">
      <li><a class="dropdown-item text-white" href="#"><i class="bi bi-bag me-2 text-warning"></i>New Arrivals</a></li>
      <li><a class="dropdown-item text-white" href="#"><i class="bi bi-star me-2 text-warning"></i>Best Sellers</a></li>
      <li><a class="dropdown-item text-white" href="#"><i class="bi bi-heart me-2 text-warning"></i>Trending Now</a></li>
      <li><a class="dropdown-item text-white" href="#"><i class="bi bi-gem me-2 text-warning"></i>Luxury Collection</a></li>
    </ul>
  </li>

  <li class="nav-item"><a class="nav-link" href="#">HOME</a></li>
  <li class="nav-item"><a class="nav-link" href="#">ABOUT</a></li>
  <li class="nav-item"><a class="nav-link" href="#">CONTACT</a></li>
  <li class="nav-item"><a class="nav-link" href="#">STORES</a></li>
  <li class="nav-item"><a class="nav-link" href="#">FEEDBACK</a></li>
</ul>


      <!-- Right Side Icons -->
      <div class="navbar-icons d-flex">
        <i class="bi bi-search"></i>
        <i class="bi bi-cart"></i>
        <i class="bi bi-person"></i>
      </div>
    </div>
  </nav>


<section class="men-section" style="background-color: #ffe6f0;">
  <div class="container-fluid">
    <!-- Breadcrumb -->
    <ul class="d-flex align-items-center list-unstyled mb-3 flex-wrap" style="margin-left: 30px;">
      <li>
        <a href="#" class="text-black text-decoration-none d-flex align-items-center">
          HOME <i class="bi bi-chevron-right mx-2"></i>
        </a>
      </li>
      <li>
        <a href="#" class="text-black text-decoration-none d-flex align-items-center">
          SHOP <i class="bi bi-chevron-right mx-2"></i>
        </a>
      </li>
    </ul>
  </div>

  <!-- Section Content -->
  <div class="container-fluid" style="padding: 30px; padding-top: 0px;">
    <div class="row align-items-start justify-content-center g-4">

      <!-- Left Column (3 Small Images) -->
      <div class="col-12 col-md-2 d-flex flex-md-column gap-3 order-2 order-md-1 justify-content-center small-images">
        <img src="images/4a91b326375fe0e2a86cba5cfb750600ed1fcdb4.jpg" 
             alt="Men Image 1" class="img-fluid custom-img shadow-box rounded">
        <img src="images/4a91b326375fe0e2a86cba5cfb750600ed1fcdb4.jpg" 
             alt="Men Image 2" class="img-fluid custom-img shadow-box rounded">
        <img src="images/4a91b326375fe0e2a86cba5cfb750600ed1fcdb4.jpg" 
             alt="Men Image 3" class="img-fluid custom-img shadow-box rounded">
      </div>

      <!-- Middle Column (Large Image) -->
      <div class="col-12 col-md-4 text-center order-1 order-md-2">
        <img src="images/96410990a55ab28ddf7b3a3a69844b8c4a976597.jpg" 
             alt="Men Image 2" 
             class="img-fluid custom-img-large shadow-box rounded main-image">
      </div>

      <!-- Right Column (Text) -->
      <div class="col-12 col-md-6 order-3 text-center text-md-start">
        <h2 class="text-black fw-bold mb-3 mt-4">Premium Quality Abayas</h2>

        <!-- Ratings -->
        <div class="d-flex align-items-center justify-content-center justify-content-md-start mb-3">
          <div class="me-2">
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-half text-warning"></i>
          </div>
          <div class="text-muted">4.5/5</div>
        </div>

        <!-- Price -->
        <div class="mb-3 d-flex align-items-center justify-content-center justify-content-md-start gap-3 flex-wrap">
          <span class="fs-4 fw-bold">$260</span>
          <span class="fs-5 text-muted text-decoration-line-through">$300</span>
         <button class="discount-badge btn btn-sm btn-danger">-40%</button>
        </div>

        <!-- Product Description -->
        <p class="text-black mb-4">
          Discover our latest abayas collection — elegant designs crafted with premium fabrics for comfort and style. Perfect for every occasion.
        </p>
        <div style="height: 1px; background-color: black;"></div>

        <!-- Select Colors -->
        <div class="mb-4 mt-4">
          <h5>Select Colors</h5>
          <div class="d-flex justify-content-center justify-content-md-start gap-2 mt-2">
            <div class="color-circle selected d-flex align-items-center justify-content-center" style="background:#4F4631;">
              <i class="bi bi-check text-white"></i>
            </div>
            <div class="color-circle" style="background:#314F4A;"></div>
            <div class="color-circle" style="background:#31344F;"></div>
          </div>
        </div>
        <div style="height: 1px; background-color: black;"></div>

        <!-- Choose Size -->
        <div class="mb-4 mt-4">
          <h5>Choose Size</h5>
          <div class="d-flex justify-content-center justify-content-md-start gap-3 mt-2 flex-wrap">
            <button class="btn btn-outline-dark btn-size">Small</button>
            <button class="btn btn-outline-dark btn-size">Medium</button>
            <button class="btn btn-dark btn-size">Large</button>
            <button class="btn btn-outline-dark btn-size">X-Large</button>
          </div>
        </div>

        <!-- Quantity Selector -->
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center justify-content-md-start gap-3">
          <div class="quantity-selector d-flex align-items-center">
          <button class="btn btn-outline-dark qty-btn">-</button>
          <input type="number" value="1" min="1" class="qty-input form-control text-center" style="width: 60px;">
          <button class="btn btn-outline-dark qty-btn">+</button>
        </div>
          <button class="btn btn-dark add-cart-btn flex-grow-1" style="border-radius: 30px;">Add to Cart</button>
        </div>
      </div>
    </div>
  </div>

 
</section>

<section class="mid py-3" style="background-color: #ffe6f0;">
  <div class="container d-flex justify-content-between">
    <!-- Product Details -->
    <div class="tab-item text-center">
      <h5 class="fw-bold mb-1 "style="color: #8b8989;">Product Details</h5>
      <div class="tab-line-div mt-3"></div>
    </div>

    <!-- Rating & Reviews -->
    <div class="tab-item text-center">
      <h5 class="fw-bold text-dark mb-1">Rating & Reviews</h5>
      <div class="tab-line mt-3"></div>
    </div>

    <!-- FAQs -->
    <div class="tab-item text-center">
      <h5 class="fw-bold mb-1" style="color: #8b8989;">FAQs</h5>
      <div class="tab-line-div mt-3"></div>
    </div>
  </div>
</section>
<section style="background: #ffe6f0;">
  <div class="container py-3">
    <div class="row align-items-center" style="width: 90%; margin: auto;">

      <!-- Left: Reviews Title -->
      <div class="col-12 col-md-4 text-center text-md-start mb-3 mb-md-0">
        <h5 class="mb-0 fw-bold">
          All Reviews <span class="text-muted fw-normal">(451)</span>
        </h5>
      </div>

      <!-- Right: Controls -->
      <div class="col-12 col-md-8">
        <div class="d-flex flex-wrap justify-content-center justify-content-md-end align-items-center gap-2">

          <!-- Filter Button -->
          <button class="btn d-flex align-items-center justify-content-center"
                  style="width:40px; height:40px; border-radius:50%; padding:0; border:none; background-color:white; color:black;">
            <i class="bi bi-sliders2-vertical"></i>
          </button>

          <!-- Latest Dropdown -->
          <div class="dropdown">
            <button class="btn d-flex align-items-center justify-content-center"
                    style="border:none; background:none; font-weight:500; color:black;" 
                    type="button" id="latestDropdown" data-bs-toggle="dropdown" aria-expanded="false">
              LATEST <i class="bi bi-chevron-down ms-1"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="latestDropdown">
              <li><a class="dropdown-item" href="#">Latest</a></li>
              <li><a class="dropdown-item" href="#">Oldest</a></li>
              <li><a class="dropdown-item" href="#">Top Rated</a></li>
            </ul>
          </div>

          <!-- Write a Review Button -->
          <button class="btn review-btn"
                  style="border-radius:30px; font-weight:bold; background-color:black; border:none; color:white;">
            Write a Review
          </button>

        </div>
      </div>
    </div>
  </div>
</section>


<section class="reviews-section mt-0" style="background: #ffe6f0;">
  <div class="container-fluid" style="width: 90%;">
    <div class="row g-3"> 

      <!-- Card 1 -->
      <div class="col-12 col-md-6">
        <div class="review-card p-3 border h-100" style="background: #ffe6f0; border-radius: 30px;">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="d-flex align-items-center gap-1">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-half text-warning"></i>
              <span class="ms-2">(4.5)</span>
            </div>
            <button class="btn btn-sm btn-outline-secondary p-1 border-0">
              <i class="bi bi-three-dots"></i>
            </button>
          </div>
          <div class="mb-2">
            <span class="fw-bold">Samantha D. <i class="bi bi-check-circle-fill text-success"></i></span>
          </div>
          <p class="mb-2" style="font-size:0.95rem; line-height:1.4;">
            "I absolutely love this t-shirt! The design is unique and the fabric feels so comfortable."
          </p>
          <p class="text-muted mb-0" style="font-size:0.85rem;">Posted on August 16, 2023</p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-12 col-md-6">
        <div class="review-card p-3 border h-100" style="background: #ffe6f0; border-radius: 30px;">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="d-flex align-items-center gap-1">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-half text-warning"></i>
              <span class="ms-2">(4.5)</span>
            </div>
            <button class="btn btn-sm btn-outline-secondary p-1 border-0">
              <i class="bi bi-three-dots"></i>
            </button>
          </div>
          <div class="mb-2">
            <span class="fw-bold">John K. <i class="bi bi-check-circle-fill text-success"></i></span>
          </div>
          <p class="mb-2" style="font-size:0.95rem; line-height:1.4;">
            "High quality and comfortable. The fabric is soft and fits perfectly!"
          </p>
          <p class="text-muted mb-0" style="font-size:0.85rem;">Posted on August 15, 2023</p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-12 col-md-6">
        <div class="review-card p-3 border h-100" style="background: #ffe6f0; border-radius: 30px;">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="d-flex align-items-center gap-1">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-half text-warning"></i>
              <span class="ms-2">(4.5)</span>
            </div>
            <button class="btn btn-sm btn-outline-secondary p-1 border-0">
              <i class="bi bi-three-dots"></i>
            </button>
          </div>
          <div class="mb-2">
            <span class="fw-bold">Alice M. <i class="bi bi-check-circle-fill text-success"></i></span>
          </div>
          <p class="mb-2" style="font-size:0.95rem; line-height:1.4;">
            "Amazing design and very comfortable to wear. Highly recommend!"
          </p>
          <p class="text-muted mb-0" style="font-size:0.85rem;">Posted on August 14, 2023</p>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-12 col-md-6">
        <div class="review-card p-3 border h-100" style="background: #ffe6f0; border-radius: 30px;">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="d-flex align-items-center gap-1">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-half text-warning"></i>
              <span class="ms-2">(4.5)</span>
            </div>
            <button class="btn btn-sm btn-outline-secondary p-1 border-0">
              <i class="bi bi-three-dots"></i>
            </button>
          </div>
          <div class="mb-2">
            <span class="fw-bold">Michael B. <i class="bi bi-check-circle-fill text-success"></i></span>
          </div>
          <p class="mb-2" style="font-size:0.95rem; line-height:1.4;">
            "Great quality, fast shipping. I will order again."
          </p>
          <p class="text-muted mb-0" style="font-size:0.85rem;">Posted on August 13, 2023</p>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="col-12 col-md-6">
        <div class="review-card p-3 border h-100" style="background: #ffe6f0; border-radius: 30px;">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="d-flex align-items-center gap-1">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-half text-warning"></i>
              <span class="ms-2">(4.5)</span>
            </div>
            <button class="btn btn-sm btn-outline-secondary p-1 border-0">
              <i class="bi bi-three-dots"></i>
            </button>
          </div>
          <div class="mb-2">
            <span class="fw-bold">Emma R. <i class="bi bi-check-circle-fill text-success"></i></span>
          </div>
          <p class="mb-2" style="font-size:0.95rem; line-height:1.4;">
            "Love the fabric and the fit. Exactly as described."
          </p>
          <p class="text-muted mb-0" style="font-size:0.85rem;">Posted on August 12, 2023</p>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="col-12 col-md-6">
        <div class="review-card p-3 border h-100" style="background: #ffe6f0; border-radius: 30px;">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="d-flex align-items-center gap-1">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-half text-warning"></i>
              <span class="ms-2">(4.5)</span>
            </div>
            <button class="btn btn-sm btn-outline-secondary p-1 border-0">
              <i class="bi bi-three-dots"></i>
            </button>
          </div>
          <div class="mb-2">
            <span class="fw-bold">David S. <i class="bi bi-check-circle-fill text-success"></i></span>
          </div>
          <p class="mb-2" style="font-size:0.95rem; line-height:1.4;">
            "Excellent product! Fits perfectly and very stylish."
          </p>
          <p class="text-muted mb-0" style="font-size:0.85rem;">Posted on August 11, 2023</p>
        </div>
      </div>

    </div>

<div class="text-center">
  <button class="btn btn-costum"
          style="border-radius:30px; font-weight:bold; background-color:#ffe6f0; border: solid 1px black; color:black;">
    Load More Reviews
  </button>
</div>


  </div>
</section>
<section class="last-section py-5">
  <div class="container">
    
    <!-- Section Header -->
    <div class="section-header text-center mb-4">
      <h2 class="m-0">You might also like</h2>
    </div>

    <!-- Cards Grid -->
    <div class="row g-3 justify-content-center">

      <!-- Card 1 -->
      <div class="col-6 col-md-4 col-lg-3">
        <div class="collection-card text-dark p-2 border rounded bg-white h-100">
          <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Elegant Dress" class="img-fluid rounded mb-2">
          <p class="fw-bold mb-1">Elegant Dress</p>
          
          <!-- Stars -->
          <div class="d-flex align-items-center gap-1 mb-2">
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-half text-warning"></i>
            <span class="ms-2">(4.5)</span>
          </div>

          <!-- Price & Discount -->
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="fs-5 fw-bold">$260</span>
            <span class="fs-6 text-muted text-decoration-line-through">$300</span>
            <button class="discount-badge btn btn-sm btn-danger">-40%</button>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-6 col-md-4 col-lg-3">
        <div class="collection-card text-dark p-2 border rounded bg-white h-100">
          <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Elegant Dress" class="img-fluid rounded mb-2">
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

      <!-- Card 3 -->
      <div class="col-6 col-md-4 col-lg-3">
        <div class="collection-card text-dark p-2 border rounded bg-white h-100">
          <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Elegant Dress" class="img-fluid rounded mb-2">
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

      <!-- Card 4 -->
      <div class="col-6 col-md-4 col-lg-3">
        <div class="collection-card text-dark p-2 border rounded bg-white h-100">
          <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Elegant Dress" class="img-fluid rounded mb-2">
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
  </div>
</section>


<section class="litel py-4" style="background-color: #ffe6f0;">
  <div class="container">
    <div class="row justify-content-center align-items-center bg-black text-center text-md-start" 
         style="border-radius: 15px; padding: 30px;">
      
      <!-- Left Column -->
      <div class="col-12 col-md-6 mb-3 mb-md-0">
        <h4 class="fw-bold text-uppercase text-md-start text-center" style="color: gold;">
          STAY UPTO DATE ABOUT <br> LATEST OFFERS
        </h4>
      </div>

      <!-- Right Column -->
      <div class="col-12 col-md-4 d-flex flex-column align-items-center align-items-md-end">
        
        <!-- Email Button -->
        <button class="btn d-flex align-items-center justify-content-center gap-2 w-75 mb-2" 
                style="background-color: white; color: black; border-radius: 30px; border: 1px solid #000;">
          <i class="bi bi-envelope-fill"></i>
          Enter your email address
        </button>

        <!-- Subscribe Button -->
        <button class="btn w-75" 
                style="background-color: gold; color: black; border-radius: 30px; border: 1px solid #000;">
          Subscribe to Newsletter
        </button>
      </div>
      
    </div>
  </div>
</section>


 @include('master.footer')


  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/script.js') }}"></script>

</script>
</body>
</html>
