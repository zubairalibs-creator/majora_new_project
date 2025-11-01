<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2  bg-white my-2" id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand px-4 py-3 m-0" href=" https://demos.creative-tim.com/material-dashboard/pages/dashboard " target="_blank">
        <img src="{{ asset('assets/img/logo-ct-dark.png') }}" class="navbar-brand-img" width="26" height="26" alt="main_logo">
        <span class="ms-1 text-sm text-dark">Creative Tim</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0 mb-2">
    <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
      <ul class="navbar-nav">




        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('dashboard') ? 'active bg-dark text-white' : 'text-dark' }}" 
            href="{{ route('dashboard') }}">
              <i class="material-symbols-rounded opacity-5">dashboard</i>
              <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>
         
       




      @if(userHasRole('Admin'))

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active bg-dark text-white' : 'text-dark' }}" href="{{ route('admin.settings') }}">
            <i class="material-symbols-rounded opacity-5">account_circle</i>
            <span class="nav-link-text ms-1">My Profile</span>
          </a>
        </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.category.*') ? 'active bg-dark text-white' : 'text-dark' }}" href="{{ route('admin.category.index') }}">
              <i class="material-symbols-rounded opacity-5">category</i>
              <span class="nav-link-text ms-1">Categories</span>
            </a>
          </li>
          
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.product.*') ? 'active bg-dark text-white' : 'text-dark' }}" href="{{ route('admin.product.index') }}">
              <i class="material-symbols-rounded opacity-5">inventory_2</i>
              <span class="nav-link-text ms-1">Products</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.brands.*') ? 'active bg-dark text-white' : 'text-dark' }}" href="{{ route('admin.brands.index') }}" 
              href="{{ route('admin.brands.index') }}">
                <i class="material-symbols-rounded opacity-5">branding_watermark</i>
                <span class="nav-link-text ms-1">Brands</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.product.reviews.*') ? 'active bg-dark text-white' : 'text-dark' }}" 
              href="{{ route('admin.product.reviews.index') }}">
                <i class="material-symbols-rounded opacity-5">reviews</i>
                <span class="nav-link-text ms-1">Reviews</span>
            </a>
          </li>
          
         <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.customers.index') }}">
              <i class="material-symbols-rounded opacity-5">groups</i>
              <span class="nav-link-text ms-1">Customers</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.reports.top-customers') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.reports.top-customers') }}">
              <i class="material-symbols-rounded opacity-5">star</i>
              <span class="nav-link-text ms-1">Top Customers</span>
          </a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.orders.index') }}">
              <i class="material-symbols-rounded opacity-5">shopping_bag</i>
              <span class="nav-link-text ms-1">Orders</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.reports.sales') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.reports.sales') }}">
              <i class="material-symbols-rounded opacity-5">bar_chart</i>
              <span class="nav-link-text ms-1">Sales Report</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.countries.*') ? 'active bg-dark text-white' : 'text-dark' }}" 
            href="{{ route('admin.countries.index') }}">
            <i class="material-symbols-rounded opacity-5">public</i>
            <span class="nav-link-text ms-1">Country</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.states.*') ? 'active bg-dark text-white' : 'text-dark' }}" 
            href="{{ route('admin.states.index') }}">
            <i class="material-symbols-rounded opacity-5">map</i>
            <span class="nav-link-text ms-1">States</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.cities.*') ? 'active bg-dark text-white' : 'text-dark' }}" 
            href="{{ route('admin.cities.index') }}">
            <i class="material-symbols-rounded opacity-5">location_city</i>
            <span class="nav-link-text ms-1">City</span>
          </a>
        </li>

      </li>
      <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.coupons.index') }}">
              <i class="material-symbols-rounded opacity-5">local_activity</i>
              <span class="nav-link-text ms-1">Coupons</span>
          </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.newsletter.*') ? 'active bg-dark text-white' : 'text-dark' }}"
          href="{{ route('admin.newsletter.index') }}">
            <i class="material-symbols-rounded opacity-5">mail</i>
            <span class="nav-link-text ms-1">Newsletter</span>
        </a>
      </li>





    

      @elseif(userHasRole('User'))

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('user.profile.edit') ? 'active bg-dark text-white' : 'text-dark' }}" 
              href="{{ route('user.profile.edit') }}">
              <i class="material-symbols-rounded opacity-5">person</i>
              <span class="nav-link-text ms-1">My Profile</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('user.orders.index') ? 'active bg-dark text-white' : 'text-dark' }}" 
            href="{{ route('user.orders.index') }}">
              <i class="material-symbols-rounded opacity-5">shopping_cart</i>
              <span class="nav-link-text ms-1">My Orders</span>
          </a>
        </li>

      @endif




        
        
        <!-- <li class="nav-item">
          <a class="nav-link text-dark" href="pages/tables.html">
            <i class="material-symbols-rounded opacity-5">table_view</i>
            <span class="nav-link-text ms-1">Tables</span>
          </a>
        </li> -->

        <!-- <li class="nav-item">
          <a class="nav-link text-dark" href="pages/billing.html">
            <i class="material-symbols-rounded opacity-5">receipt_long</i>
            <span class="nav-link-text ms-1">Billing</span>
          </a>
        </li> -->

        <!-- <li class="nav-item">
          <a class="nav-link text-dark" href="pages/virtual-reality.html">
            <i class="material-symbols-rounded opacity-5">view_in_ar</i>
            <span class="nav-link-text ms-1">Virtual Reality</span>
          </a>
        </li> -->

        <!-- <li class="nav-item">
          <a class="nav-link text-dark" href="pages/rtl.html">
            <i class="material-symbols-rounded opacity-5">format_textdirection_r_to_l</i>
            <span class="nav-link-text ms-1">RTL</span>
          </a>
        </li> -->

        <!-- <li class="nav-item">
          <a class="nav-link text-dark" href="pages/notifications.html">
            <i class="material-symbols-rounded opacity-5">notifications</i>
            <span class="nav-link-text ms-1">Notifications</span>
          </a>
        </li> -->

        <!-- <li class="nav-item mt-3">
          <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">Account pages</h6>
        </li> -->

        <!-- <li class="nav-item">
          <a class="nav-link text-dark" href="pages/profile.html">
            <i class="material-symbols-rounded opacity-5">person</i>
            <span class="nav-link-text ms-1">Profile</span>
          </a>
        </li> -->

        <!-- <li class="nav-item">
          <a class="nav-link text-dark" href="pages/sign-in.html">
            <i class="material-symbols-rounded opacity-5">login</i>
            <span class="nav-link-text ms-1">Sign In</span>
          </a>
        </li> -->

        <!-- <li class="nav-item">
          <a class="nav-link text-dark" href="pages/sign-up.html">
            <i class="material-symbols-rounded opacity-5">assignment</i>
            <span class="nav-link-text ms-1">Sign Up</span>
          </a>
        </li> -->

      </ul>
    </div>
  </aside>
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <!-- Navbar -->
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-3 shadow-none border-radius-xl" id="navbarBlur" data-scroll="true">
      <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a></li>
            <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Dashboard</li>
          </ol>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <div class="ms-md-auto pe-md-3 d-flex align-items-center">
            <div class="input-group input-group-outline">
              <label class="form-label">Type here...</label>
              <input type="text" class="form-control">
            </div>
          </div>
          <ul class="navbar-nav d-flex align-items-center  justify-content-end">            
            
            <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                <div class="sidenav-toggler-inner">
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                </div>
              </a>
            </li>
          <li class="nav-item dropdown px-3 d-flex align-items-center">
            <!-- Dropdown Toggle -->
            <a class="nav-link dropdown-toggle text-body p-0" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="material-symbols-rounded me-1"></i> Language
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

            <li class="nav-item dropdown pe-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-body p-0" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="material-symbols-rounded">notifications</i>
              </a>
              <ul class="dropdown-menu  dropdown-menu-end  px-2 py-3 me-sm-n4" aria-labelledby="dropdownMenuButton">
                <li class="mb-2">
                  <a class="dropdown-item border-radius-md" href="javascript:;">
                    <div class="d-flex py-1">
                      <div class="my-auto">
                        <img src="{{ asset('assets/img/team-2.jpg') }}" class="avatar avatar-sm  me-3 ">
                      </div>
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="text-sm font-weight-normal mb-1">
                          <span class="font-weight-bold">New message</span> from Laur
                        </h6>
                        <p class="text-xs text-secondary mb-0">
                          <i class="fa fa-clock me-1"></i>
                          13 minutes ago
                        </p>
                      </div>
                    </div>
                  </a>
                </li>
                <li class="mb-2">
                  <a class="dropdown-item border-radius-md" href="javascript:;">
                    <div class="d-flex py-1">
                      <div class="my-auto">
                        <img src="{{ asset('assets/img/small-logos/logo-spotify.svg') }}" class="avatar avatar-sm bg-gradient-dark  me-3 ">
                      </div>
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="text-sm font-weight-normal mb-1">
                          <span class="font-weight-bold">New album</span> by Travis Scott
                        </h6>
                        <p class="text-xs text-secondary mb-0">
                          <i class="fa fa-clock me-1"></i>
                          1 day
                        </p>
                      </div>
                    </div>
                  </a>
                </li>
                <li>
                  <a class="dropdown-item border-radius-md" href="javascript:;">
                    <div class="d-flex py-1">
                      <div class="avatar avatar-sm bg-gradient-secondary  me-3  my-auto">
                        <svg width="12px" height="12px" viewBox="0 0 43 36" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                          <title>credit-card</title>
                          <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <g transform="translate(-2169.000000, -745.000000)" fill="#FFFFFF" fill-rule="nonzero">
                              <g transform="translate(1716.000000, 291.000000)">
                                <g transform="translate(453.000000, 454.000000)">
                                  <path class="color-background" d="M43,10.7482083 L43,3.58333333 C43,1.60354167 41.3964583,0 39.4166667,0 L3.58333333,0 C1.60354167,0 0,1.60354167 0,3.58333333 L0,10.7482083 L43,10.7482083 Z" opacity="0.593633743"></path>
                                  <path class="color-background" d="M0,16.125 L0,32.25 C0,34.2297917 1.60354167,35.8333333 3.58333333,35.8333333 L39.4166667,35.8333333 C41.3964583,35.8333333 43,34.2297917 43,32.25 L43,16.125 L0,16.125 Z M19.7083333,26.875 L7.16666667,26.875 L7.16666667,23.2916667 L19.7083333,23.2916667 L19.7083333,26.875 Z M35.8333333,26.875 L28.6666667,26.875 L28.6666667,23.2916667 L35.8333333,23.2916667 L35.8333333,26.875 Z"></path>
                                </g>
                              </g>
                            </g>
                          </g>
                        </svg>
                      </div>
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="text-sm font-weight-normal mb-1">
                          Payment successfully completed
                        </h6>
                        <p class="text-xs text-secondary mb-0">
                          <i class="fa fa-clock me-1"></i>
                          2 days
                        </p>
                      </div>
                    </div>
                  </a>
                </li>
              </ul>
            </li>
            <li class="nav-item d-flex align-items-center">
                <a href="#" class="nav-link text-body font-weight-bold px-0"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i style="font-size:24px; margin-bottom: 5px;" class="fa">&#xf08b;</i>
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>

          </ul>
        </div>
      </div>
    </nav>
    <!-- End Navbar -->
    
    <div class="container-fluid py-2" style="padding-right: 20px;">
      <div class="row">
        {{ $slot }}
      </div>
    </div>

    
  </main>