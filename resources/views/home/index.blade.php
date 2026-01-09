
<!DOCTYPE html>
<html lang="en">

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

@include('master.home_header')
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



<!-- ✅ Include Slick Slider (CDN) -->
<link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"
/>
<link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"
/>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>

<!-- Include jQuery and Slick Carousel (ensure these are loaded) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

  @include('master.header')
  <style>
    /* =============================================================
       HERO SECTION BASE STYLING
    ============================================================= */
    .hero-section {
      height: 130vh;
      display: flex;
      flex-direction: column;
      background: linear-gradient(#B1402A, #B1402A, #161616, #161616, #161616, #161616, #B1402A);
      
      overflow: hidden;
      position: relative;
      color: #fff;
    }

    /* Decorative header line */
    .header-line {
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      z-index: 1;
      opacity: 0.8;
    }

    /* Model Image */
    .hero-img {
      position: relative;
      z-index: 2;
      height: 100vh;
      width: 80%;
      object-fit: cover;
      margin-top: 57px;
      transform: scaleX(-1);
      border-top-left-radius: 60%;
      left: -15%;
    }

    /* Content */
    .hero-content {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      justify-content: center;
      height: 100%;
      padding-left: 4rem;
      position: relative;
      z-index: 3;
      left: -10%;
      font-weight: 400;
      margin-top: -5% !important;
    }

    .hero-content h1 {
      font-size: 120px !important;
      line-height: 1;
    }

    .elegant-text {
      letter-spacing: 4px;
    }

    .header-star {
      width: 60px;
      position: relative;
      top: -45px;
      z-index: 4;
    }

    /* Button */
    .hero-btn {
       position: relative;
      margin-top: 5% !important;
      background-color: #fff;
      color: #000;
      border-radius: 0 10px 0 10px !important;
      border: 1px solid #fff;
      transition: 0.3s ease;
       left: 12% !important;

    }

    .hero-btn:hover {
      background-color: #fff !important;
      color: #000 !important;
    }

    /* Indicators + Arrow */
    .indicators-wrapper {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 80%;
      margin-top: 2rem !important;
      position: relative;
      left: 18%;
    }

    .indicator {
      width: 14px;
      height: 14px;
      border: 1px solid #fff;
      transition: 0.3s;
      opacity: 0.6;
    }

    .indicator.active {
      background-color: #fff;
      opacity: 1;
    }

    .bi-arrow-down {
      transition: transform 0.4s ease;
      cursor: pointer;
    }

    .bi-arrow-down:hover {
      transform: translateY(6px);
    }

    /* =============================================================
       RESPONSIVE STYLES
    ============================================================= */
/* ✅ Tablets (577px – 992px) — IMAGE LEFT, H1 RIGHT */
@media (min-width: 577px) and (max-width: 992px) {

   .hero-section {
      height: 130vh;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      position: relative;
      color: #fff;
    }

    .header-line {
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      z-index: 1;
      opacity: 0.8;
    }

    .hero-img {
      position: relative;
      z-index: 2;
      height: 100vh;
      width: 40%;
      object-fit: cover;
      margin-top: 57px;
      transform: scaleX(-1);
      border-top-left-radius: 60%;
      left: -35%;
    }

    .hero-content {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      justify-content: center;
      height: 50%;
      padding-left: 4rem;
      position: relative;
      z-index: 3;
      left: 28%;
      font-weight: 400;
      top:-65%;
    }

    .hero-content h1 {
       font-size: 50px !important;
      line-height: 1;
    }

    .elegant-text {
      letter-spacing: 4px;
    }

    .header-star {
      width: 60px;
      position: relative;
      top: -45px;
      z-index: 4;
    }

    .hero-btn {
      margin-top: 10%;
      background-color: #fff;
      color: #000;
      border-radius: 0 10px 0 10px !important;
      border: 1px solid #fff;
      transition: 0.3s ease;
    }

    .hero-btn:hover {
      background-color: transparent;
      color: #fff;
    }

    .indicators-wrapper {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 80%;
      margin-top: 3rem;
      position: relative;
      left: 18%;
    }

    .indicator {
      width: 14px;
      height: 14px;
      border: 1px solid #fff;
      transition: 0.3s;
      opacity: 0.6;
    }

    .indicator.active {
      background-color: #fff;
      opacity: 1;
    }

    .bi-arrow-down {
      transition: transform 0.4s ease;
      cursor: pointer;
    }

    .bi-arrow-down:hover {
      transform: translateY(6px);
    }
}

/* ✅ DESKTOP (≥993px) — SAME AS TABLET (Image Left, H1 Right with same coordinates) */
@media (min-width: 993px) {

   .hero-section {
      height: 130vh !important;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      position: relative;
      color: #fff;
    }

    .header-line {
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      z-index: 1;
      opacity: 0.8;
    }

    .hero-img {
      position: relative;
      z-index: 2;
      height: 100vh;
      width: 80%;
      object-fit: cover;
      margin-top: 57px;
      transform: scaleX(-1);
      border-top-left-radius: 60%;
      left: -15%;
    }

    .hero-content {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      justify-content: center;
      height: 100%;
      padding-left: 4rem;
      position: relative;
      z-index: 3;
      left: -10%;
      font-weight: 400;
    }

    .hero-content h1 {
      font-size: 120px !important;
      line-height: 1;
    }

    .elegant-text {
      letter-spacing: 4px;
    }

    .header-star {
      width: 60px;
      position: relative;
      top: -45px;
      z-index: 4;
    }

    .hero-btn {
      margin-top: 10%;
      background-color: #fff;
      color: #000;
      border-radius: 0 10px 0 10px !important;
      border: 1px solid #fff;
      transition: 0.3s ease;
    }

    .hero-btn:hover {
      background-color: transparent;
      color: #fff;
    }

    .indicators-wrapper {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 80%;
      margin-top: 3rem;
      position: relative;
      left: 18%;
    }

    .indicator {
      width: 14px;
      height: 14px;
      border: 1px solid #fff;
      transition: 0.3s;
      opacity: 0.6;
    }

    .indicator.active {
      background-color: #fff;
      opacity: 1;
    }

    .bi-arrow-down {
      transition: transform 0.4s ease;
      cursor: pointer;
    }

    .bi-arrow-down:hover {
      transform: translateY(6px);
    }
}

@media (min-width: 768px){
  
   .hero-section {
      height: 130vh !important;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      position: relative;
      color: #fff;
    }

    .header-line {
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      z-index: 1;
      opacity: 0.8;
    }

    .hero-img {
      position: relative;
      z-index: 2;
      height: 110vh !important;
      width: 60% !important;
      object-fit: cover;
      margin-top: 57px;
      transform: scaleX(-1);
      border-top-left-radius: 60%;
      left: -15%;
    }

    .hero-content {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      justify-content: center;
      height: 100%;
      padding-left: 4rem;
      position: relative;
      z-index: 3;
      left: -10%;
      font-weight: 400;
    }

    .hero-content h1 {
      font-size: 120px !important;
      line-height: 1;
    }

    .elegant-text {
      letter-spacing: 4px;
    }

    .header-star {
      width: 60px;
      position: relative;
      top: -45px;
      z-index: 4;
    }

    .hero-btn {
      margin-top: 10%;
      background-color: #fff;
      color: #000;
      border-radius: 0 10px 0 10px !important;
      border: 1px solid #fff;
      transition: 0.3s ease;
    }

    .hero-btn:hover {
      background-color: transparent;
      color: #fff;
    }

    .indicators-wrapper {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 80%;
      margin-top: 3rem;
      position: relative;
      left: 18%;
    }

    .indicator {
      width: 14px;
      height: 14px;
      border: 1px solid #fff;
      transition: 0.3s;
      opacity: 0.6;
    }

    .indicator.active {
      background-color: #fff;
      opacity: 1;
    }

    .bi-arrow-down {
      transition: transform 0.4s ease;
      cursor: pointer;
    }

    .bi-arrow-down:hover {
      transform: translateY(6px);
    }

}


    /* ✅ Mobile Devices (≤576px) — STACK LAYOUT */
    @media (max-width: 576px) {
      .hero-section {
        height: auto;
        overflow: hidden;
        margin-top: -10px !important;
        padding-bottom: 0;
      }

      .hero-img {
        height: 70vh;
        margin-top: -8% !important;
        position: relative;
        width: 80% !important;
          border-top-left-radius: 70% !important;
      }


        .header-line {
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      z-index: 1;
      opacity: 0.8;
    }
  .hero-content {
    order: -1;
    display: flex;
    flex-direction: column;
    align-items: center; /* center horizontally */
    text-align: center;
    padding-left: 0;
    margin-top: 40px !important;
    margin-bottom: 1rem;
    font-size: 10px !important;
    left: auto; /* remove left shift */
    position: relative; /* make sure it's relative */
    left: 5% !important;
  }

  .hero-content h1 {
    font-size: 65px !important;
    line-height: 1;
    text-align: center;
    margin: 0 auto; /* ensure horizontal centering */
  }

      .hero-btn {
        position: absolute;
        top: 260%;
        left: 45% !important;
        transform: translateX(-50%);
      }

      .indicators-wrapper {
        position: absolute;
        top: 285%;
        left: 50%;
        transform: translateX(-50%);
        width: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;

      }

      .indicator {
        width: 12px;
        height: 12px;
        background: #fff;
        opacity: 0.5;
      }

      .indicator.active {
        opacity: 1;
      }

      .indicators-wrapper i {
        color: white;
        font-size: 1.8rem;
        margin-top: -25px;
         position: relative;
      left: 40%;

      }
        .header-star {
          width: 50px;
          position: relative;
          top: -40px;
          left:-55%;
          z-index: 4;
        }
    }

  
  .testimonials {
    background-color: #FDFBD4 !important;
  }

  .shadowed-testimonial {
    box-shadow: 6px -6px 22px rgba(0, 0, 0, 0.3);
    transition: transform 0.3s ease;
    border-radius: 50px;
    overflow: hidden;
  }

  .testimonial-image {
    height: 500px;
    overflow: hidden;
    position: relative;
    
  }

  .testimonial-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    position: relative;
  
  }

  .testimonial-content {
    background: #3C201B;
    color: #fff;
    height: 500px;
    padding: 2rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
  }

  .testimonial-content h2 {
    font-size: 32px;
    margin-bottom: 20px;
  }

  .testimonial-content p {
    font-size: 16px;
    margin-bottom: 15px;
  }

  .testimonials .indicator {
    width: 12px;
    height: 12px;
    background: #888;
    cursor: pointer;
    border-radius: 50px;
    transition: background 0.3s;
  }

  .testimonials .indicator.active {
    background: #fff;
  }

  /* ✅ Responsive Fix */
  @media (max-width: 768px) {
    .shadowed-testimonial {
      display: flex;
      flex-direction: column; /* image upar, text niche */
    }

    .testimonial-image,
    .testimonial-content {
      height: auto;
      width: 100%;
    }

    .testimonial-image img {
      height: 280px;
      object-fit: cover;
      position: relative;
      top: 30% !important;;
    }

    .testimonial-content {
      padding: 1.5rem;
    }

    .testimonial-content h2 {
      font-size: 24px;
    }

    .testimonial-content p {
      font-size: 14px;
    }
  }


