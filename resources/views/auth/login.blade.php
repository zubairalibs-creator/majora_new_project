<!DOCTYPE html>
<html lang="en">
<head>
@include('master.header')
<style>
  ul.p {
    padding: 15px 20px 0;
  }
  .login-container {
      max-width: 850px;
      padding: 0px 30px 60px;
      position: relative;
  }

  .login-header {
      text-align: center;
      font-size: 24px;
      font-weight: 500;
      margin-bottom: 40px;
      color: #000;
  }

  .login-header i {
      font-size: 55px;
      display: block;
      margin-bottom: 10px;
  }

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

  .btn-login {
      background-color: #000;
      color: #fff;
      border-radius: 25px;
      padding: 10px 70px;
      border: none;
  }

  .btn-login:hover {
      background-color: #333;
      color: #fff;
  }

  /* Center vertical divider */
  .divider-vertical {
      position: absolute;
      left: 50%;
      top: 80px;
      bottom: 80px;
      width: 0.1px;
      background-color: #000;
      transform: translateX(-50%);
  }

  /* .divider-text {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background-color: #ffe6f0;
      padding: 0 8px;
      font-weight: 100;
  } */

  .social-btn {
      border: 1px solid #999;
      border-radius: 25px;
      padding: 10px 15px;
      width: 100%;
      background-color: white;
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
  }

  .social-btn img {
      margin-right: 10px;
  }

  .text-small {
      font-size: 13px;
  }

  small a {
    color: #000;
  }
  @media (max-width: 767px) {
      .divider-vertical, .divider-text {
          display: none;
      }

      .login-container {
          /* padding: 30px 25px; */
      }
  }
</style>
</head>
<body style="background-color: #ffe6f0;">

@include('master.navbar')
  <ul class="d-flex align-items-start justify-content-between list-unstyled p flex-wrap">
      <li>
          <a href="{{ route('home.index')}}" class="text-black text-decoration-none d-flex align-items-center">
              <i class="bi bi-chevron-right mx-2"></i> Back
          </a>
      </li>
      <li>
          <h6>Create an account</h6>
      </li>
  </ul>
<hr>

<div class="container login-container mb-5">
    <div class="login-header">
        <i class="bi bi-person-circle"></i>
        <p class="mb-5">Log in</p>
    </div>

    <div class="row position-relative">
        {{-- <div class="divider-vertical"></div> --}}
        {{-- <span class="divider-text">OR</span> --}}

        <!-- Left Side: Login Form -->
        <div class="col-md-6 pe-md-5">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-login">Log In</button>
                </div>
            </form>
        </div>

        <!-- Right Side: Social Logins -->
        <div class="col-md-6 ps-md-5 pt-4 text-center">
            <a href="{{ route('google.login') }}" class="social-btn">
                <img src="https://www.svgrepo.com/show/355037/google.svg" width="18">
                Continue with Google
            </a>

            <a href="{{ route('facebook.login') }}" class="social-btn">
                <img src="https://www.svgrepo.com/show/475647/facebook-color.svg" width="18">
                Continue with Facebook
            </a>

            <a href="{{ url('register') }}" class="social-btn">
                <img src="{{ asset('images/mail.png')}}" width="18">
                Sign up with email
            </a>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="{{ url('register') }}" class="text-dark text-small">Can't log in?</a><br>
        <small class="text-muted">
            Secure login with reCAPTCHA subject to <br> Google <a href="text-small">Terms</a> & <a href="text-small">Privacy</a>
        </small>
    </div>
</div>

@include('master.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
