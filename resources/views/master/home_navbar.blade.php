<style>
  /* Mobile font size */
  .nav-responsive {
    font-size: 0.85rem; /* smaller for mobile */
  }

  /* Large screen font size */
  @media (min-width: 992px) {
    .nav-responsive {
      font-size: 1.1rem; /* normal for large screens */
    }
  }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 px-4">
  <div class="container-fluid position-relative">
    <!-- Logo for desktop (centered) -->
    <div class="d-none d-lg-block position-absolute start-50 translate-middle-x mt-5">
      <a class="navbar-brand" href="#">
        <img src="{{ asset('images/40a02fa4144f2eee0d53bf57c96c14d50dc6d443 (1).png') }}" alt="Logo" style="height: 80px;">
      </a>
    </div>

    <!-- Logo for mobile (left) -->
    <div class="d-lg-none">
      <a class="navbar-brand" href="#">
        <img src="{{ asset('images/40a02fa4144f2eee0d53bf57c96c14d50dc6d443 (1).png') }}" alt="Logo" style="height: 60px;">
      </a>
    </div>

    <!-- Top Icons: Mobile Only -->
    <div class="d-flex d-lg-none align-items-center gap-3 ms-auto">
      <i class="bi bi-search fs-5 text-white" style="cursor:pointer;" data-bs-toggle="modal" data-bs-target="#searchModal"></i>
      <a href="{{ route('home.cart') }}" class="text-white"><i class="bi bi-cart fs-5"></i></a>
      <a href="{{ route('dashboard') }}" class="text-white"><i class="bi bi-person fs-5"></i></a>

      <!-- Language Dropdown -->
      <div class="dropdown">
        <a class="nav-link dropdown-toggle text-white p-0" href="#" id="languageDropdownMobile" data-bs-toggle="dropdown">
          <i class="bi bi-translate fs-5"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdownMobile">
          <li><a class="dropdown-item" href="{{ route('lang.switch', 'en') }}">English</a></li>
          <li><a class="dropdown-item" href="{{ route('lang.switch', 'ar') }}">العربية</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Navigation Menu -->
  <div class="mt-5 d-flex justify-content-center" style="margin-top: 70px !important;">
    <ul class="navbar-nav d-flex flex-row flex-wrap gap-2 text-center">
      <li class="nav-item"><a class="nav-link nav-responsive" href="{{ route('home.categories') }}">COLLECTION</a></li>
      <li class="nav-item"><a class="nav-link nav-responsive" href="{{ route('home.index') }}">HOME</a></li>
      <li class="nav-item"><a class="nav-link nav-responsive" href="{{ route('home.about') }}">ABOUT</a></li>
      <li class="nav-item"><a class="nav-link nav-responsive" href="{{ route('home.contact') }}">CONTACT</a></li>
      <li class="nav-item"><a class="nav-link nav-responsive" href="#">STORES</a></li>
      <li class="nav-item"><a class="nav-link nav-responsive" href="{{ route('home.feedback') }}">FEEDBACK</a></li>
    </ul>
  </div>

  <!-- Bottom Icons: Large Screens Only -->
 <div class="d-none d-lg-flex align-items-center gap-3 ms-auto" 
     style="width: 10%;position: relative; margin-top: -40px !important;">

    <i class="bi bi-search fs-5 text-white" style="cursor:pointer;" data-bs-toggle="modal" data-bs-target="#searchModal"></i>
    <a href="{{ route('home.cart') }}" class="text-white"><i class="bi bi-cart fs-5"></i></a>
    <a href="{{ route('dashboard') }}" class="text-white"><i class="bi bi-person fs-5"></i></a>

    <!-- Language Dropdown -->
    <div class="dropdown">
      <a class="nav-link dropdown-toggle text-white p-0" href="#" id="languageDropdownDesktop" data-bs-toggle="dropdown">
        <i class="bi bi-translate fs-5"></i>
      </a>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdownDesktop">
        <li><a class="dropdown-item" href="{{ route('lang.switch', 'en') }}">English</a></li>
        <li><a class="dropdown-item" href="{{ route('lang.switch', 'ar') }}">العربية</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- 🔍 Search Modal -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3 rounded-4">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="searchModalLabel">Search Products</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="searchForm">
          <div class="input-group">
            <input type="text" id="searchInput" class="form-control" placeholder="Type product name..." required>
            <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i></button>
          </div>
        </form>
        <div id="searchResults" class="mt-3"></div>
      </div>
    </div>
  </div>
</div>