.black-bar {
  background-color: #000;
  color: #fff;
  text-align: center;
}

.black-bar .icon {
  font-size: 28px;
  color: gold;
  margin-bottom: 5px;
}

.black-bar h2.small-heading {
  font-size: 14px;
  margin-bottom: 2px;
}

.black-bar p.small-text {
  font-size: 11px;
  color: #ccc;
  margin-bottom: 0;
}

/* ✅ Responsive tweaks */
@media (max-width: 768px) {
  .black-bar .row {
    display: flex;
    flex-wrap: nowrap;
    justify-content: space-around;
  }

  .black-bar .col-4 {
    flex: 0 0 33.33%;
    max-width: 33.33%;
    padding: 5px;
  }

  .black-bar h2.small-heading {
    font-size: 12px;
  }

  .black-bar p.small-text {
    font-size: 10px;
  }

  .black-bar .icon {
    font-size: 22px;
  }
}

  </style>
</head>

<body>
  <!-- ==================== HERO SECTION ==================== -->
  <div class="hero-section text-white position-relative">
    @include('master.home_navbar')
    <img src="{{ asset('images/header-line.png') }}" alt="Header Line" class="header-line">

    <div class="container-fluid h-100">
      <div class="row h-100 align-items-center">

        <!-- Left Column: Model Image -->
        <div class="col-lg-5 text-center position-relative">
          <img src="{{ asset('images/d133edc0b899ad4063080f69bfacbd39d709c147.jpg') }}"
               alt="Elegant Model"
               class="img-fluid hero-img"
               loading="lazy">
        </div>

        <!-- Right Column: Content -->
        <div class="col-lg-7 hero-content">
          <div class="d-flex align-items-center justify-content-center justify-content-lg-start">
            <div class="d-flex flex-column align-items-start  p-3">
              <div class="d-flex align-items-center">
                <h1 class="display-3 elegant-text font mb-0">{{ __('changed_lang.elegant') }}</h1>
                <div class="circle-bg d-flex align-items-center justify-content-center ms-3">
                  <img src="{{ asset('images/header-star.png') }}" alt="Star" class="header-star">
                </div>
              </div>
              <h1 class="display-3 elegant-text font mt-2 mb-0">{{ __('changed_lang.and') }}</h1>
              <h1 class="display-3 elegant-text font mt-0">{{ __('changed_lang.luxury') }}</h1>
            </div>
          </div>

          <!-- Button -->
          <a href="{{ route('home.categories') }}"
             class="btn btn-outline-light px-4 py-2 text-uppercase hero-btn">
            {{ __('changed_lang.shop_collection') }}
          </a>

          <!-- Indicators -->
          <div class="indicators-wrapper">
            <div class="d-flex gap-2">
              <div class="indicator active"></div>
              <div class="indicator"></div>
              <div class="indicator"></div>
              <div class="indicator"></div>
            </div>
            <i class="bi bi-arrow-down fs-2 text-white"></i>
          </div>
        </div>
      </div>
    </div>
  </div>


