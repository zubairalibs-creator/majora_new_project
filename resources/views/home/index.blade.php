<!DOCTYPE html>
<html lang="en">

<head>
@include('master.home_header')
</head>

<body>

  <div class="" style="  background: linear-gradient(135deg, #B1402A, #161616);">
   @include('master.home_navbar')



  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-image">
      <img src="images/d133edc0b899ad4063080f69bfacbd39d709c147.jpg" alt="Hero Image" loading="lazy">
    </div>
    <div class="hero-text">
      <div class="hero-content mt-5">
        <div class="text-start" style="padding-left: 40px;">
          <h1 class="mb-0">ELEGANT</h1>
          <h1 class="mt-0 text-start" style="text-align: left !important;">&</h1>
          <h1 class="mt-0">LUXURY</h1>
        </div>

        <!-- Centered Button -->
        <div class="text-center w-100 mt-5">
          <a href="#" style="text-decoration: none;">
            <button>SHOP COLLECTION</button>
          </a>
        </div>
      </div>

      <!-- Centered Indicators -->
      <div class="indicators mt-5">
        <div class="indicator active"></div>
        <div class="indicator"></div>
        <div class="indicator"></div>
        <div class="indicator"></div>
      </div>
    </div>
  </section>
    </div>




  <!-- Brand Navbar -->
  <nav class="brand-navbar">
    <ul>
      <li class="brand">Gucci</li>
      <li class="brand">Louis Vuitton</li>
      <li class="brand">Chanel</li>
      <li class="brand">Prada</li>
      <li class="brand">Fendi</li>
      <li class="brand">Zara</li>
    </ul>
  </nav>


  <!-- Collections -->
  <div class="collections container-fluid">
    <div class="d-flex align-items-center justify-content-between p-3">
      <i class="bi bi-chevron-left"></i>
      <h2 class="m-0 text-center">Collections</h2>
      <i class="bi bi-chevron-right"></i>
    </div>
    <<div class="collection-carousel position-relative">
            <i class="bi bi-chevron-left carousel-icon left"></i>
            <div class="cards-div d-flex">
              <a href="{{ route('home.category') }}">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 1" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 2" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 3" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 4" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 5" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 6" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 7" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
            </div>
            <i class="bi bi-chevron-right carousel-icon right"></i>
          </div>
  </div>



  <!-- Banner Section -->
  <section class="banner midil">
    <img src="images/8239682a3ee23f2fae74500e9b2297e02b9f949f.jpg" alt="Luxury Perfumes" loading="lazy">
    <div class="banner-content">
      <div>
        <h1>LUXURY <br>PERFUMES</h1>
      </div>
      <p>FEEL THE LUXURY WITH OUR PERFUMES COLLECTION</p>
      <a href="#"><button>SHOP NOW</button></a>
    </div>
  </section>


  <!-- New Arrivals -->
  <section class="new-arrival">
    <div class="collections container-fluid">
      <div class="d-flex align-items-center justify-content-between p-3">
        <i class="bi bi-chevron-left"></i>
        <h2 class="m-0 text-center">NEW ARRIVALS</h2>
        <i class="bi bi-chevron-right"></i>
      </div>
    <div class="collection-carousel position-relative">
            <i class="bi bi-chevron-left carousel-icon left"></i>
            <div class="cards-div d-flex">
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 1" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 2" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 3" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 4" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 5" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 6" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 7" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
            </div>
            <i class="bi bi-chevron-right carousel-icon right"></i>
          </div>
      <div class="text-center mt-3">
        <a href="#"><button class="view-all-btn">VIEW ALL</button></a>
      </div>
    </div>
  </section>


  <!-- Customer Reviews -->
  <section class="customer-reviews">
    <div class="container">
      <h2>Customer Reviews</h2>
      <div class="row">
        <div class="col-6 text-center">
          <div class="review-card">
            <img src="images/8db2be59d5eef713e9d9de4e598fbcd18ea984df.jpg" alt="Customer 1" class="customer-img"
              loading="lazy">
          </div>
          <div class="stars">★★★★★</div>
          <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Itaque quae rerum esse perspiciatis veritatis
            perferendis corrupti, est ea iste vero saepe pariatur laboriosam accusantium sapiente aspernatur unde modi,
            temporibus fugit.</p>
        </div>
        <div class="col-6 text-center">
          <div class="review-card">
            <img src="images/83a1d12b4aeeddb9cbc160cb965832e7819a9bb3.jpg" alt="Customer 2" class="customer-img"
              loading="lazy">
          </div>
          <div class="stars">★★★★★</div>
          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Placeat necessitatibus modi voluptas ipsa maiores
            animi deserunt commodi porro a officiis culpa et, in ullam quas unde enim odio quo at?</p>
        </div>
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
          <img src="images/62b2de863e5c02d1c4d27a7ec3537a08183734bc.jpg" alt="Testimonial Image" class="img-fluid"
            loading="lazy">
        </div>
        <div class="col-md-6 col-12 testimonial-content">
          <h2 class="mb-5">Testimonials</h2>
          <div style="width: 60%;">
            <p>"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et
              dolore magna aliqua."</p>
          </div>
          <div class="indicators d-flex gap-2 mt-3">
            <div class="indicator active"></div>
            <div class="indicator"></div>
            <div class="indicator"></div>
            <div class="indicator"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  < <!-- Second Last Section -->
    <section class="second-last">
      <div class="container-fluid position-relative mt-4">
        <img src="images/289cee8366eb80812bac7a931b7b0ba3c7a367f4.jpg" alt="Shop Banner"
          class="img-fluid w-100 second-last-img" loading="lazy">
        <div class="second-last-content">
          <h1>CUSTOMIZED <br>GIFT</h1>
          <p>GET A CUSTOMIZED PACKAGE FOR A PERFECT GIFT</p>
          <a href="#"><button>SHOP NOW</button></a>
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
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 1" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 2" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 3" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 4" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 5" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 6" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
              <a href="#">
                <div class="collection-item1">
                  <img src="images/0d6e21d2dc383779bacbb1eaf0e393f7833fd621.jpg" alt="Collection 7" loading="lazy">
                </div>
                <p>Elegant Dress</p>
              </a>
            </div>
            <i class="bi bi-chevron-right carousel-icon right"></i>
          </div>
          <div class="text-center mt-3">
            <a href="#"><button class="view-all-btn">VIEW ALL</button></a>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>



</body>

</html>