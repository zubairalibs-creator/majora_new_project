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
/* ✅ Responsive fix for mobile (below 768px) */
@media (max-width: 660px) {
  
  /* Highlight box smaller and nicely placed */
  .highlight-box {
    width: 70%;
    top: -88px;
    right: -8px;
    padding: 10px;
    font-size: 12px;
    height: auto;
    border: 1px solid #000;
    border-radius: 10px;
        
  }
  h2{
    text-align: center;
    
  }

  /* Button smaller and centered */
  .our-team-btn {
    border-radius: 30px;
    margin-top: 1px;
    width: 40%;
  }

  /* Reduce about section image height */
  .about-img {
    height: 880px;
    object-fit: cover; /* prevent image stretch */
  }

  /* Fix section spacing */
  .men-section {
    margin-bottom: -140px !important;
  }

  /* ✅ Image & text alignment in features */
  .feature-icon img {
    margin-left: 0;
  }

  .div-dog {
    text-align: left !important;
    padding-left: 8px; /* small spacing for clean look */
  }
  .about-heading {
  text-align: center !important;
  width: 100%;
  display: block;
}
}

    
</style>
</head>
<body>
  @include('master.navbar')



  <!-- About Us Section -->
 <section class="men-section mt-0" style="margin-bottom:-160px;">
  <div class="container">
      <h2 class="mb-5 text-center fount about-heading">ABOUT US</h2>


      <div class="row align-items-center">
          <!-- Left Column -->
          <div class="col-7 col-md-7 text-start mb-4 mb-lg-0">
              <h2 class="fw-bold fs-2 mb-3 fount">We Help To Get Solutions  </h2>
              <p class="fount" style="font-size: 16px; line-height: 1.8;">
                  Welcome to our platform! We are passionate about delivering quality, reliability, and a seamless shopping experience. 
                  Our mission is to bring you the best products at competitive prices while maintaining the highest level of customer satisfaction.
              </p>

             <div class="row gy-4 mt-4">

                <!-- Feature 1 -->
                <div class="col-lg-6 col-md-6 col-12 d-flex flex-column flex-lg-row align-items-center text-center text-lg-start">
                    <div class="feature-icon me-lg-3 mb-3 mb-lg-0" style="width: 80px; height: 100px;">
                    <img src="{{ asset('images/Group.png') }}" alt="" style="width:70px; height: 80px; margin-top:10px;">
                    </div>
                    <div>
                    <h6 class="fw-bold fs-4 mb-1 fount  div-dog">Lorem Ipsum</h6>
                    <p class="fount mb-0 small text-muted" style="width:185px; margin: 0 auto;">
                        Lorem Ipsum is simply dummy
                        text of the printing and
                        typesetting industry.
                    </p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="col-lg-6 col-md-6 col-12 d-flex flex-column flex-lg-row align-items-center text-center text-lg-start">
                    <div class="feature-icon me-lg-3 mb-3 mb-lg-0" style="width: 80px; height: 110px;">
                    <img src="{{ asset('images/Group (1).png') }}" alt="" style="width:65px; height: 110px; margin-top:-13px;">
                    </div>
                    <div>
                    <h6 class="fw-bold fs-4 mb-1 fount  div-dog">Lorem Ipsum</h6>
                    <p class="fount mb-0 small text-muted" style="width:185px; margin: 0 auto;">
                        Lorem Ipsum is simply dummy
                        text of the printing and
                        typesetting industry.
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



    <!-- JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</html>
