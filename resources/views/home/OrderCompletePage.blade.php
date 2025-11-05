<!DOCTYPE html>
<html lang="en">
<head>
  @include('master.header')
  <style>
    :root {
      --background-color: #fcece3;
      --text-color-dark: #222;
      --button-bg: #000000;
      --button-text: #ffffff;
    }

    body {
      margin: 0;
      background-color: var(--background-color);
      color: var(--text-color-dark);
    }

     .font{
      font-family: 'Cinzel Decorative', serif;
    }

    .container {

      margin:auto;
      text-align: center;
      min-height: 60vh;

    }

    .brand-logo img {
      width: 300px;
      max-width: 100%;

    }

    .order-complete-heading {
      font-size: 3.2rem;
      font-weight: 400;
      margin: 0;
      text-transform: uppercase;
    }

    .thank-you-text {
      font-size: 1.2rem;
      margin-top: 5px;
      font-weight: 600;
    }

    .button-group {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-top: 50px;
      flex-wrap: wrap;
    }

    .btn {
      text-decoration: none;
      text-transform: uppercase;
      font-size: 0.9rem;
      font-weight: 600;
      padding: 12px 25px;
      border-radius: 30px;
      min-width: 150px;
      text-align: center;
      border: 1px solid var(--button-bg);
      background-color: var(--button-bg);
      color: var(--button-text);
      transition: none !important;
    }

    /* 🚫 Disable hover effect completely */
    .btn:hover,
    .btn:focus,
    .btn:active {
      background-color: var(--button-bg) !important;
      color: var(--button-text) !important;
      border-color: var(--button-bg) !important;
      opacity: 1 !important;
      box-shadow: none !important;
    }

    footer {
      margin-top: 40px;
    }

    @media (max-width: 576px) {
      .brand-logo img {
        width: 200px;
      }

      .order-complete-heading {
        font-size: 2.3rem;
      }

      .thank-you-text {
        font-size: 1rem;
      }

      .button-group {
        flex-direction: column;
        align-items: center;
        gap: 10px;
      }

      .btn {
        width: 100%;
        max-width: 250px;
      }
    }
  </style>
</head>

<body>
  @include('master.navbar')

  <div class="container mt-5">
    <header class="brand-logo">
      <img src="{{ asset('images/40a02fa4144f2eee0d53bf57c96c14d50dc6d443 (1).png') }}" alt="Majora Logo">
    </header>

    <main class="message-section">
      <h1 class="order-complete-heading font">{{ __('changed_lang.order_complete') }}</h1>
      <p class="thank-you-text">{{ __('changed_lang.thank_you_purchase') }}</p>
    </main>

    <div class="button-group">
      <a href="{{ route('home.categories') }}" class="btn shop-more">{{ __('changed_lang.shop_more') }}</a>
      <a href="{{ route('home.myOrders') }}" class="btn view-order">{{ __('changed_lang.view_order') }}</a>
    </div>
  </div>

  @include('master.footer')
</body>
</html>
