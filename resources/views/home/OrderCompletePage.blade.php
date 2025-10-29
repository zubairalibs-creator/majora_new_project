
<!DOCTYPE html>
<html lang="en">
<head>
@include('master.header')
  <style>
    /* Base Styles and Colors */
    :root {
      --background-color: #fcece3;
      --text-color-dark: #222;
      --logo-color: #aa864e;
      --button-bg: #000000;
      --button-text: #ffffff;
    }

    body {
      margin: 0;
      font-family: 'Cormorant Garamond', serif;
      background-color: var(--background-color);
      color: var(--text-color-dark);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      text-align: center;
    }

    .container {
      width: 90%;
      max-width: 500px;
      padding: 40px 20px;
    }

    /* --- Logo Styling --- */
    .brand-logo img {
      width: 300px;
      height: auto;
      max-width: 100%;
      margin-bottom: 20px;
    }

    /* --- Message Styling --- */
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

    /* --- Button Styling --- */
    .button-group {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-top: 50px;
      flex-wrap: wrap; /* allow wrapping on small screens */
    }

    .btn {
      text-decoration: none;
      text-transform: uppercase;
      font-size: 0.9rem;
      font-weight: 600;
      padding: 12px 25px;
      border-radius: 30px;
      transition: background-color 0.3s, opacity 0.3s;
      letter-spacing: 0.1em;
      min-width: 150px;
      text-align: center;
    }

    /* Black Buttons */
    .shop-more,
    .view-order {
      background-color: var(--button-bg);
      color: var(--button-text);
      border: 1px solid var(--button-bg);
    }

    /* --- Responsive Design --- */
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

  <div class="container">
    <header class="brand-logo">
      <img src="images/40a02fa4144f2eee0d53bf57c96c14d50dc6d443 (1).png" alt="Majora Logo">
    </header>

    <main class="message-section">
      <h1 class="order-complete-heading">ORDER COMPLETE</h1>
      <p class="thank-you-text">Thank You For The Purchase</p>
    </main>

    <div class="button-group">
      <a href="#" class="btn shop-more">SHOP MORE</a>
      <a href="#" class="btn view-order">VIEW ORDER</a>
    </div>
  </div>

   @include('master.footer')

</body>
</html>