<!-- ✅ Navbar with Slick Slider -->
{{-- <nav class="brand-navbar">
  <ul class="brand-slider">
    <li><a href="" class="brand-gucci" style="font-weight: 400 !important;">GUCCI</a></li>
    <li><a href="" class="brand-louis">LOUIS VUITTON</a></li>
    <li><a href="" class="brand-chenal">CHENAL</a></li>
    <li><a href="" class="brand-prada fs-4">PRADA</a></li>
    <li><a href="" class="brand-fendi">FENDI</a></li>
    <li><a href="" class="brand-zara fs-2">ZARA</a></li>
  </ul>
</nav> --}}

<!-- Brand Navbar -->
<nav class="brand-navbar pt-1">
  <ul class="brand-slider">
    @foreach ($brands as $brand)
      <li class="brand">
        <a href="{{ url('category?brand=' . $brand->slug) }}" class="text-decoration-none text-light">
          {{ $brand->name }}
        </a>
      </li>
    @endforeach
  </ul>
</nav>

  <!-- Collections -->
  <div class="collections container-fluid">
    <div class="d-flex align-items-center justify-content-center">

      <h2 class="text-center fount">{{ __('changed_lang.collections') }}</h2>

    </div>
    <div class="collection-carousel position-relative">
      <i class="bi bi-chevron-left carousel-icon left"></i>
      <div class="cards-div d-flex">
        @foreach ($categories as $category)
            <a href="{{ route('home.category', $category->id) }}">
                <div class="collection-item1">
                    @if($category->image && file_exists(public_path('uploads/categories/' . $category->image)))
                        <img src="{{ asset('uploads/categories/' . $category->image) }}" alt="{{ $category->category }}" loading="lazy">
                    @else
                        <img src="{{ asset('images/default.jpg') }}" alt="No Image" loading="lazy">
                    @endif
                </div>
                <p>{{ is_array($category->category) ? ($category->category[app()->getLocale()] ?? $category->category['en'] ?? '') : $category->category }}</p>
            </a>
        @endforeach
      </div>
      <i class="bi bi-chevron-right carousel-icon right"></i>
    </div>
  </div>
