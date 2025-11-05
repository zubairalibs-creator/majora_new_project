

<!-- Footer -->
<style>
  .footer {
    background-color: #0D0D0D !important;
    color: #fff !important;
    padding: 40px 0;
  }

  .footer h5 {
    color: gold !important;
  }

  .footer p,
  .footer a {
    color: #fff !important;
    font-size: 14px;
  }

  .footer a:hover {
    color: #ddd !important;
  }

  .footer .list-unstyled a {
    text-decoration: none;
  }

  .footer .border-top {
    border-color: rgba(255, 255, 255, 0.1) !important;
  }

  .footer img {
    height: 25px;
    width: auto;
  }

  /* ========================
     Mobile View Adjustments
  ========================== */
  @media (max-width: 768px) {
    .footer .row {
      text-align: center;
    }

    .footer .col-12 {
      margin-bottom: 20px;
    }

    .footer .d-flex {
      justify-content: center;
    }

    /* Reorder columns on mobile */
    .footer .about-section {
      order: -3; /* 1st: About */
    }

    .footer .policy-section {
      order: -2; /* 2nd: Policy */
    }

    .footer .shop-section {
      order: -1; /* 3rd: Shop */
    }

    .footer .contact-section {
      order: 3; /* Last: Contact Us */
    }

    /* Hide payment icons but keep copyright */
    .footer .payment-icons {
      display: none !important;
    }

    .footer .copyright {
      text-align: center !important;
      width: 100%;
      margin-top: 20px;
    }
  }
</style>

<section class="footer text-white py-5" style="background-color: #0D0D0D;">
  <div class="container">
    <div class="text-center mb-4">
      <img src="{{ asset('images/40a02fa4144f2eee0d53bf57c96c14d50dc6d443 (1).png') }}" alt="Logo"
        style="width: 150px; height: auto;">
    </div>

    <div class="row text-center text-md-start">

      <!-- Contact Us (bottom on mobile) -->
      <div class="col-12 col-md-6 contact-section">
        <h5 class="text-warning fount">{{ __('changed_lang.contact_us') }}</h5>
        <p class="mt-4">{{ __('changed_lang.need_help') }}</p>
        <p>{{ __('changed_lang.contact_query_text') }}</p>
        <p>
          on
          <a href="mailto:support@majora.com" class="text-white">{{ __('changed_lang.support_email') }}</a>
          {{ __('changed_lang.or_call_us_at') }}
          <a href="tel:+012345678945" class="text-white">+01 2345678945</a>
        </p>
        <div class="d-flex justify-content-left align-items-start gap-3">
          <a href="#" class="text-white fs-5"><i class="bi bi-twitter"></i></a>
          <a href="#" class="text-white fs-5"><i class="bi bi-facebook" style="color: gold;"></i></a>
          <a href="#" class="text-white fs-5"><i class="bi bi-instagram"></i></a>
          <a href="#" class="text-white fs-5"><i class="bi bi-github"></i></a>
        </div>
      </div>

      <!-- About (top on mobile) -->
      <div class="col-12 col-md-2 mb-3 about-section">
        <h5 class="text-warning fount">{{ __('changed_lang.about') }}</h5>
        <ul class="list-unstyled mt-4">
          <li><a href="#" class="text-white text-decoration-none">{{ __('changed_lang.about_us') }}</a></li>
          <li><a href="#" class="text-white text-decoration-none">{{ __('changed_lang.our_story') }}</a></li>
          <li><a href="#" class="text-white text-decoration-none">{{ __('changed_lang.careers') }}</a></li>
        </ul>
      </div>

      <!-- Policy (second on mobile) -->
      <div class="col-12 col-md-2 mb-2 policy-section">
        <h5 class="text-warning fount">{{ __('changed_lang.policy') }}</h5>
        <ul class="list-unstyled mt-4">
          <li><a href="#" class="text-white text-decoration-none">{{ __('changed_lang.privacy_policy') }}</a></li>
          <li><a href="#" class="text-white text-decoration-none">{{ __('changed_lang.terms_of_service') }}</a></li>
          <li><a href="#" class="text-white text-decoration-none">{{ __('changed_lang.returns') }}</a></li>
        </ul>
      </div>

      <!-- Shop (third on mobile) -->
      <div class="col-12 col-md-2 mb-2 shop-section">
        <h5 class="text-warning fount">{{ __('changed_lang.shop') }}</h5>
        <ul class="list-unstyled mt-4">
          <li><a href="#" class="text-white text-decoration-none">{{ __('changed_lang.dresses') }}</a></li>
          <li><a href="#" class="text-white text-decoration-none">{{ __('changed_lang.accessories') }}</a></li>
          <li><a href="#" class="text-white text-decoration-none">{{ __('changed_lang.perfumes') }}</a></li>
        </ul>
      </div>

    </div>

    <!-- Bottom Row -->
    <div class="d-flex justify-content-between align-items-center flex-wrap py-3 border-top mt-5">
      <!-- Copyright (always visible, centered on mobile) -->
      <div class="copyright">
        <p class="m-0 small text-white">{{ __('changed_lang.copyright') }}</p>
      </div>

      <!-- Payment icons (hidden on mobile) -->
      <div class="d-flex gap-2 align-items-center payment-icons">
        <a href="#"><img src="{{ asset('images/Screenshot 2025-10-15 183916.png') }}" alt="Visa"></a>
        <a href="#"><img src="{{ asset('images/Screenshot 2025-10-15 183824.png') }}" alt="MasterCard"></a>
        <a href="#"><img src="{{ asset('images/Screenshot 2025-10-15 183730.png') }}" alt="PayPal"></a>
        <a href="#"><img src="{{ asset('images/Screenshot 2025-10-15 183628.png') }}" alt="Apple Pay"></a>
        <a href="#"><img src="{{ asset('images/Screenshot 2025-10-15 183524.png') }}" alt="Google Pay"></a>
      </div>
    </div>
  </div>
</section>

