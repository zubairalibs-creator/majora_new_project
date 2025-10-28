<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 px-4 position-relative">

  <!-- Logo -->
  <div class="container-fluid position-relative">
    <!-- Desktop Logo (centered) -->
    <div class="d-none d-lg-block position-absolute start-50 translate-middle-x mt-5">
      <a class="navbar-brand" href="#">
        <img src="{{ asset('images/40a02fa4144f2eee0d53bf57c96c14d50dc6d443 (1).png') }}" alt="Logo" style="height:80px;">
      </a>
    </div>

    <!-- Mobile Logo (left) -->
    <div class="d-lg-none">
      <a class="navbar-brand" href="#">
        <img src="{{ asset('images/40a02fa4144f2eee0d53bf57c96c14d50dc6d443 (1).png') }}" alt="Logo" style="height:60px;">
      </a>
    </div>

    <!-- Mobile Icons (top-right) -->
    <div class="d-flex d-lg-none align-items-center gap-3 ms-auto">
      <i class="bi bi-search fs-5 text-white" data-bs-toggle="modal" data-bs-target="#searchModal" style="cursor:pointer;"></i>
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
  <div class="mt-5 d-flex justify-content-center">
    <ul class="navbar-nav d-flex flex-row flex-wrap gap-2 text-center nav-responsive">
      <li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="collectionDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    COLLECTION
    <i class="bi bi-chevron-down ms-1"></i> <!-- Bootstrap icon -->
  </a>
  <ul class="dropdown-menu bg-dark" aria-labelledby="collectionDropdown">
    <li><a class="dropdown-item  text-white" href="{{ route('home.categories', ['id' => 1]) }}">Category 1</a></li>
    <li><a class="dropdown-item  text-white" href="{{ route('home.categories', ['id' => 2]) }}">Category 2</a></li>
    <li><a class="dropdown-item  text-white" href="{{ route('home.categories', ['id' => 3]) }}">Category 3</a></li>
    <li><a class="dropdown-item  text-white" href="{{ route('home.categories', ['id' => 4]) }}">Category 4</a></li>
    <li><a class="dropdown-item  text-white" href="{{ route('home.categories', ['id' => 5]) }}">Category 5</a></li>
  </ul>
</li>

      <li class="nav-item"><a class="nav-link" href="{{ route('home.index') }}">HOME</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ route('home.about') }}">ABOUT</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ route('home.contact') }}">CONTACT</a></li>
      <li class="nav-item"><a class="nav-link" href="#">STORES</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ route('home.feedback') }}">FEEDBACK</a></li>
    </ul>
  </div>

  <!-- Desktop Icons (bottom-right) -->
  <div class="d-none d-lg-flex align-items-center gap-3 ms-auto" style="position: absolute; right: 0; top: 40%; padding:20px;">
    <i class="bi bi-search fs-5 text-white" data-bs-toggle="modal" data-bs-target="#searchModal" style="cursor:pointer;"></i>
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
            <input type="text" id="searchInput" class="form-control" placeholder="Type product name..." required style=" background-color: #fff !important; border-radius: 0px !important;">
            <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i></button>
          </div>
        </form>
        <div id="searchResults" class="mt-3"></div>
      </div>
    </div>
  </div>
</div>

<!-- Navbar font responsive -->
<style>
  .nav-responsive {
    font-size: 0.85rem; /* mobile */
  }

  @media (min-width: 992px) {
    .nav-responsive {
      font-size: 1.1rem; /* desktop */
    }
  }
</style>
