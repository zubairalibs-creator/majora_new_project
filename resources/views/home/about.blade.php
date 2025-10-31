<!DOCTYPE html>
<html lang="en">
<head>
 @include('master.header')
<link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&display=swap" rel="stylesheet">
 <link href="https://fonts.googleapis.com/css2?family=Cormorant+SC:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    .men-section {
        background-color: #ffe6f0;
        display: flex;
        align-items: center;
        padding: 60px 0;
    } 
    .fount{
    font-family: 'Cormorant SC', serif;
  }


 .feature-icon {
    width: 50px;
    height: 80px;
}
.feature-icon i {
    font-size: 80px;
}

    .highlight-box {
        background-color: #ffe6f0;
        width: 30%;
        margin: 0 auto;
        border: 1px solid #000;
        border-bottom: none;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
        padding: 15px;
        position: relative;
        top: -100px;
       
        font-size: 14px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .our-team-btn {
        border-radius: 30px;
        margin-top: 40px;
        width: 30%;
       padding: 10px;
    }

    .about-img {
        height: 550px;
        width: 100%;
        object-fit: cover;
        border-radius: 20px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    /* ✅ Responsive fix for mobile */
    @media (max-width: 768px) {
        .highlight-box {
            width: 70%;
            top: -80px; /* less overlap */
            padding: 10px;
            font-size: 12px;
            height: auto; /* make height adjust naturally */
            right: -10px; /* move a bit to the right */
            

        }

        .our-team-btn {
        border-radius: 30px;
        margin-top: 1px;
        width: 40%;
    }

        .about-img {
            height: 700px; /* reduce image height on mobile */
        }

          .men-section {
            margin-bottom:-140px !important;
      
    }
         
      
    }
    
</style>
</head>
<body>
  @include('master.navbar')



  <!-- About Us Section -->
 <section class="men-section mt-0" style="margin-bottom:-160px;">
  <div class="container">
      <h2 class="mb-5 text-center fount">ABOUT US</h2>

      <div class="row align-items-center">
          <!-- Left Column -->
          <div class="col-7 col-md-7 text-start mb-4 mb-lg-0">
              <h2 class="fw-bold fs-2 mb-3 fount">Who We Are</h2>
              <p class="fount" style="font-size: 16px; line-height: 1.8;">
                  Welcome to our platform! We are passionate about delivering quality, reliability, and a seamless shopping experience. 
                  Our mission is to bring you the best products at competitive prices while maintaining the highest level of customer satisfaction.
              </p>

              <div class="row gy-4 mt-4">
                 
                    <!-- Feature 1 -->
                    <div class="col-lg-6 col-md-6 col-12 d-flex align-items-center">
                        <div class="feature-icon me-3">
                            <i class="bi bi-rocket-takeoff fs-2"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold fs-4 mb-1 fount">High Quality</h6>
                            <p class="fount mb-0 small text-muted">
                                We ensure premium quality in every product we offer.
                            </p>
                        </div>
                    </div>

                    <!-- Feature 2 -->
                    <div class="col-lg-6 col-md-6 col-12 d-flex align-items-center">
                        <div class="feature-icon me-3">
                            <i class="bi bi-lightbulb fs-1"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold fs-4 mb-1 fount">24/7 Support</h6>
                            <p class="fount mb-0 small text-muted">
                                Our support team is always here to assist you.
                            </p>
                        </div>
                    </div>
                </div>

                  <!-- Button -->
                <div class="text-start mt-3 mt-lg-5 text-center text-lg-start">
                    <a href="/team" class="btn btn-dark our-team-btn" aria-label="Meet Our Team">
                        Our Team
                    </a>
                </div>

              
          </div>

          <!-- Right Column -->
          <div class="col-5 col-md-5 text-center">
              <img src="{{ asset('images/07cd30a5fbc750fab49f45fde83645f53cdbfdca.jpg') }}" 
                   alt="Our team collaborating to deliver quality products" 
                   class="img-fluid shadow about-img">
          </div>
      </div>

      <!-- Highlight Box -->
<div class="highlight-box py-2 py-md-4">
    <p class="fount text-dark mb-1">Lorem Ipsum is simply dummy</p>
    <h5 class="text-dark mb-1 fount">Looking for help?</h5>
    <p class="fount text-dark mb-0">
        Lorem Ipsum is simply dummy text of the printing and typesetting industry.
    </p>
</div>

  </div>
</section>


  @include('master.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
