 <nav class="navbar navbar-expand-lg navbar-dark">
      <!-- Logo -->
      <a class="navbar-brand" href="#">
        <img src="{{ asset('images/40a02fa4144f2eee0d53bf57c96c14d50dc6d443 (1).png') }}" alt="Logo" style="height: 70px;">
      </a>

      <!-- Toggler -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Collapsible Content -->
      <div class="collapse navbar-collapse" id="navbarContent">
        <!-- Centered Menu -->
        <!-- HTML -->
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link" href="{{ route('home.categories')}}">COLLECTION</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('home.index')}}">HOME</a></li>
          <li class="nav-item"><a class="nav-link" href="#">ABOUT</a></li>
          <li class="nav-item"><a class="nav-link" href="#">CONTACT</a></li>
          <li class="nav-item"><a class="nav-link" href="#">STORES</a></li>
          <li class="nav-item"><a class="nav-link" href="#">FEEDBACK</a></li>
        </ul>


        <!-- Right Side Icons -->
        <div class="navbar-icons d-flex">
          <i class="bi bi-search"></i>
          <a href="{{ route('home.cart') }}"><i class="bi bi-cart"></i></a>
          <a href="{{ route('dashboard') }}"><i class="bi bi-person"></i></a>
        </div>
      </div>
    </nav>