
<!DOCTYPE html>
<html lang="en">

<head>
@include('master.home_header')
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



</head>
<style>
.brand-navbar {
  background-color: #000; /* Black background */
  height: 60px;
}

.brand-navbar ul {
  list-style: none;
  margin: 0;
  display: flex;
  flex-wrap: wrap; /* allow wrapping */
  justify-content: space-between; /* space between items */
  gap: 10px; /* optional, adds extra spacing */
}

.brand-navbar li {
  flex: 0 auto;
  padding: 25px;
  padding-top: 0px;
}


.brand-navbar a {
  color: #fff;
  text-decoration: none;
  font-weight: 500;
  font-size: 1.2rem;
  padding: 0px 20px;
  display: block;
  text-align: center;
}

/* ✅ Mobile: exactly 3 items per row */
@media (max-width: 768px) {
  .brand-navbar {
    background-color: #000;
    height: auto; /* let height adjust automatically */
  
   
  }

  .brand-navbar ul {
    justify-content: flex-start; /* wrap naturally */
    width: 100%;
    padding: 0 10px;
  }

  .brand-navbar li {
   
   
    padding: 5px; /* reduce padding */
    text-align: center;
  }

  .brand-navbar a {
    display: block;
    width: 100%;
    font-size: 20px;
  }
}
</style>

<body>

