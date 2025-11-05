<!DOCTYPE html>
<html lang="en">
<head>
@include('master.header')


<style>
@media (max-width: 768px) {
    #coupon-form {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        width: 100% !important;
        
        flex-wrap: nowrap !important; 
    }

    #coupon-form .position-relative input {
        width: 100% !important;
        margin-top:5px;
       
    }
    
  

    #coupon-form .apply-btn {
        width: 27% !important;
        text-align: center !important;
    }
}


</style>
</head>
<body style="background-color: #ffe6f0;">

    @include('master.navbar')

    <div class="container my-5">
        <div class="row g-4 d-flex">
            <ul class="d-flex align-items-center list-unstyled mb-3 flex-wrap px-3">
                <li>
                    <a href="{{ route('home.index')}}" class="text-black text-decoration-none d-flex align-items-center">
                        {{ __('changed_lang.home') }} <i class="bi bi-chevron-right mx-2"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('home.cart')}}" class="text-black text-decoration-none d-flex align-items-center">
                        {{ __('changed_lang.cart') }}
                    </a>
                </li>
            </ul>
            <!-- Cart Items -->
            <div class="col-12 col-md-7">
                <h3 class=" fount mb-3">{{ __('changed_lang.your_cart') }}</h3>
                <div id="cart-items" class="p-2" style="border-radius: 20px; border: solid 1px black;">
                    @forelse($cart as $key => $item)
                    <div class="cart-item d-flex p-3 mb-0 position-relative">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" width="100"  style="border-radius: 10px; object-fit: cover; height: 130px; ">
                        <div class="ms-3 flex-grow-1 d-flex flex-column justify-content-center">
                            <h6 class="mb-2">{{ $item['name'] }}</h6>
                            <small><b>{{ __('changed_lang.size') }}:</b> {{ $item['size'] }}</small>
                            <small><b>{{ __('changed_lang.color') }}:</b> {{ $item['color'] }}</small>
                            <small><b>{{ __('changed_lang.quantity') }}:</b> {{ $item['quantity'] }}</small>
                            <p class="mb-0 mt-3"><b>${{ number_format($item['price'], 2)  }}</b></p>
                        </div>

                        <div class="d-flex flex-column justify-content-between align-items-end">
                            <!-- Delete -->
                            <button class="btn btn-sm btn-danger remove-item"  style="background:none !important; border:none; color:red;"data-key="{{ $key }}"><i class="bi bi-trash fs-3"></i></button>

                            <!-- Quantity -->
                            <div class="d-flex align-items-center bg-light border rounded-pill">
                                <button class="btn btn-sm update-qty" data-key="{{ $key }}" data-qty="{{ max($item['quantity']-1,1) }}">-</button>
                                <span class="mx-2">{{ $item['quantity'] }}</span>
                                <button class="btn btn-sm update-qty" data-key="{{ $key }}" data-qty="{{ $item['quantity']+1 }}">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="my-2" style="height: 1px; background: #000;"></div>
                    @empty
                    <p class="text-center">{{ __('changed_lang.your_cart_empty') }}</p>
                    @endforelse
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-12 col-md-5">
                <div id="order-summary" class="order-summary p-4 rounded-4 shadow-sm mt-5" style="border:1px solid #000;">
                    <h4 class=" fount mb-3">{{ __('changed_lang.order_summary') }}</h4>
                    <div class="d-flex justify-content-between mb-2"><span>{{ __('changed_lang.subtotal') }}</span><span>${{ $subtotal }}</span></div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ __('changed_lang.discount') }} ({{ $coupon['discount'] ?? 0 }}%)</span>
                        <span class="text-danger">-${{ $discount }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2"><span>{{ __('changed_lang.delivery_fee') }}</span><span>${{ $deliveryFee }}</span></div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3 fs-5"><span>{{ __('changed_lang.total') }}</span><span>${{ $total }}</span></div>
                    <hr>
                  <form class="d-flex justify-content-between"  id="coupon-form" action="{{ url('cart/apply-coupon') }}" method="POST"
                    class="d-flex align-items-center mb-3 flex-wrap">
                    @csrf
                    <div class="position-relative flex-grow-1 me-2 mb-2 mb-md-0" style="flex-basis: 70%;">
                        <input type="text" name="coupon_code"
                            class="form-control bg-light rounded-pill ps-5 py-2"
                            placeholder="Add promo code"
                            style="width: 100%; height: 45px;">
                        <i class="bi bi-tag-fill position-absolute"
                        style="left: 16px; top: 50%; transform: translateY(-50%); color: #6c757d;"></i>
                    </div>

                    <button type="submit"
                            class="apply-btn btn btn-dark rounded-pill px-4 py-2 text-center"
                            style="height: 45px; white-space: nowrap; width:30%;">
                        {{ __('changed_lang.apply') }}
                    </button>
                </form>



                    @if(Session::has('coupon'))
                        <p class="text-success mb-2">
                            {{ __('changed_lang.coupon_applied') }} <b>{{ Session::get('coupon')['code'] }}</b>
                            ({{ Session::get('coupon')['discount'] }}% OFF)
                        </p>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mb-3 rounded-pill px-4 py-2 shadow-sm" role="alert">
                            <strong>Error!</strong> {{ session('error') }}
                            <button type="button" class="btn-close" style="top: -12%;" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <a href="{{ route('home.checkout') }}" class="btn btn w-100 rounded-pill py-2 mt-3 bg-black text-white gap-2">{{ __('changed_lang.go_to_checkout') }}
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>






 <!-- Newsletter Section -->
<section class="litel py-4" style="background-color: #ffe6f0;">
  <div class="container">
    <div class="row justify-content-center align-items-center  text-center text-md-start"
      style="border-radius: 15px; padding: 30px; background-color: #1C1E21">

      <!-- Left Column -->
      <div class="col-12 col-md-6 mb-3 mb-md-0">
        <h4 class="fount fw-bold text-uppercase text-md-start text-center" style="color: gold;">
          {{ __('changed_lang.stay_upto_date_about') }} <br> {{ __('changed_lang.latest_offers') }}
        </h4>
      </div>

      <!-- Right Column -->
      <div class="col-12 col-md-4 d-flex flex-column align-items-center align-items-md-end">
        <form method="POST" action="{{ route('newsletter.store') }}" class="w-75">
          @csrf

          <!-- Email Input -->
          <div class="position-relative mb-2">
            <i class="bi bi-envelope-fill newsletter-icon position-absolute"
              style="left: 18px; top: 50%; transform: translateY(-50%); color: black;"></i>
            <input type="email" name="email" 
              placeholder="{{ __('changed_lang.enter_your_email_address') }}" required
              class="form-control text-center newsletter-input"
              style="border-radius: 30px; border: 1px solid #000; padding: 10px 10px 10px 40px;">
          </div>

          <!-- Subscribe Button -->
          <button type="submit" class="btn w-100"
            style="background-color: gold; color: black; border-radius: 30px; border: 1px solid #000; padding: 10px 10px;">
            {{ __('changed_lang.subscribe_to_newsletter') }}
          </button>
        </form>
      </div>

    </div>
  </div>
</section>


    @include('master.footer')
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    $(document).ready(function(){

        // Update Quantity
        $(document).on('click', '.update-qty', function(e){
            e.preventDefault();
            let key = $(this).data('key');
            let qty = $(this).data('qty');

            $.ajax({
                url: '/cart/update/' + key,
                type: 'PUT',
                data: { quantity: qty, _token: '{{ csrf_token() }}' },
                success: function(res){
                    $('#cart-items').html(res.cartHtml);
                    $('#order-summary').html(res.summaryHtml);

                    Swal.fire({
                        icon: 'success',
                        title: 'Quantity updated!',
                        toast: true,
                        position: 'top-end',
                        timer: 1200,
                        showConfirmButton: false
                    });
                }
            });
        });

        // Remove Item
        $(document).on('click', '.remove-item', function(e){
            e.preventDefault();
            let key = $(this).data('key');

            $.ajax({
                url: '/cart/remove/' + key,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(res){
                    $('#cart-items').html(res.cartHtml);
                    $('#order-summary').html(res.summaryHtml);

                    Swal.fire({
                        icon: 'success',
                        title: 'Item removed!',
                        toast: true,
                        position: 'top-end',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            });
        });

        // Apply Coupon
        $(document).on('submit', '#coupon-form', function(e){
            e.preventDefault();
            let form = $(this);

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),
                success: function(res){
                    $('#cart-items').html(res.cartHtml);
                    $('#order-summary').html(res.summaryHtml);

                    Swal.fire({
                        icon: 'success',
                        title: 'Coupon applied!',
                        toast: true,
                        position: 'top-end',
                        timer: 1500,
                        showConfirmButton: false
                    });
                },
                error: function(xhr){
                    let msg = xhr.responseJSON?.error || 'Something went wrong!';
                    Swal.fire({
                        icon: 'error',
                        title: msg,
                        toast: true,
                        position: 'top-end',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        });

    });
    </script>

</body>

</html>
