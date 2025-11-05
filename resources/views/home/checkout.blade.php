<!DOCTYPE html>
<html lang="en">
<head>
<style>
  .fount {
    font-family: 'Cormorant SC', serif;
  }

  /* Checkout input & select styling */
  .checkout-form input,
  .checkout-form select,
  .checkout-form textarea {
    border-radius: 10px !important;
    border: 1px solid #ccc !important;
    padding: 10px 12px !important;
    transition: all 0.2s ease-in-out;
  }

  /* On focus — subtle highlight */
  .checkout-form input:focus,
  .checkout-form select:focus,
  .checkout-form textarea:focus {
    border-color: #ff6699 !important;
    box-shadow: 0 0 5px rgba(255, 102, 153, 0.4);
  }

  /* Button style */
  .checkout-form button {
    border-radius: 50px !important;
  }

  /* Main card (shadow-sm) wrapper styling */
  .shadow-sm {
    border-radius: 20px;
    border: 1px solid black;
    background-color: #ffe6f0;
    width: 50%;
    margin: auto;
    padding: 30px;
  }

  /* Center form container */
  .checkout-wrapper {
    padding: 30px;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  /* RESPONSIVE STYLES */
  @media (max-width: 992px) {
    .shadow-sm {
      width: 70% !important;
      padding: 25px !important;
    }
  }

  @media (max-width: 768px) {
    .shadow-sm {
      width: 90% !important;
      padding: 20px !important;
    }

    .checkout-form input,
    .checkout-form select,
    .checkout-form textarea {
      font-size: 14px !important;
      padding: 10px !important;
    }

    .checkout-form button {
      font-size: 15px !important;
      padding: 10px !important;
    }

    .form-section h6 {
      font-size: 16px !important;
    }

    /* 🟢 Keep First/Last Name + City/Postal side-by-side on mobile */
    .checkout-form .row.g-3 .col-md-6 {
      flex: 0 0 50% !important;
      max-width: 50% !important;
    }

    /* Reduce spacing between rows on mobile */
    .checkout-form .row.g-3 {
      gap: 10px !important;
    }
  }

  @media (max-width: 480px) {
    .shadow-sm {
      width: 95% !important;
      padding: 15px !important;
    }
    .div-dog{
      display: flex;
      gap: 5px;
    }

    .checkout-form input,
    .checkout-form select,
    .checkout-form textarea {
      font-size: 13px !important;
      padding: 8px !important;
    }

    .checkout-form button {
      font-size: 14px !important;
      padding: 8px !important;
    }
  }
</style>



  @include('master.header')
</head>

<body style="background-color: #ffe6f0;">
  <!-- Navbar -->
  @include('master.navbar')

  <!-- Checkout Section -->
  <div class="my-5 d-flex justify-content-center align-items-center" style="padding:30px;">
    <div class="row justify-content-center">

      <!-- Breadcrumb -->
      <ul class="d-flex align-items-center list-unstyled mb-4 flex-wrap justify-content-start">
        <li>
          <a href="{{ route('home.cart') }}" class="text-black text-decoration-none d-flex align-items-center">
            {{ __('changed_lang.cart') }} <i class="bi bi-chevron-right mx-2"></i>
          </a>
        </li>
        <li>
          <a href="{{ route('home.checkout') }}" class="text-black text-decoration-none d-flex align-items-center fw-bold">
           {{ __('changed_lang.checkout') }}

          </a>
        </li>
      </ul>

      <!-- Shipping Form -->
      <div class="col-12">
        <h3 class="fount mb-4 text-start fw-bold">{{ __('changed_lang.shipping_details') }}</h3>
        <div class="shadow-sm" style="border-radius: 20px; border: solid 1px black; width: 50%; margin: auto; padding: 30px; background-color: #ffe6f0;">
          <div class="p-2">

            @php
                use App\Models\Country;
                use App\Models\State;
                use App\Models\City;

                $countries = Country::all();
                $states = State::all();
                $cities = City::all();
            @endphp

            <form action="{{ route('payment.create') }}" method="POST">
              @csrf
              <div class="checkout-form">

                <!-- Contact Info -->
                <div class="form-section">
                  <h6 class="fount mb-3 fw-semibold">{{ __('changed_lang.contact_info') }}</h6>
                  <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                  <input type="text" name="phone" class="form-control" placeholder="Phone" required>
                </div>

                <!-- Shipping Address -->
                <div class="form-section mt-4">
                  <h6 class=" fount mb-3 fw-semibold">{{ __('changed_lang.shipping_address') }}</h6>
                  <div class="row g-3" >
                    <div class="div-dog">
                    <div class="col-md-6">
                      <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
                    </div>
                    <div class="col-md-6">
                      <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
                    </div>
                    </div>

                    <div class="col-md-12">
                      <select name="country_id" class="form-select" required>
                        <option value="" disabled selected>{{ __('changed_lang.select_country') }}</option>
                        @foreach($countries as $country)
                          <option value="{{ $country->id }}">{{ $country->name }}</option>
                        @endforeach
                      </select>
                    </div>

                    <div class="col-md-12">
                      <select name="state_id" class="form-select" required>
                        <option value="" disabled selected>{{ __('changed_lang.select_state') }}</option>
                        @foreach($states as $state)
                          <option value="{{ $state->id }}">{{ $state->name }}</option>
                        @endforeach
                      </select>
                    </div>

                    <div class="col-md-12">
                      <input type="text" name="address" class="form-control" placeholder="Address" required>
                    </div>
                       
                    <div class="div-dog">
                    <div class="col-md-6">
                      <select name="city_id" class="form-select" required>
                        <option value="" disabled selected>{{ __('changed_lang.select_city') }}</option>
                        @foreach($cities as $city)
                          <option value="{{ $city->id }}">{{ $city->name }}</option>
                        @endforeach
                      </select>
                    </div>
                   

                    <div class="col-md-6">
                      <input type="text" name="postal" class="form-control" placeholder="Postal Code" required>
                    </div>
                    </div>
                  </div>
                </div>

                <!-- Payment -->
                <div class="form-section mt-4">
                  <h6 class="fount mb-3 fw-semibold">{{ __('changed_lang.payment_method') }}</h6>
                  <select name="payment_method" class="form-select">
                    <option value="COD" selected>{{ __('changed_lang.cash_on_delivery') }}</option>
                    <option value="Nomod">Nomod (Card / Google Pay / Apple Pay)</option>
                  </select>
                </div>

                <!-- Submit -->
                <div class="mt-4">
                  <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">
                   {{ __('changed_lang.place_order') }}

                  </button>
                </div>

              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  @include('master.footer')

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  @if(session('success'))
    <script>alert("{{ session('success') }}");</script>
  @endif
  @if(session('error'))
    <script>alert("{{ session('error') }}");</script>
  @endif
</body>
</html>
