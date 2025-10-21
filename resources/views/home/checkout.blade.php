
<!DOCTYPE html>
<html lang="en">
<head>
@include('master.header')
</head>
<body style="background-color: #ffe6f0;">

  <!-- Navbar -->
 @include('master.navbar')


    <div class="container my-5">
        <div class="row g-4 d-flex">
            <ul class="d-flex align-items-center list-unstyled mb-3 flex-wrap px-3">
                <li>
                    <a href="{{ route('home.cart')}}" class="text-black text-decoration-none d-flex align-items-center">
                        Cart <i class="bi bi-chevron-right mx-2"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('home.checkout')}}" class="text-black text-decoration-none d-flex align-items-center">
                        Checkout
                    </a>
                </li>
            </ul>
            <!-- Cart Items -->
            <div class="col-12 col-md-6">
                <h3 class="mb-3">SHIPPING</h3>
                <div class="p-2" style="border-radius: 20px; border: solid 1px black;">
                    <div class="" style="padding: 20px;">
                        @php
                            use App\Models\Country;
                            use App\Models\State;
                            use App\Models\City;

                            $countries = Country::all();
                            $states = State::all();
                            $cities = City::all();
                        @endphp
                        <form action="{{ route('place.order') }}" method="POST">
                            @csrf
                            <div class="checkout-form">
                                <!-- Contact Info -->
                                <div class="form-section">
                                    <h6 class="mb-3">CONTACT INFO</h6>
                                    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                                    <input type="text" name="phone" class="form-control" placeholder="Phone" required>
                                </div>

                                <!-- Shipping Address -->
                                <div class="form-section">
                                    <h6 class="mt-4 mb-3">SHIPPING ADDRESS</h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
                                        </div>

                                        <div class="col-md-12">
                                            <select name="country_id" class="form-select" required>
                                                <option value="" disabled selected>Select Country</option>
                                                @foreach($countries as $country)
                                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-12">
                                            <select name="state_id" class="form-select" required>
                                                <option value="" disabled selected>Select State</option>
                                                @foreach($states as $state)
                                                    <option value="{{ $state->id }}">{{ $state->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-12">
                                            <input type="text" name="address" class="form-control" placeholder="Address" required>
                                        </div>

                                        <div class="col-md-6">
                                            <select name="city_id" class="form-select" required>
                                                <option value="" disabled selected>Select City</option>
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

                                <!-- Payment -->
                                <div class="form-section mt-4">
                                    <h6 class="mb-3">PAYMENT METHOD</h6>
                                    <select name="payment_method" class="form-select">
                                        <option value="COD" selected>Cash on Delivery</option>
                                        <option value="Stripe">Stripe</option>
                                    </select>
                                </div>

                                <!-- Submit Button -->
                                <div class="text-end mt-4">
                                    <button type="submit" class="btn btn-dark w-100 py-3 rounded-pill">
                                        Place Order
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>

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