<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2  bg-white my-2"
  id="sidenav-main">
  <div class="sidenav-header">
    <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
      aria-hidden="true" id="iconSidenav"></i>
    <a class="navbar-brand px-4 py-3 m-0" href="#" target="_blank">
      <img src="{{ asset('assets/img/logo-ct-dark.png') }}" class="navbar-brand-img" width="26" height="26"
        alt="main_logo">
      <span class="ms-1 text-sm text-dark">{{ __('changed_lang.brand_name') }}</span>
    </a>
  </div>
  <hr class="horizontal dark mt-0 mb-2">
  <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active bg-dark text-white' : 'text-dark' }}"
          href="{{ route('dashboard') }}">
          <i class="material-symbols-rounded opacity-5">dashboard</i>
          <span class="nav-link-text ms-1">{{ __('changed_lang.dashboard') }}</span>
        </a>
      </li>
      @if(userHasRole('Admin'))
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.settings') }}">
            <i class="material-symbols-rounded opacity-5">account_circle</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.my_profile') }}</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.category.*') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.category.index') }}">
            <i class="material-symbols-rounded opacity-5">category</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.categories') }}</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.product.*') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.product.index') }}">
            <i class="material-symbols-rounded opacity-5">inventory_2</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.products') }}</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.brands.*') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.brands.index') }}" href="{{ route('admin.brands.index') }}">
            <i class="material-symbols-rounded opacity-5">branding_watermark</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.brands') }}</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.product.reviews.*') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.product.reviews.index') }}">
            <i class="material-symbols-rounded opacity-5">reviews</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.reviews') }}</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.customers.index') }}">
            <i class="material-symbols-rounded opacity-5">groups</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.customers') }}</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.reports.top-customers') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.reports.top-customers') }}">
            <i class="material-symbols-rounded opacity-5">star</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.top_customers') }}</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.orders.index') }}">
            <i class="material-symbols-rounded opacity-5">shopping_bag</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.orders') }}</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.reports.sales') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.reports.sales') }}">
            <i class="material-symbols-rounded opacity-5">bar_chart</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.sales_report') }}</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.countries.*') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.countries.index') }}">
            <i class="material-symbols-rounded opacity-5">public</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.country') }}</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.states.*') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.states.index') }}">
            <i class="material-symbols-rounded opacity-5">map</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.states') }}</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.cities.*') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.cities.index') }}">
            <i class="material-symbols-rounded opacity-5">location_city</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.city') }}</span>
          </a>
        </li>

        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.coupons.index') }}">
            <i class="material-symbols-rounded opacity-5">local_activity</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.coupons') }}</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.newsletter.*') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('admin.newsletter.index') }}">
            <i class="material-symbols-rounded opacity-5">mail</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.newsletter') }}</span>
          </a>
        </li>
      @elseif(userHasRole('User'))

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('user.profile.edit') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('user.profile.edit') }}">
            <i class="material-symbols-rounded opacity-5">person</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.my_profile') }}</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('user.orders.index') ? 'active bg-dark text-white' : 'text-dark' }}"
            href="{{ route('user.orders.index') }}">
            <i class="material-symbols-rounded opacity-5">shopping_cart</i>
            <span class="nav-link-text ms-1">{{ __('changed_lang.my_orders') }}</span>
          </a>
        </li>

      @endif
    </ul>
  </div>
</aside>
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
  <!-- Navbar -->
  <nav class="navbar navbar-main navbar-expand-lg px-0 mx-3 shadow-none border-radius-xl" id="navbarBlur"
    data-scroll="true">
    <div class="container-fluid py-1 px-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
          <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark"
              href="javascript:;">{{ __('changed_lang.pages') }}</a></li>
          <li class="breadcrumb-item text-sm text-dark active" aria-current="page">{{ __('changed_lang.dashboard') }}
          </li>
        </ol>
      </nav>
      <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
        <div class="ms-md-auto pe-md-3 d-flex align-items-center">
          <div class="input-group input-group-outline">
            <label class="form-label">{{ __('changed_lang.search_placeholder') }}</label>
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
            <a class="nav-link dropdown-toggle text-body p-0" href="#" id="languageDropdown" role="button"
              data-bs-toggle="dropdown" aria-expanded="false">
              <i class="material-symbols-rounded me-1"></i> {{ __('changed_lang.language') }}
            </a>

            <!-- Dropdown Menu -->
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdown">
              <li>
                <a class="dropdown-item" href="{{ route('lang.switch', 'en') }}">
                  {{ __('changed_lang.english') }}
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ route('lang.switch', 'ar') }}">
                  {{ __('changed_lang.arabic') }}
                </a>
              </li>
            </ul>
          </li>

          @php
            $notifications = $notifications ?? [];
          @endphp

          <li class="nav-item dropdown pe-3 d-flex align-items-center">
            <a href="javascript:;" class="nav-link text-body p-0" id="dropdownMenuButton" data-bs-toggle="dropdown"
              aria-expanded="false">
              <i class="material-symbols-rounded">notifications</i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4" aria-labelledby="dropdownMenuButton">
              @forelse($notifications as $notification)
                <li class="mb-2">
                  <a class="dropdown-item border-radius-md" href="{{ $notification->link ?? 'javascript:;' }}">
                    <div class="d-flex py-1">
                      <div class="my-auto">
                        <img src="{{ asset($notification->avatar ?? 'assets/img/default-avatar.jpg') }}"
                          class="avatar avatar-sm me-3">
                      </div>
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="text-sm font-weight-normal mb-1">
                          <span class="font-weight-bold">{{ $notification->title }}</span>
                          {{ $notification->subtitle ?? '' }}
                        </h6>
                        <p class="text-xs text-secondary mb-0">
                          <i class="fa fa-clock me-1"></i>
                          @if($isArabic)
                            {{ arabic_number($notification->time_count) }}
                            {{ __('changed_lang.' . $notification->time_unit) }}
                          @else
                            {{ $notification->time_count }} {{ __('changed_lang.' . $notification->time_unit) }}
                            {{ __('changed_lang.ago') }}
                          @endif
                        </p>
                      </div>
                    </div>
                  </a>
                </li>
              @empty
                <li class="text-center text-muted py-2">{{ __('changed_lang.no_notifications') }}</li>
              @endforelse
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