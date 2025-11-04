<!DOCTYPE html>
<html lang="en">
<head>
@include('master.header')
  <style>
    body {
      /* margin: 0; */
      /* padding: 40px; */
      /* font-family: "Cormorant SC", serif; */
      background-color: #fcece3;
      color: #000;
    }

    h2 {
      width: 90%;
      margin: 0 auto 30px auto;
      text-align: start;
      font-size: 2rem;
    }

    .container-fluid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 25px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .payment-box {
      flex: 1 1 600px;
      background-color: #fcece3;
      border: 1px solid #000;
      padding: 30px;
      border-radius: 15px;
      min-width: 320px;
    }

    form {
      width: 100%;
      margin: auto;
      padding: 40px;
    }

    .field {
      margin-bottom: 25px;
      position: relative;
    }

    label {
      display: block;
      font-weight: bold;
      margin-bottom: 8px;
      font-size: 15px;
      padding: 3px 3px 0px 10px;
    }

    input {
      width: 100%;
      padding: 12px 45px 12px 12px;
      border: 1px solid #000;
      border-radius: 8px;
      font-size: 15px;
      background-color: #fcece3;
    }

    input::placeholder {
      text-align: center;
      color: #777;
    }

    .icon {
      position: absolute;
      right: 12px;
      top: 43px;
      width: 30px;
      height: 30px;
      object-fit: contain;
      background-color: #fcece3;
      border-radius: 40px;
      border: 1px solid #000;
    }

    .input-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 20px;
      flex-wrap: nowrap;
    }

    .input-row .field {
      flex: 1;
    }

    .pay-btn {
      width: 100%;
      background-color: #000;
      color: #fff;
      border: none;
      padding: 14px;
      font-size: 16px;
      border-radius: 30px;
      cursor: pointer;
      transition: 0.3s ease;
      margin-top: 20px;
    }

    .pay-btn:hover {
      background-color: #333;
    }

    .right-section {
      flex: 1 1 350px;
      display: flex;
      flex-direction: column;
      gap: 20px;
      min-width: 320px;
    }

    .product-box, .order-summary {
      background-color: #fcece3;
      padding: 20px;
      border-radius: 15px;
      border: 1px solid #000;
    }

    .product {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
      border-bottom: 1px solid #000;
      padding-bottom: 10px;
    }

    .product img {
      width: 70px;
      height: 100px;
      border-radius: 10px;
      object-fit: cover;
    }

    .product-info {
      flex: 1;
      margin-left: 15px;
    }

    .product-info h4 {
      margin: 0;
      font-size: 18px;
    }

    .product-info p {
      margin: 5px 0;
      font-size: 14px;
      color: #555;
    }

    .product span {
      font-weight: bold;
      font-size: 15px;
    }

    .order-summary h4 {
      text-align: center;
      margin-bottom: 20px;
      font-size: 22px;
    }

    .summary-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 12px;
      font-size: 15px;
    }

    .discount {
      color: #d9534f;
    }

    .total {
      font-weight: bold;
      font-size: 17px;
      border-top: 1px solid #000;
      padding-top: 10px;
    }

    @media (max-width: 992px) {
      body {
        padding: 20px;
      }
      .container-fluid {
        flex-direction: column;
        align-items: center;
      }
      h2 {
        text-align: center;
      }
      .payment-box, .right-section {
        width: 100%;
        max-width: 600px;
      }
    }

    @media (max-width: 576px) {
      form {
        padding: 0;
      }
      .input-row {
        flex-wrap: nowrap;
        gap: 15px;
      }
      .input-row .field input {
        font-size: 14px;
        padding: 10px;
      }
      .icon {
        top: 42px;
        right: 10px;
      }
    }
  </style>
</head>

<body>
  @include('master.navbar')


  <h2 class="mt-3">{{ __('changed_lang.payment_form') }}</h2>

  <div class="container-fluid">
    <div class="payment-box">
      <form id="nomodRedirectForm" action="{{ route('payment.create') }}" method="POST">
        @csrf
        <div class="field mt-3">
          <label for="name">{{ __('changed_lang.name_on_card') }}</label>
          <input type="text" id="name" placeholder="John Smith">
          <img src="{{ asset('images/190411.png') }}" class="icon" alt="check">
        </div>

        <div class="field mt-5">
          <label for="card">{{ __('changed_lang.card_number') }}</label>
          <input type="text" id="card" placeholder="4242 XXXX XXXX XXXX">
          <img src="{{ asset('images/fd6359ab94c51f17d7a1f7937d6eb524dd53eed0.png') }}" class="icon" alt="Visa" style="width: 60px; border-radius: 5px !important; padding: 0px 3px;">
        </div>

        <div class="input-row mt-5">
          <div class="field">
            <label for="expiry">{{ __('changed_lang.expiry_date') }}</label>
            <input type="text" id="expiry" class="text-center" placeholder="MM/YY">
          </div>
          <div class="field">
            <label for="cvv">{{ __('changed_lang.cvv') }}</label>
            <input type="text" id="cvv" class="text-center" placeholder="123">
          </div>
        </div>
        <div id="payment-request-button" class="mt-4">
          <button class="pay-btn mt-5" type="submit">{{ __('changed_lang.pay_now') }}</button>
        </div>
      </form>
    </div>

    <div class="right-section">
      <div class="product-box">
        <div class="product">
          <img src="{{ asset('images/769b9d60ff941dde9bc0e54431b8d8fe3182f5e9.png') }}" alt="">
          <div class="product-info">
            <h4>{{ __('changed_lang.goodness_graphic_tshirt') }}</h4>
            <p><b>{{ __('changed_lang.size') }}</b> {{ __('changed_lang.large') }}</p>
            <p><b>{{ __('changed_lang.color') }}</b> {{ __('changed_lang.white') }}</p>
            <span>$145</span>
          </div>
        </div>

        <div class="product">
          <img src="{{ asset('images/f04a017db094f9a20c2328f54a31b153619784f3.png') }}" alt="">
          <div class="product-info">
            <h4>Checkered Shirt</h4>
            <p><b>{{ __('changed_lang.size') }}</b> {{ __('changed_lang.large') }}</p>
            <p><b>{{ __('changed_lang.color') }}</b> {{ __('changed_lang.white') }}</p>
            <span>$180</span>
          </div>
        </div>

        <div class="product">
          <img src="{{ asset('images/image.png') }}" alt="">
          <div class="product-info">
            <h4>{{ __('changed_lang.skinny_fit_jeans') }}</h4>
            <p><b>{{ __('changed_lang.size') }}</b> Large</p>
            <p><b>{{ __('changed_lang.color') }}</b> White</p>
            <span>$240</span>
          </div>
        </div>
      </div>

      <div class="order-summary">
        <h4>{{ __('changed_lang.order_summary') }}</h4>
        <div class="summary-row"><span>{{ __('changed_lang.subtotal') }}</span><span>$565</span></div>
        <div class="summary-row discount"><span>{{ __('changed_lang.discount') }} (-20%)</span><span>-$113</span></div>
        <div class="summary-row"><span>{{ __('changed_lang.delivery_fee') }}</span><span>$15</span></div>
        <div class="summary-row total"><span>{{ __('changed_lang.total') }}</span><span>$467</span></div>
      </div>
    </div>
  </div>

  @include('master.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
