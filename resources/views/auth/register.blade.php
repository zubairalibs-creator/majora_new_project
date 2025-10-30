<!DOCTYPE html>
<html lang="en">
<head>
  @include('master.header')
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&display=swap" rel="stylesheet">
 <link href="https://fonts.googleapis.com/css2?family=Cormorant+SC:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    /* ========== General Layout ========== */
    body {
      background-color: #ffe6f0;
      font-family: 'Poppins', sans-serif;
    }

    ul.p {
      padding: 15px 20px 0;
    }

    .signup-container {
      max-width: 850px;
      padding: 0 30px 60px;
      margin: 0 auto;
      position: relative;
    }

    /* ========== Header Section ========== */
    .signup-header {
      text-align: center;
      font-size: 24px;
      font-weight: 500;
      margin-bottom: 40px;
      color: #000;
    }

    .signup-header i {
      font-size: 55px;
      display: block;
      margin-bottom: 10px;
    }

    /* ========== Form Labels & Inputs ========== */
    label.form-label {
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: #000;
    }

    .form-control {
      border-radius: 8px;
      padding: 10px;
    }

    /* ========== Sign Up Button ========== */
    .btn-signup {
      background-color: #000;
      color: #fff;
      border-radius: 25px;
      padding: 10px 70px;
      border: none;
      transition: all 0.2s ease;
    }

    .btn-signup:hover {
      background-color: #111;
      color: #fff;
    }

    /* ========== Social Buttons ========== */
    .social-btn {
      border: 1px solid #999;
      border-radius: 25px;
      padding: 10px 15px;
      width: 100%;
      background-color: #fff;
      font-weight: 500;
      margin-bottom: 10px;
      color: #000;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: background-color 0.2s;
    }

    .social-btn:hover {
      background-color: #f5f5f5;
      color: #000;
      text-decoration: none;
    }

    .social-btn img {
      margin-right: 10px;
    }

    /* ========== Divider ========== */
    .divider-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100%;
      position: relative;
    }

    .divider {
      width: 1px;
      height: 200px;
      background-color: #999;
    }

    .divider-text {
      margin: 10px 0;
      font-weight: 500;
      color: #000;
    }

    /* ========== Footer Text ========== */
    small a {
      color: #000;
      text-decoration: underline;
    }

    small a:hover {
      text-decoration: none;
    }

    /* ========== Responsive Adjustments ========== */
    @media (max-width: 767px) {
      .signup-container {
        padding: 20px 25px 40px;
      }

      .divider-container {
        flex-direction: row;
        justify-content: center;
        margin: 30px 0;
      }

      .divider {
        width: 80px;
        height: 1px;
        background-color: #999;
      }

      .divider-text {
        margin: 0 10px;
      }
    }
  </style>
</head>

<body>

  @include('master.navbar')

  <!-- Top Links -->
  <ul class="d-flex align-items-start justify-content-between list-unstyled p flex-wrap">
    <li>
      <a href="{{ route('home.index') }}" class="text-black text-decoration-none d-flex align-items-center">
        <i class="bi bi-chevron-right mx-2"></i> Back
      </a>
    </li>
    <li><h6 class="m-0 fount">Sign Up</h6></li>
  </ul>

  <hr class="border-dark opacity-75">

  <!-- Sign Up Container -->
  <div class="container signup-container mb-5">
    <div class="signup-header">
      <i class="bi bi-person-circle"></i>
      <p class="mb-5">Create an Account</p>
    </div>

    <div class="row align-items-center">
      <!-- Left Column: Form -->
      <div class="col-md-5 pe-md-4">
        <form method="POST" action="{{ route('register') }}">
          @csrf

          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
          </div>

          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
          </div>

          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password" required>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
          </div>

          <div class="text-center mt-4">
            <button type="submit" class="btn btn-signup">Sign Up</button>
          </div>
        </form>
      </div>

      <!-- Divider Center -->
      <div class="col-md-2 d-none d-md-flex justify-content-center">
        <div class="divider-container">
          <div class="divider"></div>
          <div class="divider-text">OR</div>
          <div class="divider"></div>
        </div>
      </div>

      <!-- Right Column: Social Sign Up -->
      <div class="col-md-5 ps-md-4 text-center">
        <a href="{{ route('google.login') }}" class="social-btn">
          <img src="https://www.svgrepo.com/show/355037/google.svg" width="18" alt="Google"> Continue with Google
        </a>

        <a href="{{ route('facebook.login') }}" class="social-btn">
          <img src="https://www.svgrepo.com/show/475647/facebook-color.svg" width="18" alt="Facebook"> Continue with Facebook
        </a>

        <a href="{{ url('login') }}" class="social-btn">
          <img src="{{ asset('images/mail.png')}}" width="18" alt="Email"> Already have an account? Log in
        </a>
      </div>
    </div>

    <div class="text-center mt-5">
      <small class="text-muted">
        By signing up, you agree to our <a href="#">Terms</a> & <a href="#">Privacy Policy</a>.
      </small>
    </div>
  </div>

  @include('master.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