<!-- Banner Section -->
<section class="banner midil">
  <img src="{{ asset('images/8239682a3ee23f2fae74500e9b2297e02b9f949f.jpg') }}"
       alt="Luxury Perfumes" loading="lazy">
  <div class="banner-content text-center text-white">
    <div>
      <h1 class="font text-start"><span class="line1">{{ __('changed_lang.luxury') }}</span> <span class="line2">{{ __('changed_lang.perfumes') }}</span></h1>
    </div>
    <p class="fount text-start">{{ __('changed_lang.feel_the_luxury_with_our_perfumes_collection') }}</p>
    <a href="{{ route('home.categories') }}"><button class="shop-btn">{{ __('changed_lang.shop_now') }}</button></a>
  </div>
</section>
  <!-- New Arrivals -->
  <section class="new-arrival">
    <div class="collections container-fluid">
      <div class="d-flex align-items-center justify-content-center p-3">
        {{-- <i class="bi bi-chevron-left"></i> --}}
        <h2 class="m-0 text-center fount">{{ __('changed_lang.new_arrivals') }}</h2>
        {{-- <i class="bi bi-chevron-right"></i> --}}
      </div>
      <div class="collection-carousel position-relative">
        <i class="bi bi-chevron-left carousel-icon left"></i>
        <div class="cards-div d-flex">
          @foreach ($categories as $category)
            <a href="{{ route('home.category', $category->id) }}">
                <div class="collection-item1">
                    @if($category->image && file_exists(public_path('uploads/categories/' . $category->image)))
                        <img src="{{ asset('uploads/categories/' . $category->image) }}" alt="{{ $category->category }}" loading="lazy">
                    @else
                        <img src="{{ asset('images/default.jpg') }}" alt="No Image" loading="lazy">
                    @endif
                </div>
                <p>{{ is_array($category->category) ? ($category->category[app()->getLocale()] ?? $category->category['en'] ?? '') : $category->category }}</p>
            </a>
          @endforeach
        </div>
        <i class="bi bi-chevron-right carousel-icon right"></i>
      </div>
      <div class="text-center mt-3">
        <a href="{{ route('home.categories')}}"><button class="view-all-btn">{{ __('changed_lang.view_all') }}</button></a>
      </div>
    </div>
  </section>
  <!-- Customer Reviews -->
  <section class="customer-reviews">
    <div class="container">
      <h2 class="fount">{{ __('changed_lang.customer_reviews') }}</h2>
      <div class="row">
        @forelse($customerReviews as $review)
          @php
            // Decode if JSON, otherwise use plain text
            $decodedName = json_decode($review->user_name, true);

            $userName = '';

            if (is_array($decodedName)) {
                $userName = $decodedName[app()->getLocale()] ?? $decodedName['en'] ?? 'Guest';
            } elseif (!empty($review->user_name)) {
                $userName = $review->user_name;
            } else {
                $userName = 'Guest';
            }

            // Profile image
            $imagePath = !empty($review->profile_image)
                && file_exists(public_path('uploads/user_profile/' . $review->profile_image))
                ? asset('uploads/user_profile/' . $review->profile_image)
                : asset('images/default-avatar.png');

            // Review text
            $decodedReview = json_decode($review->review, true);
            $reviewText = is_array($decodedReview)
                ? ($decodedReview[app()->getLocale()] ?? $decodedReview['en'] ?? '')
                : $review->review;
          @endphp
          <div class="col-6 text-center">
            <div class=" review-card">
              <img
                src="{{ $imagePath }}"
                alt="{{ $userName }}"
                class="customer-img"
                loading="lazy"
              />
            </div>
            <div class="stars" style="color:#ffc107;">
              {!! str_repeat('★', $review->rating) . str_repeat('☆', 5 - $review->rating) !!}
            </div>
            <p>{{ $reviewText }}</p>
          </div>
          @empty
            <div class="col-12 text-center">
                <p>{{ __('changed_lang.no_reviews_yet') }}</p>
            </div>
        @endforelse
      </div>
    </div>
  </section>
