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
            <li><a class="dropdown-item text-white" href="#"><i class="bi bi-bag me-2 text-warning"></i>New Arrivals</a>
            </li>
            <li><a class="dropdown-item text-white" href="#"><i class="bi bi-star me-2 text-warning"></i>Best
                Sellers</a></li>
            <li><a class="dropdown-item text-white" href="#"><i class="bi bi-heart me-2 text-warning"></i>Trending
                Now</a></li>
            <li><a class="dropdown-item text-white" href="#"><i class="bi bi-gem me-2 text-warning"></i>Luxury
                Collection</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home.index')}}">HOME</a></li>
        <li class="nav-item"><a class="nav-link" href="#">ABOUT</a></li>
        <li class="nav-item"><a class="nav-link" href="#">CONTACT</a></li>
        <li class="nav-item"><a class="nav-link" href="#">STORES</a></li>
        <li class="nav-item"><a class="nav-link" href="#">FEEDBACK</a></li>
      </ul>

      <div class="navbar-icons d-flex">
        <i class="bi bi-search"></i>
        <a href="{{ route('home.cart') }}"><i class="bi bi-cart"></i></a>
        <a href="{{ route('dashboard') }}"><i class="bi bi-person"></i></a>
      </div>
    </div>
  </nav>