<head>
  <meta name="viewport" content="width=device-width, initial-scale=1">

</head>

<style>
  /* ========================================
     Global Navbar Styles
  ======================================== */
  .navbar {
    width: 100%;
    height: 150px;
    background-color: #161616;
    border-radius: 0 0 20px 20px !important;
    padding: 10px 20px;
    position: relative;
    z-index: 1000;
  }

  .nav-link {
  color: white;
    
    font-size: 16px;
    text-transform: uppercase;
    font-weight: 500;
    transition: color 0.3s ease;
    margin-top: 80px;
   
  }

  .nav-link:hover,
  .nav-link:focus,
  .nav-link:active {
    color: #fff !important;
    background: none !important;
    outline: none !important;
    text-decoration: none !important;
  }

  /* Remove focus or active styles too */
  .navbar-nav .nav-link:focus,
  .navbar-nav .nav-link:active {
    color: white !important;
    background: none !important;
    outline: none !important;
  }

  /* Large screen font size */
  @media (min-width: 992px) {
    .nav-responsive {
      font-size: 1.1rem;
    }
  }

  /* Logo */
  .navbar-logo {
    height: 60px;
    z-index: 1;
  }

  .navbar-center-logo {
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1;
  }

  .navbar-nav {
    position: relative;
    z-index: 5;
  }

  /* Icons */
  .navbar-icons i {
    font-size: 1.4rem;
    color: #fff;
    cursor: pointer;
    transition: color 0.3s ease;
       margin-top: 80px;
  }

  .navbar-icons i:hover {
    color: #ffb6c1;
  }

  /* Responsive Text */
  .nav-responsive {
    font-size: 0.85rem;
    color: white;
  }



  .dropdown-menu {
    background-color: #000 !important;
}

.dropdown-menu .dropdown-item {
    color: #fff !important;
}

.dropdown-menu .dropdown-item:hover {
    background-color: transparent !important;
    color: #fff !important;
}


 /* ========================================
   Fix: Center Logo on Large Screens
======================================== */
@media (min-width: 992px) {
  .navbar-center-logo {
    position: absolute;
    top: 50%;                      /* Center vertically */
    left: 50%;                     /* Center horizontally */
    transform: translate(-50%, -50%); /* Perfect center */
    z-index: 10;
  }
  .navbar-logo {
    height: 70px;                  /* Adjust size if needed */
    display: block;
  }
}
/* ========================================
   Tablet & Mobile (max-width: 768px)
======================================== */
@media screen and (max-width: 576px) and (min-width: 360px) {
  .navbar {
    width: 100%;
    padding: 0;
   height: 120px;
  }
  .nav-link {
    margin-top: 10px;
    font-size: 8px;
    font-weight: 190;
    
  }
  .navbar-icons i {
    font-size: 1rem;
  }
  .navbar-nav {
    gap: 5px !important;
    flex-wrap: wrap;
    justify-content: center;
     align-items: left !important;
  }

  /* ✅ Collection Dropdown - Mobile Adjust */
  #collectionDropdown + .dropdown-menu {
    width: auto !important;                /* Auto adjust width */
    min-width: 90px !important;           /* Minimum dropdown width */
    max-width: 40% !important;             /* Limit max width */
                   /* Center dropdown */
    transform: translateX(-50%) !important;
    font-size: 7px !important;
   
    text-align: left !important;
    white-space: nowrap !important;        /* Prevent wrapping */
    overflow-x: auto !important;  
     background-color: #161616 !important;
             /* Allow horizontal scroll if needed */
  }

  #collectionDropdown + .dropdown-menu .dropdown-item {
    display: inline-block !important;      /* Keep each item inline */
    white-space: nowrap !important;        /* Prevent text wrapping */
    overflow: hidden !important;
    text-overflow: ellipsis !important;    /* Add “...” for long text */
    font-size: 7px !important;
    padding: 6px 10px !important;
    color: #fff !important;
     background-color: #161616 !important;
  }
}
  /* ========================================
     iPad Icons (sm to lg)
  ======================================== */
  @media (min-width: 576px) and (max-width: 991.98px) {
    .navbar-icons.position-absolute {
      top: -15%;
    }
  }
</style>

@php
    $cart = session('cart', []);
    $uniqueProductCount = is_array($cart) ? count($cart) : 0;
@endphp