<!-- Black Bar -->
<section class="black-bar py-2">
  <div class="container-fluid">
    <div class="row text-center align-items-center justify-content-center">
      <div class="col-4">
        <i class="bi bi-arrow-counterclockwise icon" aria-label="Return"></i>
        <h2 class="small-heading fount">{{ __('changed_lang.return_exchange') }}</h2>
        <p class="small-text">{{ __('changed_lang.return_policy_text') }}</p>
      </div>
      <div class="col-4">
        <i class="bi bi-gift icon" aria-label="Gift Cards"></i>
        <h2 class="small-heading fount">{{ __('changed_lang.receive_gift_cards') }}</h2>
        <p class="small-text">{{ __('changed_lang.receive_gift_cards_text') }}</p>
      </div>
      <div class="col-4">
        <i class="bi bi-headset icon" aria-label="Support"></i>
        <h2 class="small-heading fount">{{ __('changed_lang.online_support') }}</h2>
        <p class="small-text">{{ __('changed_lang.online_support_text') }}</p>
      </div>
    </div>
  </div>
</section>
<!-- Testimonials -->
<section class="testimonials">
    @php
    $firstTestimonial = $testimonials->first();

    $decodedReview = $firstTestimonial ? json_decode($firstTestimonial->review, true) : null;
    $reviewText = '';

    if (is_array($decodedReview)) {
        $reviewText = $decodedReview[app()->getLocale()] ?? $decodedReview['en'] ?? '';
    } else {
        $reviewText = $firstTestimonial->review ?? '';
    }

    // First user name decode
    $decodedName = $firstTestimonial ? json_decode($firstTestimonial->user_name, true) : null;
    $userName = is_array($decodedName)
        ? ($decodedName[app()->getLocale()] ?? $decodedName['en'] ?? '')
        : ($firstTestimonial->user_name ?? '');
  @endphp
  <div class="container-fluid">
    <h2 class="fs-1 text-center fount mt-5">OUR TEAM</h2>
    <div class="row g-0 mt-4 shadowed-testimonial">
      <div class="col-md-6 col-12 testimonial-image">
        <img id="testimonial-img" src="{{ asset('images/62b2de863e5c02d1c4d27a7ec3537a08183734bc.jpg') }}" alt="Testimonial Image" class="img-fluid" loading="lazy">
      </div>
      <div class="col-md-6 col-12 testimonial-content">
        <h2 class="mb-5 fount">{{ __('changed_lang.customer_experiences') }}</h2>
        <div style="width: 60%;">
          <p id="testimonial-text">{{ $reviewText }}</p>
        </div>
        <div class="indicators d-flex gap-2 mt-3" id="testimonial-dots">
          @for ($i = 0; $i < $testimonials->count(); $i++)
            <div class="indicator {{ $i === 0 ? 'active' : '' }}"
              style="width:12px;height:12px;border-radius:50%;background-color: {{ $i === 0 ? 'white' : '#ccc' }};cursor:pointer;">
            </div>
          @endfor
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Second Last Section -->
<section class="second-last mt-4">
  <img 
    src="{{ asset('images/edaffe0073e94d66e2af85b425e1d6b4fb06c9bd.jpg') }}" 
    alt="Shop Banner" 
    class="second-last-img"
    loading="lazy"
  >

  <div class="second-last-content">
    <h1 class="font">
      <span class="line1">{{ __('changed_lang.customized') }}</span><br>
      <span class="line2">{{ __('changed_lang.gift') }}</span>
    </h1>
    <p class="fount">{{ __('changed_lang.customized_gift_text') }}</p>
    <a href="{{ route('home.categories') }}">
      <button class="shop-btn">{{ __('changed_lang.shop_now') }}</button>
    </a>
  </div>