<style>
  .hero-section {
    height: 130vh;
    display: flex;
    flex-direction: column;
    background: linear-gradient(  #B1402A, #B1402A, #161616, #161616,  #161616, #161616,  #B1402A);
    overflow: hidden;
    position: relative;
  }

  /* Decorative header line */
  .header-line {
    position: absolute;
    height: 100%;
    top: 0;
    left: 0;
    z-index: 1;
    opacity: 0.8;
  }

  /* Hero Image */
  .hero-img {
    position: relative;
    z-index: 2;
    height: 100vh;
    object-fit: cover;
    margin-top: 60px;
    transform: scaleX(-1);
    border-top-left-radius: 60%;
    right: -40px;
  }

  /* Content column */
  .hero-content {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;
    height: 100%;
    padding-left: 4rem;
    position: relative;
    z-index: 3;
  }

  /* Elegant text */
  .elegant-text {
    letter-spacing: 4px;
  }

  /* Star beside ELEGANT */
  .header-star {
    width: 60px;
    position: relative;
    top: -40px;
    z-index: 4;
  }

  /* Button */
  .hero-btn {
    position: relative;
    margin-top: 20%;
    background-color: #fff;
    color: #000;
    border-radius: 0px 10px 0px 10px !important;
    border: 1px solid #fff;
  }

  /* Indicators + Arrow */
  .indicators-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 70%;
    margin-top: 3rem;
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

  /* ---------- Responsive Fixes ---------- */
  @media (max-width: 992px) {
    .hero-section {
      height: auto;
      padding: 60px 0 40px;
    }

   .hero-img {
    position: relative;
    z-index: 2;
    height: 100vh;
    object-fit: cover;
    margin-top: 0px;
    transform: scaleX(-1);
    border-top-left-radius: 60%;
    right: -40px;
  }

    /* Text moves to top */
    .hero-content {
      order: -1; /* Move text above image */
      align-items: center;
      text-align: center;
      padding-left: 0;
      margin-bottom: 2rem;
    }

    .header-star {
      position: static;
      margin: 10px auto;
      display: block;
    }

    /* Button, dots & arrow centered under image */
    .indicators-wrapper {
      flex-direction: column;
      align-items: center;
      justify-content: center;
      margin-top: 1.5rem;
      gap: 1rem;
      width: auto;
    }

    .hero-btn {
      margin: 1.5rem auto 0;
      display: inline-block;
    }

    .indicator {
      width: 12px;
      height: 12px;
    }
  }

  @media (min-width: 665px) and (max-width: 990px) {
  .hero-section {
      height: auto;
      padding: 60px 0 40px;
    }

   .hero-img {
    position: relative;
    z-index: 2;
    height: 100vh;
    object-fit: cover;
    margin-top: 0px;
    transform: scaleX(-1);
    border-top-left-radius: 60%;
   
  }

    /* Text moves to top */
    .hero-content {
     
      align-items: center;
      text-align: center;
      padding-left: 0;
      margin-bottom: 2rem;
    }

    .header-star {
      position: static;
      margin: 10px auto;
      display: block;
    }

    /* Button, dots & arrow centered under image */
    .indicators-wrapper {
      flex-direction: column;
      align-items: center;
      justify-content: center;
      margin-top: 1.5rem;
      gap: 1rem;
      width: auto;
    }

    .hero-btn {
      margin: 1.5rem auto 0;
      display: inline-block;
    }

    .indicator {
      width: 12px;
      height: 12px;
    }
}

@media (min-width: 580px) and (max-width: 650px) {
  .hero-section {
    height: auto;
    overflow: hidden;
    margin-top: -60px;
    padding-bottom: 0px;
  }

  .hero-img {
    position: relative;
    z-index: 2;
    height: 85vh;
    object-fit: cover;
    margin-top: -5% !important;
    transform: scaleX(-1);
    border-top-left-radius: 60%;
    right: 10px;
  }

  .hero-content {
    order: -1;
    align-items: center;
    text-align: center;
    padding-left: 0;
   
  }

  /* ✅ Button below text */
  .hero-btn {
    position: absolute;
    top: 250%; /* Move button below text */
    left: 50%;
    transform: translateX(-50%);
  }

  /* ✅ Indicators section */
  .indicators-wrapper {
    width: 100%;
   
    display: flex;
    align-items: center;
    justify-content: center;  /* ✅ Dots centered */
    position: absolute;
    top: 290%;                /* ✅ Below button */
    left: 50%;
    transform: translateX(-50%);
    padding: 0 1rem;
    gap: 1rem;
  }

  /* ✅ Dots container (center) */
  .indicators-wrapper .d-flex {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
  }

  /* ✅ Dots design */
  .indicator {
    width: 12px;
    height: 12px;
   
    background: #fff;
    opacity: 0.5;
  }

  .indicator.active {
    opacity: 1;
  }

  /* ✅ Arrow stays on right side */
  .indicators-wrapper i {
    margin-left: auto;
    color: white;
    font-size: 1.8rem;
    margin-top: -25px;
  }
}

@media (max-width: 576px) {
  .hero-section {
    height: auto;
    overflow: hidden;
    margin-top: -60px;
    padding-bottom: 0px;
  }

  .hero-img {
    position: relative;
    z-index: 2;
    height: 85vh;
    object-fit: cover;
    margin-top: -5% !important;
    transform: scaleX(-1);
    border-top-left-radius: 60%;
    right: 10px;
  }

  .hero-content {
    order: -1;
    align-items: center;
    text-align: center;
    padding-left: 0;
    margin-bottom: 1.5rem;
    position: relative;
     font-size: 20px !important;
  }

  /* ✅ Button below text */
  .hero-btn {
    position: absolute;
    top: 250%; /* Move button below text */
    left: 50%;
    transform: translateX(-50%);
  }

  /* ✅ Indicators section */
  .indicators-wrapper {
    width: 100%;
   
    display: flex;
    align-items: center;
    justify-content: center;  /* ✅ Dots centered */
    position: absolute;
    top: 290%;                /* ✅ Below button */
    left: 50%;
    transform: translateX(-50%);
    padding: 0 1rem;
    gap: 1rem;
  }

  /* ✅ Dots container (center) */
  .indicators-wrapper .d-flex {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
  }

  /* ✅ Dots design */
  .indicator {
    width: 12px;
    height: 12px;
   
    background: #fff;
    opacity: 0.5;
  }

  .indicator.active {
    opacity: 1;
  }

  /* ✅ Arrow stays on right side */
  .indicators-wrapper i {
    margin-left: auto;
    color: white;
    font-size: 1.8rem;
    margin-top: -25px;
  }
}




</style>

<div class="hero-section text-white position-relative">
  @include('master.home_navbar')
  <img src="{{ asset('images/header-line.png') }}" alt="Header Line" class="header-line w-100">

  <div class="container-fluid h-100">
    <div class="row h-100 align-items-center">
      
      <!-- Left Column: Image -->
      <div class="col-lg-5 text-center position-relative">
        <img src="{{ asset('images/d133edc0b899ad4063080f69bfacbd39d709c147.jpg') }}" 
             alt="Elegant Model" 
             class="img-fluid hero-img"
             loading="lazy">
      </div>

      <!-- Right Column: Text + Button + Indicators -->
      <div class="col-lg-7 hero-content">
        <div class="d-flex align-items-center justify-content-center justify-content-lg-start">
  <h1 class="display-3 fw-bold mb-0 font">ELEGANT</h1>
  
  <!-- Circular background div -->
  <div class="circle-bg d-flex align-items-center justify-content-center ms-3">
    <img src="{{ asset('images/header-star.png') }}" alt="Star" class="header-star">
  </div>
</div>

        <h1 class="display-3 fw-bold elegant-text mt-0 font ">&</h1>
        <h1 class="display-3 fw-bold elegant-text mt-0 font">LUXURY</h1>

        <!-- Button -->
        <a href="{{ route('home.categories') }}" 
           class="btn btn-outline-light px-4 py-2 rounded-pill text-uppercase hero-btn">
          Shop Collection
        </a>

        <!-- Indicators + Arrow -->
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













  <!-- Hero Section Content -->
  <!-- <section class="container-fluid py-5 position-relative overflow-hidden">
    <div class="row align-items-center">
       -->
      <!-- Left Side: Image -->
      <!-- <div class="col-lg-5 text-center position-relative">
        <img src="{{ asset('images/d133edc0b899ad4063080f69bfacbd39d709c147.jpg') }}" 
             alt="Elegant Model" 
             class="img-fluid rounded hero-img" 
             loading="lazy">
      </div> -->

      <!-- Right Side: Text + Button + Indicators -->
      <!-- <div class="col-lg-7 text-lg-start text-center mt-5 mt-lg-0"> -->
        <!-- Headline -->
        <!-- <div class="position-relative d-inline-block">
          <h1 class="display-3 fw-bold elegant-text mb-0">ELEGANT</h1>
          <img src="{{ asset('images/header-star.png') }}" alt="Star" class="header-star position-absolute">
        </div>
        <h1 class="display-3 fw-bold elegant-text mt-0">&</h1>
        <h1 class="display-3 fw-bold elegant-text mt-0">LUXURY</h1> -->

        <!-- Button -->
        <!-- <div class="mt-5">
          <a href="{{ route('home.categories') }}" class="btn btn-outline-light px-4 py-2 rounded-pill text-uppercase">
            Shop Collection
          </a>
        </div> -->

        <!-- Indicators + Arrow -->
        <!-- <div class="d-flex align-items-center justify-content-center justify-content-lg-start mt-5">
          <div class="indicators d-flex gap-2">
            <div class="indicator active"></div>
            <div class="indicator"></div>
            <div class="indicator"></div>
            <div class="indicator"></div>
          </div>
          <i class="bi bi-arrow-down ms-4 fs-2 text-white"></i>
        </div>
      </div>
    </div>
  </section> -->
<style>

/*   

    .hero {
      position: relative;
      width: 100%;
      height: 870px;
    
 






    
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 90px rgba(22, 22, 22, 0.19);
      z-index: 1;
    }

    .hero-image {
      position: absolute;
      left: 50px;
      top: 60%;
      transform: translateY(-50%);
      width: 400px;
      height: 90%;
      border-top-right-radius: 50%;
      overflow: hidden;
      z-index: 1;
    }

    .hero-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transform: scaleX(-1);
    }

    .hero-text {
      position: relative;
      z-index: 2;
      text-align: left;
      max-width: 500px;
      padding-left: 50px;
    }

    .hero-text h1 {
      margin-top: 70px;
      font-size: 6rem;
      line-height: 1.2;
      color: #fff;
    }

    .hero-content {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      text-align: left;
    } */

    /* Centered Button */
    /* .hero-content .text-center button {
      margin-top: 20px;
      padding: 15px 30px;
      font-size: 18px;
      background-color: #fff;
      color: #000;
      border: none;
      border-radius: 0 8px 0 8px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .hero-content .text-center button:hover {
      background-color: #ddd;
    } */

    /* Center the dots horizontally */
    /* .indicators {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-top: 40px;
      width: 100%;
    }

    .indicator {
      width: 12px;
      height: 12px;
      background: #888;
      cursor: pointer;

      transition: background 0.3s;
    }

    .indicator.active {
      background: #fff;
    } */




</style>






<nav class="brand-navbar">
  <ul>
  <li><a href="" class="brand-gucci" style=" font-weight: 400 !important;">GUCCI</a></li>
    <li><a href="" class="brand-louis">LOUIS VUITTON</a></li>
    <li><a href="" class="brand-chenal">CHENAL</a></li>
    <li><a href="" class="brand-prada fs-4">PRADA</a></li>
    <li><a href="" class="brand-fendi">FENDI</a></li>
    <li><a href="" class="brand-zara fs-2">ZARA</a></li>
  </ul>
</nav>



  <!-- Brand Navbar -->
  <!-- <nav class="brand-navbar">
    <ul>
      @foreach ($brands as $brand)
        <li class="brand">
          <a href="{{ url('category?brand=' . $brand->slug) }}" class="text-decoration-none text-light">
            {{ $brand->name }}
          </a>
        </li>
      @endforeach
    </ul>
  </nav> -->


  <!-- Collections -->
  <div class="collections container-fluid">
    <div class="d-flex align-items-center justify-content-center">
     
      <h2 class="text-center">Collections</h2>
    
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
    <img src="{{ asset('images/8239682a3ee23f2fae74500e9b2297e02b9f949f.jpg') }}" alt="Luxury Perfumes" loading="lazy">
    <div class="banner-content">
      <div>
        <h1 class="font">LUXURY <br>PERFUMES</h1>
      </div>
      <p>FEEL THE LUXURY WITH OUR PERFUMES COLLECTION</p>
      <a href="{{ route('home.categories') }}"><button>SHOP NOW</button></a>
    </div>
  </section>


  <!-- New Arrivals -->
  <section class="new-arrival">
    <div class="collections container-fluid">
      <div class="d-flex align-items-center justify-content-center p-3">
        {{-- <i class="bi bi-chevron-left"></i> --}}
        <h2 class="m-0 text-center">NEW ARRIVALS</h2>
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
        <a href="{{ route('home.categories')}}"><button class="view-all-btn">VIEW ALL</button></a>
      </div>
    </div>
  </section>


  <!-- Customer Reviews -->
  <section class="customer-reviews">
    <div class="container">
      <h2>Customer Reviews</h2>
      <div class="row">
        @forelse($customerReviews as $review)
          @php
              $decodedName = json_decode($review->user_name, true);
              $userName = is_array($decodedName)
                  ? ($decodedName[app()->getLocale()] ?? $decodedName['en'] ?? '')
                  : $review->user_name;

              // Profile Image Path
              $imagePath = $review->profile_image 
                  && file_exists(public_path('uploads/user_profile/' . $review->profile_image))
                  ? asset('uploads/user_profile/' . $review->profile_image)
                  : asset('images/default-avatar.png'); // fallback avatar
          @endphp
          <div class="col-6 text-center">
            <div class="review-card">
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
            <p>{{ $review->review }}</p>
          </div>
          @empty
            <div class="col-12 text-center">
                <p>No reviews yet.</p>
            </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- Black Bar -->
  <section class="black-bar py-2">
    <div class="container-fluid">
      <div class="row text-center align-items-center">
        <div class="col-12 col-md-4 mb-2">
          <i class="bi bi-arrow-counterclockwise icon" aria-label="Return"></i>
          <h2 class="small-heading">RETURN & EXCHANGE</h2>
          <p class="small-text">Committed to return the money in 30 days</p>
        </div>
        <div class="col-12 col-md-4 mb-2">
          <i class="bi bi-gift icon" aria-label="Gift Cards"></i>
          <h2 class="small-heading">RECEIVE GIFT CARDS</h2>
          <p class="small-text">Receive gifts on all orders over $50</p>
        </div>
        <div class="col-12 col-md-4 mb-2">
          <i class="bi bi-headset icon" aria-label="Support"></i>
          <h2 class="small-heading">ONLINE SUPPORT</h2>
          <p class="small-text">24/7 online support is always ready</p>
        </div>
      </div>
    </div>
  </section>


  <!-- Testimonials -->
  <section class="testimonials">
    <div class="container-fluid">
      <div class="row g-0 mt-4 shadowed-testimonial">
        <div class="col-md-6 col-12 testimonial-image">
          <img id="testimonial-img" src="{{ asset('images/62b2de863e5c02d1c4d27a7ec3537a08183734bc.jpg') }}" alt="Testimonial Image" class="img-fluid"
            loading="lazy">
        </div>
        <div class="col-md-6 col-12 testimonial-content">
          <h2 class="mb-5">Customer Experiences</h2>
          <div style="width: 60%;">
            <p id="testimonial-text">"Loading testimonials..."</p>
          </div>
          <div class="indicators d-flex gap-2 mt-3" id="testimonial-dots">
            @for ($i = 0; $i < $testimonials->count(); $i++)
              <div class="indicator {{ $i === 0 ? 'active' : '' }}" style="width:12px;height:12px;border-radius:50%;background-color: {{ $i === 0 ? 'white' : '#ccc' }};cursor:pointer;"></div>
            @endfor
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Second Last Section -->
    <section class="second-last">
      <div class="container-fluid position-relative mt-4">
        <img src="{{ asset('images/289cee8366eb80812bac7a931b7b0ba3c7a367f4.jpg') }}" alt="Shop Banner"
          class="img-fluid w-100 second-last-img" loading="lazy">
        <div class="second-last-content">
          <h1 class="font">CUSTOMIZED <br>GIFT</h1>
          <p>GET A CUSTOMIZED PACKAGE FOR A PERFECT GIFT</p>
          <a href="{{ route('home.categories')}}"><button>SHOP NOW</button></a>
        </div>
      </div>
    </section>

    <!-- Last Section -->
    <section class="last-section">
      <section class="new-arrival">
        <div class="collections container-fluid">
          <div class="section-header text-center p-3">
            <h3 class="m-0">FEATURED FASHION DRESS</h3>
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
            <a href="{{ route('home.categories')}}"><button class="view-all-btn">VIEW ALL</button></a>
          </div>
        </div>
      </section>
    </section>
   

    <!-- Newsletter Section -->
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
            <form method="POST" action="{{ route('newsletter.store') }}" class="w-75">
              @csrf
              <!-- Email Input -->
              <div class="position-relative mb-2">
                <i class="bi bi-envelope-fill position-absolute"
                  style="left: 20px; top: 50%;  transform: translatey(-50%); color: black;"></i>
                <input type="email" name="email" placeholder="Enter your email address" required
                  class="form-control text-center"
                  style="border-radius: 30px; border: 1px solid #000; padding: 10px 10px 10px 10px;">
              </div>

              <!-- Subscribe Button -->
              <button type="submit" class="btn w-100"
                style="background-color: gold; color: black; border-radius: 30px; border: 1px solid #000; padding: 10px 10px 10px 10px; ">
                Subscribe to Newsletter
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
              $decodedName = json_decode($review->user_name, true);
              $userName = is_array($decodedName)
                  ? ($decodedName[app()->getLocale()] ?? $decodedName['en'] ?? '')
                  : $review->user_name;

              $imagePath = $review->profile_image
                  && file_exists(public_path('uploads/user_profile/' . $review->profile_image))
                  ? asset('uploads/user_profile/' . $review->profile_image)
                  : asset('images/default-avatar.png');
            @endphp
            { text: "{{ $review->review }}", img: "{{ $imagePath }}", name: "{{ $userName }}" },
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
    </script>
</body>

</html>