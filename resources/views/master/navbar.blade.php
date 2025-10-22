<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <a class="navbar-brand" href="#">
    <img src="{{ asset('images/40a02fa4144f2eee0d53bf57c96c14d50dc6d443 (1).png') }}" alt="Logo" style="height: 70px;">
  </a>

  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarContent">
    <ul class="navbar-nav mx-auto">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle text-white d-flex align-items-center gap-1" href="#"
          id="collectionDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          COLLECTION <i class="bi bi-chevron-down"></i>
        </a>
        <ul class="dropdown-menu bg-dark border-0 shadow text-center" aria-labelledby="collectionDropdown">
          <li><a class="dropdown-item text-white" href="#"><i class="bi bi-bag me-2 text-warning"></i>New Arrivals</a></li>
          <li><a class="dropdown-item text-white" href="#"><i class="bi bi-star me-2 text-warning"></i>Best Sellers</a></li>
          <li><a class="dropdown-item text-white" href="#"><i class="bi bi-heart me-2 text-warning"></i>Trending Now</a></li>
          <li><a class="dropdown-item text-white" href="#"><i class="bi bi-gem me-2 text-warning"></i>Luxury Collection</a></li>
        </ul>
      </li>
      <li class="nav-item"><a class="nav-link" href="{{ route('home.index')}}">HOME</a></li>
      <li class="nav-item"><a class="nav-link" href="#">ABOUT</a></li>
      <li class="nav-item"><a class="nav-link" href="#">CONTACT</a></li>
      <li class="nav-item"><a class="nav-link" href="#">STORES</a></li>
      <li class="nav-item"><a class="nav-link" href="#">FEEDBACK</a></li>
    </ul>

    <!-- Right Side Icons -->
    <div class="navbar-icons d-flex align-items-center gap-3">
      <!-- Search Icon -->
      <i class="bi bi-search fs-5 text-white" style="cursor:pointer;" data-bs-toggle="modal" data-bs-target="#searchModal"></i>

      <!-- Cart -->
      <a href="{{ route('home.cart') }}" class="text-white"><i class="bi bi-cart fs-5"></i></a>

      <!-- Profile -->
      <a href="{{ route('dashboard') }}" class="text-white"><i class="bi bi-person fs-5"></i></a>  <li class="nav-item dropdown d-flex align-items-center">
          <!-- 🌐 Language Icon -->
          <a class="nav-link dropdown-toggle text-white p-0" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-translate fs-5 me-1"></i> <!-- Language icon -->
          </a>

          <!-- Dropdown Menu -->
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdown">
            <li>
              <a class="dropdown-item" href="{{ route('lang.switch', 'en') }}">
                English
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="{{ route('lang.switch', 'ar') }}">
                العربية
              </a>
            </li>
          </ul>
        </li>



    </div>
  </div>
</nav>

<!-- 🔍 Search Modal -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3" style="border-radius: 0;"> <!-- 🧱 Border-radius removed -->
      <div class="modal-header border-0">
        <h5 class="modal-title" id="searchModalLabel">Search Products</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form id="searchForm">
          <div class="input-group">
            <input style="border-radius:5px !important;" type="text" id="searchInput" class="form-control" placeholder="Type product name..." required>
            <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i></button>
          </div>
        </form>

        <!-- Search Results -->
        <div id="searchResults" class="mt-3"></div> 
      </div>
    </div>
  </div>
</div>