</section>

    <!-- Last Section -->
    <section class="last-section">
      <section class="new-arrival">
        <div class="collections container-fluid">
          <div class="section-header text-center p-3">
            <h3 class="m-0 fount">{{ __('changed_lang.featured_fashion_dress') }}</h3>
          </div>
          <div class="collection-carousel position-relative">
            <i class="bi bi-chevron-left carousel-icon left"></i>
            <div class="cards-div d-flex">
              @foreach ($categories as $category)
                  <a href="{{ route('home.category', $category->id) }}">
                      <div class="collection-item1">
                          @if($category->image && file_exists(public_path('uploads/categories/' . $category->image)))
                              <img src="{{ asset('uploads/categories/' . $category->image) }}" alt="{{ $category->category }}" loading="lazy">
                          @else
                              <img src="{{ asset('images/default.jpg') }}" alt="No Image" loading="lazy">
                          @endif
                      </div>
                      <p>{{ is_array($category->category) ? ($category->category[app()->getLocale()] ?? $category->category['en'] ?? '') : $category->category }}</p>
                  </a>
              @endforeach
            </div>
            <i class="bi bi-chevron-right carousel-icon right"></i>
          </div>
          <div class="text-center mt-3">
            <a href="{{ route('home.categories')}}"><button class="view-all-btn">{{ __('changed_lang.view_all') }}</button></a>
          </div>
        </div>
      </section>
    </section>

