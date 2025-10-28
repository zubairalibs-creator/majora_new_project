<!DOCTYPE html>
<html lang="en">

<head>
@include('master.home_header')
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<style>
  
</style>

<body>

  <div class="" style="  background: linear-gradient(135deg, #B1402A, #161616);">
   @include('master.home_navbar')







    <!-- Hero Section -->
    <section class="hero">
     
      <div class="hero-image">
        <img src="{{ asset('images/d133edc0b899ad4063080f69bfacbd39d709c147.jpg') }}" alt="Hero Image" loading="lazy">
      </div>
      <div class="hero-text">
        <div class="hero-content mt-5">
          <div class="text-start" style="padding-left: 40px;">
            <h1 class="font mb-0">ELEGANT</h1>
            <h1 class="font mt-0 text-start" style="text-align: left !important;">&</h1>
            <h1 class="font mt-0">LUXURY</h1>
          </div>

          <!-- Centered Button -->
          <div class="text-center w-100 mt-5">
            <a href="{{ route('home.categories')}}" style="text-decoration: none;">
              <button>SHOP COLLECTION</button>
            </a>
          </div>
        </div>

    <!-- Centered Indicators and Arrow -->
<div class="d-flex justify-content-between align-items-start mt-5" 
     style="width: 100%; margin-left: 40%;">

        <div class="indicators d-flex gap-2 align-items-start justify-content-start text-start mt-5">
          <div class="indicator active"></div>
          <div class="indicator"></div>
          <div class="indicator"></div>
          <div class="indicator"></div>
        </div>
          <div class="mt-5">
            <i class="bi bi-arrow-down text-white fs-2"></i>
          </div>
        </div>

      </div>
    </section>
  </div>


  <!-- Brand Navbar -->
  <nav class="brand-navbar">
    <ul>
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