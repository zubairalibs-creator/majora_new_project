<!DOCTYPE html>
<html lang="en">
<head>
@include('master.header')
<style>
    .color-circle {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        cursor: pointer;
        border: 2px solid transparent;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .color-circle.selected {
        border: 2px solid black;
    }
    .btn-size.active {
        background-color: black !important;
        color: white !important;
    }
    .tab-line-div {
        height: 3px;
        width: 0;
        background-color: black;
        transition: width 0.3s;
    }
    .tab-item.active .tab-line-div {
        width: 100%;
    }
    .collection-card:hover {
      transform: translateY(-5px);
    }

    .collection-card .product-image {
      width: 100%;
      height: 250px; /* 👈 fixed height for uniform cards */
      object-fit: cover;
      border-radius: 10px;
      transition: transform 0.3s ease;
    }

    .collection-card:hover .product-image {
      transform: scale(1.05);
    }

    @media (max-width: 768px) {
      .collection-card .product-image {
        height: 200px; /* smaller height for mobile */
      }
    }
</style>
</head>
<body>

  <!-- Navbar -->
 @include('master.navbar')


<section class="men-section" style="background-color: #ffe6f0;">
  <div class="container-fluid">
    <!-- Breadcrumb -->
    <ul class="d-flex align-items-center list-unstyled mb-3 flex-wrap" style="margin-left: 30px;">
      <li>
        <a href="{{ route('home.index')}}" class="text-black text-decoration-none d-flex align-items-center">
          HOME <i class="bi bi-chevron-right mx-2"></i>
        </a>
      </li>
      @foreach($product->categories as $category)
      <li>
        <a href="{{ route('home.category', $category->id) }}" class="text-black text-decoration-none d-flex align-items-center">
          {{ $category->category }} <i class="bi bi-chevron-right mx-2"></i>
        </a>
      </li>
      @endforeach
      <li class="text-muted">{{ $product->title }}</li>
    </ul>
  </div>

  @if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
  @endif

  <!-- Section Content -->
  <div class="container-fluid" style="padding: 30px; padding-top: 0px;">
    <div class="row align-items-start justify-content-center g-4">

      <!-- Left Column (3 Small Images) -->
      <div class="col-12 col-md-2 d-flex flex-md-column gap-3 order-2 order-md-1 justify-content-center small-images">
        <img src="{{ asset($product->variant_image) }}" 
          alt="{{ $product->title }}" 
          class="img-fluid" 
          style="border-radius: 10px;">
      </div>

      <!-- Middle Column (Large Image) -->
      <div class="col-12 col-md-4 text-center order-1 order-md-2">
        <img src="{{ asset($product->variant_image) }}" 
          alt="{{ $product->title }}" 
          class="img-fluid" 
          style="border-radius: 10px;">
      </div>


      <!-- Right Column (Text) -->
      <div class="col-12 col-md-6 order-3 text-center text-md-start">
        <h2 class="text-black fw-bold mb-3 mt-4">{{ $product->title }}</h2>

        <!-- Ratings -->
        <div class="d-flex align-items-center justify-content-center justify-content-md-start mb-3">
          <div class="me-2">
            @for($i=1; $i<=5; $i++)
                <i class="bi bi-star-fill text-warning"></i>
            @endfor
          </div>
          <div class="text-muted">4.5/5</div>
        </div>

        <!-- Price -->
        <div class="mb-3 d-flex align-items-center justify-content-center justify-content-md-start gap-3 flex-wrap">
          <span class="fs-4 fw-bold">${{ $product->price }}</span>
          @if($product->old_price)
            <span class="fs-5 text-muted text-decoration-line-through">${{ $product->old_price }}</span>
            <button class="discount-badge btn btn-sm btn-danger">
              -{{ round((($product->old_price - $product->price)/$product->old_price)*100) }}%
            </button>
          @endif
        </div>

        <!-- Product Description -->
        <p class="text-black mb-4">
          {{ $product->description }}
        </p>
        <div style="height: 1px; background-color: black;"></div>

        @if($product->variants->count() > 0)
          <div class="mb-4 mt-4">
            <h5 class="fount">Select Color</h5>
            <div class="d-flex flex-wrap gap-2 mt-2">
              @foreach($product->variants->unique('color') as $variant)
                <div class="color-circle" 
                    style="background-color: {{ $variant->color }};" 
                    data-color="{{ $variant->color }}">
                </div>
              @endforeach
            </div>
          </div>

          <div class="mb-4 mt-4">
            <h5 class="fount">Select Size</h5>
            <div class="d-flex flex-wrap gap-2 mt-2">
              @foreach($product->variants->unique('size') as $variant)
                <button type="button" 
                        class="btn btn-outline-dark btn-size" 
                        data-size="{{ $variant->size }}">
                  {{ $variant->size }}
                </button>
              @endforeach
            </div>
          </div>
        @endif

        <!-- Quantity Selector -->
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center justify-content-md-start gap-3">
          <div class="quantity-selector d-flex align-items-center">
            <button type="button" class="btn btn-outline-dark qty-btn" data-action="decrement">-</button>
            <input type="number" name="quantity" value="1" min="1" class="qty-input text-center" style="width: 60px;">
            <button type="button" class="btn btn-outline-dark qty-btn" data-action="increment">+</button>
          </div>
          <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-grow-1">
            @csrf
            <input type="hidden" name="quantity" class="form-qty" value="1">
            <input type="hidden" name="color" id="selectedColor" value="{{ $product->variants->first()->color ?? '' }}">
            <input type="hidden" name="size" id="selectedSize">
            <button type="submit" class="btn btn-dark add-cart-btn flex-grow-1" style="border-radius: 30px;">Add to Cart</button>
          </form>
        </div>
      </div>
    </div>
  </div>

 
</section>

<section class="mid py-3" style="background-color: #ffe6f0;">
  <div class="container d-flex justify-content-between">
    <!-- Tabs -->
    <div class="tab-item text-center " data-tab="details">
      <h5 class="fw-bold mb-1 fount">Product Details</h5>
      <div class="tab-line-div mt-3"></div>
    </div>

    <div class="tab-item text-center" data-tab="reviews">
      <h5 class="fw-bold mb-1 fount">Rating & Reviews</h5>
      <div class="tab-line-div mt-3"></div>
    </div>

    <div class="tab-item text-center" data-tab="faqs">
      <h5 class="fw-bold mb-1 fount">FAQs</h5>
      <div class="tab-line-div mt-3"></div>
    </div>
  </div>
</section>
<section style="background: #ffe6f0;">
  <div class="container py-3">
    <div class="row align-items-center" style="width: 90%; margin: auto;">

      <!-- Left: Reviews Title -->
      <div class="col-12 col-md-4 text-center text-md-start mb-3 mb-md-0">
        <h5 id="sectionTitle" class="mb-0 fw-bold fount">
          All Reviews <span id="sectionCount" class="text-muted fw-normal">(451)</span>
        </h5>
      </div>

      <!-- Right: Controls -->
      <div class="col-12 col-md-8">
        <div class="d-flex flex-wrap justify-content-center justify-content-md-end align-items-center gap-2">

          <!-- Filter Button -->
          <button class="btn d-flex align-items-center justify-content-center"
                  style="width:40px; height:40px; border-radius:50%; padding:0; border:none; background-color:white; color:black;"
                  data-bs-toggle="modal" data-bs-target="#filterModal">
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
                  style="border-radius:30px; font-weight:bold; background-color:black; border:none; color:white;"
                  data-bs-toggle="modal" data-bs-target="#reviewModal">
            Write a Review
          </button>

        </div>
      </div>
    </div>
  </div>
</section>

<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:20px;">
      <div class="modal-header">
        <h5 class="fount modal-title" id="filterModalLabel">Filter Reviews</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <!-- Rating Filter -->
        <h6>Filter by Rating</h6>
        <div class="d-flex flex-wrap gap-2 mt-2">
          <button class="btn btn-outline-dark rating-filter" data-rating="5">5 <i class="bi bi-star-fill text-warning"></i></button>
          <button class="btn btn-outline-dark rating-filter" data-rating="4">4 <i class="bi bi-star-fill text-warning"></i></button>
          <button class="btn btn-outline-dark rating-filter" data-rating="3">3 <i class="bi bi-star-fill text-warning"></i></button>
          <button class="btn btn-outline-dark rating-filter" data-rating="2">2 <i class="bi bi-star-fill text-warning"></i></button>
          <button class="btn btn-outline-dark rating-filter" data-rating="1">1 <i class="bi bi-star-fill text-warning"></i></button>
        </div>

        <hr>

        <!-- Date Sorting -->
        <h6 class="fount">Sort By</h6>
        <select class="form-select mt-2" id="sortSelect">
          <option value="latest">Latest</option>
          <option value="oldest">Oldest</option>
          <option value="top">Top Rated</option>
        </select>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-dark apply-filter-btn">Apply Filter</button>
      </div>
    </div>
  </div>
</div>

<!-- Write Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:20px;">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="reviewModalLabel">Write a Review</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        @auth
        <form action="{{ route('review.store', $product->id) }}" method="POST">
          @csrf
          <div class="mb-3">
            <label class="form-label fw-bold">Rating</label>
            <div class="d-flex gap-1">
              @for($i = 1; $i <= 5; $i++)
                <input type="radio" name="rating" id="modalRating{{ $i }}" value="{{ $i }}" class="d-none">
                <label for="modalRating{{ $i }}" style="cursor:pointer;">
                  <i class="bi bi-star fs-4 text-secondary modal-rating-star" data-value="{{ $i }}"></i>
                </label>
              @endfor
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Your Review</label>
            <textarea name="review" class="form-control" rows="3" placeholder="Write your review..." required></textarea>
          </div>

          <button type="submit" class="btn btn-dark w-100 rounded-pill">Submit Review</button>
        </form>
        @else
          <p class="text-center">Please <a href="{{ route('login') }}" class="fw-bold">login</a> to write a review.</p>
        @endauth
      </div>
    </div>
  </div>
</div>

<!-- Product Details Section -->
<section class="product-details-section mt-0" style="background: #ffe6f0; display:none;">
  <div class="container-fluid" style="width: 90%;">
    <div class="row g-3">

      @php
        $details = [
          'Process' => $product->process,
          'Variety' => $product->variety,
          'Length' => $product->length,
          'Width' => $product->width,
          'Height' => $product->height,
          'Description' => $product->description,
        ];
      @endphp

      @foreach($details as $title => $value)
        @if($value)
          <div class="col-12 col-md-6">
            <div class="detail-card p-3 border h-100" style="background: #ffe6f0; border-radius: 30px;">
              <h5 class="fount fw-bold mb-2">{{ $title }}</h5>
              <p style=" fount font-size:0.95rem; line-height:1.4;">{{ $value }}</p>
            </div>
          </div>
        @endif
      @endforeach

    </div>
  </div>
</section>

<!-- Reviews Section -->
<section class="reviews-section mt-0" style="background: #ffe6f0; display:none;">
  <div class="container-fluid" style="width: 90%;">
    <div class="row g-3">
      @forelse($product->reviews as $review)
      <div class="col-12 col-md-6">
        <div class="review-card p-3 border h-100"
             style="background:#ffe6f0; border-radius:30px;"
             data-rating="{{ $review->rating }}"
             data-date="{{ $review->created_at->format('Y-m-d') }}">

          <!-- Stars + Dropdown -->
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="d-flex align-items-center gap-1">
              @for($i = 1; $i <= 5; $i++)
                <i class="bi bi-star{{ $i <= $review->rating ? '-fill text-warning' : '' }}"></i>
              @endfor
              <span class="ms-2">({{ $review->rating }})</span>
            </div>
            <button class="btn btn-sm btn-outline-secondary p-1 border-0">
              <i class="bi bi-three-dots"></i>
            </button>
          </div>

          <!-- Reviewer -->
          <div class="mb-2">
            <span class="fw-bold">
              {{ $review->user->FName ?? 'Guest' }} {{ $review->user->LName ?? '' }}
              <i class="bi bi-check-circle-fill text-success"></i>
            </span>
          </div>

          <!-- Review Text -->
          <p class="fount mb-2" style="font-size:0.95rem; line-height:1.4;">
            "{{ $review->review }}"
          </p>

          <!-- Date -->
          <p class=" fount text-muted mb-0" style="font-size:0.85rem;">
            Posted on {{ $review->created_at->format('F d, Y') }}
          </p>
        </div>
      </div>
      @empty
        <div class="col-12 text-center">
          <p class="fount">No reviews yet. Be the first to write one!</p>
        </div>
      @endforelse
    </div>

    {{-- Load More --}}
    @if($product->reviews->count() > 6)
    <div class="text-center pt-4">
      <button class="btn btn-costum"
        style="border-radius:30px; font-weight:bold; background-color:#ffe6f0; border:1px solid black; color:black;">
        Load More Reviews
      </button>
    </div>
    @endif
  </div>
</section>


<!-- FAQs Section -->
@if($product->faqs->count() > 0)
<section class="faqs-section mt-0" style="background: #ffe6f0;">
  <div class="container-fluid" style="width: 90%;">
    <div class="row g-3">
      @foreach($product->faqs as $faq)
        <div class="col-12">
          <div class="faq-card p-3 border h-100" style="background: #ffe6f0; border-radius: 30px;">
            <h5 class="  fount fw-bold mb-2">{{ $faq->question }}</h5>
            <p style="fount font-size:0.95rem; line-height:1.4;">{{ $faq->answer }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

<!-- Categrpoy related Products -->
<section class="last-section py-5" style="background-color:#ffe6f0;">
  <div class="container">
    
    <div class="section-header text-center mb-4">
      <h2 class="m-0  fount">You might also like</h2>
    </div>

    <div class="row g-3 justify-content-center">
      @forelse($relatedProducts as $related)
        <div class="col-6 col-md-4 col-lg-3">
          <div class="collection-card text-dark p-3 border rounded shadow-sm h-100 d-flex flex-column align-items-center text-center" style="transition: transform 0.3s;">
            <a href="{{ route('home.product', $related->id) }}" class="d-block w-100 mb-2" style="overflow:hidden; border-radius:10px;">
              <img src="{{ asset($related->variant_image ?? 'images/default.jpg') }}" 
                   alt="{{ $related->title }}" class="img-fluid product-image">
            </a>
            <p class="fw-bold mb-1">{{ $related->title }}</p>

            <div class="d-flex align-items-center justify-content-center gap-1 mb-2">
              @for($i=1; $i<=5; $i++)
                <i class="bi bi-star{{ $i <= round($related->reviews->avg('rating') ?? 0) ? '-fill text-warning' : '' }}"></i>
              @endfor
              <span class="ms-2">({{ number_format($related->reviews->avg('rating') ?? 0, 1) }})</span>
            </div>

            <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap mt-auto">
              <span class="fs-5 fw-bold">${{ $related->price }}</span>
              @if($related->old_price)
                <span class="fs-6 text-muted text-decoration-line-through">${{ $related->old_price }}</span>
                <button class="discount-badge btn btn-sm btn-danger">
                  -{{ round((($related->old_price - $related->price)/$related->old_price)*100) }}%
                </button>
              @endif
            </div>
          </div>
        </div>
      @empty
        <p class="text-center">No related products found.</p>
      @endforelse
    </div>

  </div>
</section>



<!-- second last footer section -->
<section class="litel py-4" style="background-color: #ffe6f0;">
  <div class="container">
    <div class="row justify-content-center align-items-center bg-black text-center text-md-start"
      style="border-radius: 15px; padding: 30px;">

      <!-- Left Column -->
      <div class="col-12 col-md-6 mb-3 mb-md-0">
        <h4 class=" fount fw-bold text-uppercase text-md-start text-center" style="color: gold;">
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


  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/script.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

  // ================== QUANTITY HANDLING ==================
  const qtyInput = document.querySelector('.qty-input');
  const formQty = document.querySelector('.form-qty');
  const incrementBtn = document.querySelector('.qty-btn[data-action="increment"]');
  const decrementBtn = document.querySelector('.qty-btn[data-action="decrement"]');

  if (incrementBtn && decrementBtn) {
    incrementBtn.addEventListener('click', () => {
      qtyInput.value = parseInt(qtyInput.value) + 1;
      formQty.value = qtyInput.value;
    });

    decrementBtn.addEventListener('click', () => {
      if (parseInt(qtyInput.value) > 1) {
        qtyInput.value = parseInt(qtyInput.value) - 1;
        formQty.value = qtyInput.value;
      }
    });

    qtyInput.addEventListener('input', () => {
      if (parseInt(qtyInput.value) < 1) qtyInput.value = 1;
      formQty.value = qtyInput.value;
    });
  }

  // ================== SIZE SELECTION ==================
  const sizeButtons = document.querySelectorAll('.btn-size');
  const selectedSizeInput = document.getElementById('selectedSize');

  sizeButtons.forEach(btn => {
    btn.addEventListener('click', function() {
      // Remove previous active state
      sizeButtons.forEach(b => b.classList.remove('active'));
      // Mark current button active
      this.classList.add('active');
      // Store selected size in hidden input
      selectedSizeInput.value = this.textContent.trim();
    });
  });

  // ================== COLOR SELECTION ==================
  const colorCircles = document.querySelectorAll('.color-circle');
  const selectedColorInput = document.getElementById('selectedColor');

  colorCircles.forEach(circle => {
    circle.addEventListener('click', function() {
      colorCircles.forEach(c => {
        c.classList.remove('selected');
        c.innerHTML = '';
      });
      this.classList.add('selected');
      this.innerHTML = '<i class="bi bi-check text-white"></i>';
      selectedColorInput.value = this.style.background; // store selected color
    });
  });

  // ================== TABS HANDLING (DETAILS / REVIEWS / FAQ) ==================
  const tabs = document.querySelectorAll('.tab-item');
  const details = document.querySelector('.product-details-section');
  const reviews = document.querySelector('.reviews-section');
  const faqs = document.querySelector('.faqs-section');
  const sectionTitle = document.getElementById('sectionTitle');
  const sectionCount = document.getElementById('sectionCount');

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      // Hide all content sections
      details.style.display = 'none';
      reviews.style.display = 'none';
      faqs.style.display = 'none';

      // Reset tabs
      tabs.forEach(t => t.classList.remove('active'));
      tabs.forEach(t => t.querySelector('h5').style.color = '#8b8989');

      // Determine which tab was clicked
      const selected = tab.getAttribute('data-tab');

      if (selected === 'details') {
        details.style.display = 'block';
        sectionTitle.textContent = 'Product Details';
        sectionCount.textContent = ''; // hide count for details
      } else if (selected === 'reviews') {
        reviews.style.display = 'block';
        sectionTitle.textContent = 'All Reviews';
        sectionCount.textContent = `(${reviews.querySelectorAll('.review-card').length})`;
      } else if (selected === 'faqs') {
        faqs.style.display = 'block';
        sectionTitle.textContent = 'FAQs';
        sectionCount.textContent = `(${faqs.querySelectorAll('.faq-card').length})`;
      }

      // Mark clicked tab active
      tab.classList.add('active');
      tab.querySelector('h5').style.color = 'black';
    });
  });

  // Show product details by default
  if (tabs.length > 0) tabs[0].click();

  // ================== REVIEWS FILTER ==================
  const applyFilterBtn = document.querySelector('.apply-filter-btn');
  let selectedRating = null;

  if (applyFilterBtn) {
    document.querySelectorAll('.rating-filter').forEach(btn => {
      btn.addEventListener('click', function() {
        document.querySelectorAll('.rating-filter').forEach(b => b.classList.remove('btn-dark'));
        this.classList.add('btn-dark');
        selectedRating = this.getAttribute('data-rating');
      });
    });

    applyFilterBtn.addEventListener('click', function() {
      const sort = document.getElementById('sortSelect').value;
      alert(`✅ Filter Applied:\nRating: ${selectedRating || 'Any'}\nSort: ${sort}`);
      const modal = bootstrap.Modal.getInstance(document.getElementById('filterModal'));
      modal.hide();
    });
  }

  // ================== DROPDOWN SORT ==================
  const latestDropdown = document.getElementById('latestDropdown');
  const reviewsContainer = document.querySelector('.reviews-section .row');
  if (latestDropdown && reviewsContainer) {
    const dropdownItems = latestDropdown.nextElementSibling.querySelectorAll('.dropdown-item');
    dropdownItems.forEach(item => {
      item.addEventListener('click', function(e) {
        e.preventDefault();
        const sortType = this.textContent.toLowerCase();
        const reviewCards = Array.from(reviewsContainer.querySelectorAll('.review-card'));
        reviewCards.sort((a, b) => {
          if (sortType === 'latest') {
            return new Date(b.dataset.date) - new Date(a.dataset.date);
          } else if (sortType === 'oldest') {
            return new Date(a.dataset.date) - new Date(b.dataset.date);
          } else if (sortType === 'top rated') {
            return parseFloat(b.dataset.rating) - parseFloat(a.dataset.rating);
          }
        });
        reviewCards.forEach(card => reviewsContainer.appendChild(card));
      });
    });
  }

  // ================== MODAL STAR RATING ==================
  const modalStars = document.querySelectorAll('.modal-rating-star');
  modalStars.forEach(star => {
    star.addEventListener('click', function() {
      const ratingValue = this.getAttribute('data-value');
      modalStars.forEach(s => s.classList.remove('text-warning'));
      for (let i = 0; i < ratingValue; i++) {
        modalStars[i].classList.add('text-warning');
      }
      document.getElementById(`modalRating${ratingValue}`).checked = true;
    });
  });

});
</script>


</body>
</html>