<!-- Newsletter Section -->
<section class="litel py-4" style=" background-color: #FDFBD4 !important;">
  <div class="container">
    <div class="row justify-content-center align-items-center  text-center text-md-start"
      style="border-radius: 15px; padding: 30px; background-color: #1C1E21">

      <!-- Left Column -->
      <div class="col-12 col-md-6 mb-3 mb-md-0">
        <h4 class="fount fw-bold text-uppercase text-md-start text-center" style="color: gold;">
          {{ __('changed_lang.stay_upto_date_about') }} <br> {{ __('changed_lang.latest_offers') }}
        </h4>
      </div>

      <!-- Right Column -->
      <div class="col-12 col-md-4 d-flex flex-column align-items-center align-items-md-end">
        <form method="POST" action="{{ route('newsletter.store') }}" class="w-75">
          @csrf

          <!-- Email Input -->
          <div class="position-relative mb-2">
            <i class="bi bi-envelope-fill newsletter-icon position-absolute"
              style="left: 20px; top: 50%; transform: translateY(-50%); color: black;"></i>
            <input type="email" name="email" 
              placeholder="{{ __('changed_lang.enter_your_email_address') }}" required
              class="form-control text-center newsletter-input"
              style="border-radius: 30px; border: 1px solid #000; padding: 10px 10px 10px 40px;">
          </div>

          <!-- Subscribe Button -->
          <button type="submit" class="btn w-100"
            style="background-color: gold; color: black; border-radius: 30px; border: 1px solid #000; padding: 10px 10px;">
            {{ __('changed_lang.subscribe_to_newsletter') }}
          </button>
        </form>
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

    @if(session('success'))
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({
          icon: 'success',
          title: 'Subscribed!',
          text: '{{ session('success') }}',
          showConfirmButton: false,
          timer: 3000,
          toast: true,
          position: 'top-end'
        });
      });
    </script>
    @endif

    @if(session('error'))
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({
          icon: 'error',
          title: 'Oops!',
          text: '{{ session('error') }}',
          showConfirmButton: false,
          timer: 3000,
          toast: true,
          position: 'top-end'
        });
      });
    </script>
    @endif
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        const testimonials = [
          @foreach($testimonials as $review)
            @php
              // Decode review text
              $decodedReview = json_decode($review->review, true);
              $reviewText = is_array($decodedReview)
                  ? ($decodedReview[app()->getLocale()] ?? $decodedReview['en'] ?? '')
                  : $review->review;

              // Decode user name
              $decodedName = json_decode($review->user_name, true);
              $userName = is_array($decodedName)
                  ? ($decodedName[app()->getLocale()] ?? $decodedName['en'] ?? '')
                  : $review->user_name;

              // Profile image
              $imagePath = $review->profile_image
                  && file_exists(public_path('uploads/user_profile/' . $review->profile_image))
                  ? asset('uploads/user_profile/' . $review->profile_image)
                  : asset('images/default-avatar.png');
            @endphp
            { text: @json($reviewText), img: "{{ $imagePath }}", name: @json($userName) },
          @endforeach
        ];

        const testimonialText = document.getElementById('testimonial-text');
        const testimonialImage = document.getElementById('testimonial-img');
        const dots = document.querySelectorAll('#testimonial-dots .indicator');

        let currentIndex = 0;

        function updateTestimonial(index) {
          testimonialText.textContent = `"${testimonials[index].text}"`;
          testimonialImage.src = testimonials[index].img;

          // Update active dot
          dots.forEach((dot, idx) => {
            dot.style.backgroundColor = idx === index ? 'white' : '#ccc';
          });
        }

        // Dot click
        dots.forEach((dot, idx) => {
          dot.addEventListener('click', () => {
            currentIndex = idx;
            updateTestimonial(currentIndex);
          });
        });

        // Auto-slide every 5 seconds
        setInterval(() => {
          currentIndex = (currentIndex + 1) % testimonials.length;
          updateTestimonial(currentIndex);
        }, 5000);

        // Initialize first testimonial
        updateTestimonial(0);
      });

        $(document).ready(function () {
    $(".brand-slider").slick({
      slidesToShow: 5,          // Desktop: 4 brands at a time
      slidesToScroll: 1,
      autoplay: true,
      autoplaySpeed: 1500,      // Slide speed
      arrows: false,            // No next/prev arrows
      dots: false,              // No dots below
      infinite: true,
      pauseOnHover: false,
      responsive: [
        {
          breakpoint: 992, // Tablet
          settings: { slidesToShow: 3 },
        },
        {
          breakpoint: 768, // Mobile
          settings: { slidesToShow: 2 },
        },
        {
          breakpoint: 480, // Small mobile
          settings: { slidesToShow: 1 },
        },
      ],
    });
  });


  $(document).ready(function () {
  var $slider = $('.brand-slider');

  function initSlick() {
    $slider.slick({
      slidesToShow: 5,
      slidesToScroll: 1,
      autoplay: true,
      autoplaySpeed: 1500,
      arrows: false,
      dots: false,
      infinite: true,
      pauseOnHover: false,
      responsive: [
        { breakpoint: 1200, settings: { slidesToShow: 4 } },
        { breakpoint: 992, settings: { slidesToShow: 3 } },
        { breakpoint: 768, settings: 'unslick' } // Destroy slick at ≤768px
      ]
    });
  }

  // Initialize slick if desktop
  if ($(window).width() > 768) {
    initSlick();
  }

  // Re-check on window resize
  $(window).on('resize', function () {
    var windowWidth = $(window).width();

    if (windowWidth > 768) {
      if (!$slider.hasClass('slick-initialized')) {
        initSlick();
      }
    } else {
      if ($slider.hasClass('slick-initialized')) {
        $slider.slick('unslick');
      }
    }
  });
});
    </script>
</body>

</html>