<nav class="navbar navbar-expand-lg position-relative py-3 px-4">
  <div class="container-fluid position-relative">

    <!-- Centered Logo -->
    <div class="navbar-center-logo">
      <a class="navbar-brand" href="{{ route('home.index') }}">
        <img src="{{ asset('images/40a02fa4144f2eee0d53bf57c96c14d50dc6d443 (1).png') }}"
             alt="Logo" class="navbar-logo">
      </a>
    </div>

    <!-- 📱 iPad Icons -->
    <div class="d-none d-sm-flex d-lg-none align-items-center navbar-icons position-absolute end-0 p-3" style="top: -20%;">
      <i class="bi bi-search fs-5 text-white" style="cursor:pointer;" data-bs-toggle="modal" data-bs-target="#searchModal"></i>
      <a href="{{ route('home.cart') }}" class="text-white position-relative">
        <i class="bi bi-cart fs-5"></i>
        @if(isset($uniqueProductCount) && $uniqueProductCount > 0)
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge">
            {{ $uniqueProductCount }}
          </span>
        @endif
      </a>

      <a href="{{ route('dashboard') }}" class="text-white"><i class="bi bi-person" style="font-size:1.2rem;"></i></a>

      <div class="dropdown">
        <a class="dropdown-toggle text-white p-0" href="#" id="languageDropdownMobile" data-bs-toggle="dropdown">
          <i class="bi bi-translate" style="font-size:1.2rem;"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end bg-black text-white" aria-labelledby="languageDropdownMobile">
          <li><a class="dropdown-item text-white" href="{{ route('lang.switch', 'en') }}">English</a></li>
          <li><a class="dropdown-item text-white" href="{{ route('lang.switch', 'ar') }}">العربية</a></li>
        </ul>
      </div>
    </div>

    <!-- Navigation Menu -->
    <div class="mt-5 mt-lg-0 d-flex justify-content-center w-100">
      <ul class="navbar-nav d-flex flex-row flex-wrap gap-2 text-center">
        <!-- Collection Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link nav-responsive d-flex align-items-center" 
             href="#" id="collectionDropdown" data-bs-toggle="dropdown">
            {{ __('changed_lang.collection') }}
            <i class="bi bi-chevron-down ms-1"></i>
          </a>
          <ul class="dropdown-menu bg-black" aria-labelledby="collectionDropdown">
            @foreach($categories as $category)
              <li>
                <a class="dropdown-item text-white text-uppercase" 
                   href="{{ route('home.category', ['id' => $category->id]) }}">
                  {{ $category->category }}
                </a>
              </li>
            @endforeach
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link nav-responsive" href="{{ route('home.index') }}">{{ __('changed_lang.home') }}</a></li>
        <li class="nav-item"><a class="nav-link nav-responsive" href="{{ route('home.about') }}">{{ __('changed_lang.about') }}</a></li>
        <li class="nav-item"><a class="nav-link nav-responsive" href="{{ route('home.contact') }}">{{ __('changed_lang.contact') }}</a></li>
        <li class="nav-item"><a class="nav-link nav-responsive" href="#">{{ __('changed_lang.stores') }}</a></li>
        <li class="nav-item"><a class="nav-link nav-responsive" href="{{ route('feedback.index') }}">{{ __('changed_lang.feedback') }}</a></li>
      </ul>
    </div>

    <!-- 💻 Desktop Icons -->
    <div class="d-none d-lg-flex align-items-center gap-3 ms-auto" style="position: absolute; right: 0; top: 40%; padding:20px;">
      <i class="bi bi-search fs-5 text-white" data-bs-toggle="modal" data-bs-target="#searchModal" style="cursor:pointer;"></i>
      <a href="{{ route('home.cart') }}" class="text-white position-relative">
        <i class="bi bi-cart fs-5"></i>
        @if(isset($uniqueProductCount) && $uniqueProductCount > 0)
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge">
            {{ $uniqueProductCount }}
          </span>
        @endif
      </a>
      <a href="{{ route('dashboard') }}" class="text-white"><i class="bi bi-person fs-5"></i></a>

      <div class="dropdown">
        <a class="dropdown-toggle text-white p-0" href="#" id="languageDropdownDesktop" data-bs-toggle="dropdown">
          <i class="bi bi-translate"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end bg-black" aria-labelledby="languageDropdownDesktop">
          <li><a class="dropdown-item text-white" href="{{ route('lang.switch', 'en') }}">English</a></li>
          <li><a class="dropdown-item text-white" href="{{ route('lang.switch', 'ar') }}">العربية</a></li>
        </ul>
      </div>
    </div>
  </div>
</nav>

<!-- Search Modal -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3 rounded-4">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="searchModalLabel">{{ __('changed_lang.search_products') }}</h5>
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

<script>
document.addEventListener('DOMContentLoaded', () => {
  const searchForms = document.querySelectorAll('#searchForm');

  searchForms.forEach(form => {
    form.addEventListener('submit', function(e) {
      e.preventDefault();

      let query = this.querySelector('#searchInput').value.trim();
      let resultsDiv = this.closest('.modal-body').querySelector('#searchResults');

      if (!query) {
        resultsDiv.innerHTML = "<p class='text-muted'>Please enter a search term.</p>";
        return;
      }

      resultsDiv.innerHTML = "<p class='text-muted'>Searching...</p>";

      fetch(`{{ route('search.products') }}?query=${encodeURIComponent(query)}`)
        .then(res => res.json())
        .then(data => {
          if (!data.products || data.products.length === 0) {
            resultsDiv.innerHTML = "<p class='text-danger'>No products found.</p>";
            return;
          }

          let html = '<ul class="list-group">';
          data.products.forEach(p => {
            html += `
              <li class="list-group-item d-flex align-items-center">
                <img src="${p.image}" alt="${p.title}" width="50" height="50" class="me-3 rounded">
                <div>
                  <a href="/product/${p.id}" class="text-dark fw-bold">${p.title}</a><br>
                  <small class="text-muted">AED ${p.price}</small>
                </div>
              </li>`;
          });
          html += '</ul>';
          resultsDiv.innerHTML = html;
        })
        .catch(err => {
          console.error(err);
          resultsDiv.innerHTML = "<p class='text-danger'>Error fetching results.</p>";
        });
    });
  });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    function updateCartCount() {
        fetch('{{ route("cart.count") }}')
            .then(res => res.json())
            .then(data => {
                const badges = document.querySelectorAll('.cart-badge');
                badges.forEach(b => {
                    if (data.count > 0) {
                        b.textContent = data.count;
                        b.style.display = 'block';
                    } else {
                        b.style.display = 'none';
                    }
                });
            });
    }

    // Run immediately once on page load
    updateCartCount();

    // Also listen for manual event
    window.addEventListener('cart-updated', updateCartCount);
});
</script>