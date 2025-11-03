<!DOCTYPE html>
<html lang="en">
<head>
@include('master.header')
  <style>
    body {
      background-color: #fde8de;

      color: #1a1a1a;
    }

    .fount{
    font-family: 'Cormorant SC', serif;
  }

    .order-container {
      max-width: 1100px;
      margin: 60px auto;
      background-color: #fde8de;
    }

    .order-box {

      padding: 20px;

    }

    .order-item {
      position: relative;
      display: flex;
      align-items: center;


    }

    .order-item:last-child {
      border-bottom: none;
    }

    .order-img {
      width: 80px;
      height: 100px;
      border-radius: 5px;
      object-fit: cover;
    }

    .order-details {
      flex: 1;
      margin-left: 20px;
    }

    .order-details h6 {
      font-size: 17px;
      font-weight: 300;
      margin-bottom: 5px;
    }

    .order-details p {
      font-size: 14px;
      margin: 0;
      color: #555;
    }

    .price-quantity {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 8px;
    }

    .price {
      font-weight: bold;
      font-size: 12px;
    }

    .quantity {
      font-size: 16px;
      color: #444;
      background-color: #fde8de;
      padding: 2px 10px;
      border-radius: 20px;
      border: 1px solid black;
    }

    .remove-btn {
      position: absolute;
      top: 10px;
      right: 10px;
      color: #ff4d4d;
      font-size: 18px;
      cursor: pointer;
      transition: 0.3s;
    }



    .summary-box {
      background-color: #fde8de;
      border-radius: 10px;
      padding: 25px;
      height: fit-content;
    }

    .summary-box h5 {
      font-weight: 600;
      margin-bottom: 20px;
    }

    .summary-box p {
      display: flex;
      justify-content: space-between;
      margin: 5px 0;
    }

    .summary-box p span {
      font-weight: 500;
    }

    .discount {
      color: #d93636;
    }

    .total {
      border-top: 1px solid #ccc;
      padding-top: 10px;
      font-weight: bold;
    }

    .cancel-btn {
      background-color: #000;
      color: #fff;
      border: none;
      border-radius: 30px;
      padding: 10px 30px;
      margin-top: 20px;
      font-size: 15px;
      transition: 0.3s;
    }


  </style>
</head>
<body>
    @include('master.navbar')

  <div class="order-container">
    <h4 class="mb-4 fount">{{ __('changed_lang.my_orders') }}</h4>

    @forelse($orders as $order)
    @if($order->status !== 'Cancelled')
    <div class="row g-3">
      <!-- Left: Order List -->
      <div class="col-md-8">
        <div class="order-box" style="border: #000 solid 1px; border-radius: 20px;">
          @foreach($order->items as $item)
          <div class="order-item mb-3">

            @php
              $product = $item->product;
              $imageUrl = asset('uploads/products/no-image.png');

              if ($product && $product->variants->isNotEmpty()) {
                  $query = $product->variants();

                  // Only filter if color/size is NOT 'default' or null
                  $color = $item->color;
                  $size  = $item->size;

                  if ($color && $color !== 'default') {
                      $query->where('color', $color);
                  }
                  if ($size && $size !== 'default') {
                      $query->where('size', $size);
                  }

                  $variant = $query->first();

                  if ($variant && $variant->image) {
                      $imageUrl = asset('uploads/products/' . basename($variant->image));
                  } elseif ($product->image) {
                      $imageUrl = asset('uploads/products/' . basename($product->image));
                  }
              }
            @endphp

            <img src="{{ $imageUrl }}"
                alt="{{ $product->title ?? 'Product' }}"
                class="order-img">

            <div class="order-details">
              <h6 class="fount">{{ $product->title ?? 'Unknown Product' }}</h6>
              <p><b>Size:</b> {{ $item->size === 'default' ? 'Default' : ($item->size ?: 'N/A') }}</p>
              <p><b>Color:</b> {{ $item->color === 'default' ? 'Default' : ($item->color ?: 'N/A') }}</p>
              <div class="price-quantity">
                <div class="price">${{ number_format($item->price, 2) }}</div>
                <div class="quantity">{{ $item->quantity }}</div>
              </div>
            </div>
          </div>

          @if(!$loop->last)
            <div class="mt-3 mb-3" style="height: 1px; background-color: #000;"></div>
          @endif
          @endforeach
        </div>
      </div>

      <!-- Right: Order Summary -->
      <div class="col-md-4">
        <div class="summary-box" style="border: #000 solid 1px; border-radius: 20px;">
          <h5 class="fount">{{ __('changed_lang.order_summary') }}</h5>
          <p class="fount"><span>{{ __('changed_lang.subtotal') }}</span> <span>${{ number_format($order->subtotal, 2) }}</span></p>
          <p class="fount"><span>{{ __('changed_lang.discount') }}</span> <span class="text-danger">-${{ number_format($order->discount, 2) }}</span></p>
          <p class="fount"><span>{{ __('changed_lang.payment_method') }}</span> <span>{{ $order->payment_method }}</span></p>
          <p class="fount total"><span>{{ __('changed_lang.total') }}</span> <span>${{ number_format($order->total_amount, 2) }}</span></p>
          @if($order->status !== 'Cancelled')
          <form action="{{ route('order.cancel', $order->id) }}" method="POST" class="cancel-order-form">
            @csrf
            <button type="submit" class="cancel-btn w-100">{{ __('changed_lang.cancel_order') }}</button>
          </form>
          @endif
        </div>
      </div>
    </div>

    <hr class="my-5">
      @endif
    @empty
      <p class="text-center">{{ __('changed_lang.no_orders_yet') }}</p>
    @endforelse
  </div>

   @include('master.footer')
  <script>
    document.querySelectorAll('.cancel-order-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (!confirm('Are you sure you want to cancel this order?')) return;

            const orderRow = this.closest('.order-row');
            const hr = orderRow.nextElementSibling;

            fetch(this.action, {
                method: 'POST',
                body: new FormData(this),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).then(response => {
                if (response.ok) {
                    orderRow.remove();
                    if (hr && hr.tagName === 'HR') hr.remove();
                }
            }).catch(() => {
                alert('Failed to cancel order. Please try again.');
            });
        });
    });
  </script>
</body>
</html>
