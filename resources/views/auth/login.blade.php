<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log In</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&display=swap" rel="stylesheet">
 <link href="https://fonts.googleapis.com/css2?family=Cormorant+SC:wght@400;500;600;700&display=swap" rel="stylesheet">

  @include('master.header')

  <style>
    body {
      background-color: #f5d8ca;
      
    }
    .fount{
    font-family: 'Cormorant SC', serif;
  }

    .login-card {
      background: #f5d8ca;
      border: none;
      width: 900px;
      max-width: 100%;
      box-shadow: none;
      padding: 2rem;
      margin: 0px auto;
    }

    h2 {
      text-align: center;
      font-weight: 400;
      margin-bottom: 2rem;
    }

    .divider-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100%;
    }

    .divider {
      width: 1px;
      height: 150px;
      background-color: #00000033;
    }

    .divider-text {
      margin: 10px 0;
      font-weight: 500;
    }

    .btn-black {
      background: #000;
      color: #fff;
      border-radius: 30px;
      width: 50%;
      padding: 10px;
      font-weight: 500;
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .btn-black:hover,
.btn-black:focus,
.btn-black:active {
  background: #000 !important;
  color: #fff !important;
  box-shadow: none !important;
}


    /* Social Icon Colors */
    .text-google { color: #DB4437; }  
    .text-facebook { color: #1877F2; }

    .form-control {
      border-radius: 10px !important;
      border: 1px solid #000 !important;
      background-color: #f5d8ca !important;
    }

    .btn-social {
      width: 100%;
      border: 1px solid #ccc;
      border-radius: 30px;
      padding: 10px;
      background: white;
      margin-bottom: 10px;
      font-weight: 500;
      display: flex;
      align-items: center;
      justify-content: center;
     
      text-decoration: none;
      color: #000;
    }

  
    .btn-social img {
      margin-right: 8px;
    }

    .footer-text {
      text-align: center;
      font-size: 14px;
      margin-top: 20px;
    }

    .top-links {
      display: flex;
      justify-content: space-between;
      font-size: 14px;
      margin-bottom: 20px;
    }

    .top-links a {
      color: black;
      text-decoration: none;
    }

  

    .input-group-text {
      background: transparent;
      border-left: none;
    }

    .input-group .form-control {
      border-right: none;
    }

    .input-group .form-control:focus {
      box-shadow: none;
    }

    @media (max-width: 768px) {
      .divider-container {
        flex-direction: row;
        height: auto;
      }
      .divider {
        width: 100%;
        height: 1px;
      }
      .divider-text {
        margin: 0 10px;
      }
    }
  </style>
</head>

<body>
  @include('master.navbar')
     <div class="" style="width:100%; padding:20px;">
        <div class="top-links">
          <a href="{{ route('home.index')}}"><i class="bi bi-arrow-left"></i> Back</a>
          <a href="#">Create an account</a>
        </div>
        <div class="bg-black" style="height:1px; width:100%;"></div>
      </div>

  <div class="card login-card">
    
    <div class="row">

      <div class="col-12 mt-5">
        <h2><i class="bi bi-person-circle"></i><br>Log In</h2>
      </div>
    </div>

    <div class="row align-items-center">
      <!-- Left Column -->
      <div class="col-md-5">
        <h6 class="mb-5 text-uppercase text-center fount">Log In</h6>

        <form method="POST" action="{{ route('login') }}">
          @csrf

          <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" required>
          </div>

          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
              <label for="password" class="form-label mb-0">Password</label>
              <button class="btn btn-sm d-flex align-items-center" type="button" id="togglePassword" style="border: none; background: none; color: #6c757d;">
                <i class="bi bi-eye-slash me-1" id="toggleIcon"></i> Hide
              </button>
            </div>
            <div class="mb-3">
              <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
            </div>
          </div>

          <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-black mt-2">Log In</button>
          </div>
        </form>
      </div>

      <!-- Divider -->
      <div class="col-md-2 d-none d-md-flex justify-content-center">
        <div class="divider-container">
          <div class="divider"></div>
          <div class="divider-text">OR</div>
          <div class="divider"></div>
        </div>
      </div>

      <!-- Right Column: Social Login -->
      <div class="col-md-5 mt-4 mt-md-0">
        <a href="{{ route('google.login') }}" class="btn-social">
          <img src="https://www.svgrepo.com/show/355037/google.svg" width="18" alt="Google">
          Continue with Google
        </a>

        <a href="{{ route('facebook.login') }}" class="btn-social">
          <img src="https://www.svgrepo.com/show/475647/facebook-color.svg" width="18" alt="Facebook">
          Continue with Facebook
        </a>

        <a href="{{ url('register') }}" class="btn-social">
          <img src="{{ asset('images/mail.png')}}" width="18" alt="Email">
          Sign up with Email
        </a>
      </div>
    </div>

    <div class="row">
      <div class="mt-3 text-center">
        <a href="{{ url('register') }}" class="text-dark">Can't log in?</a>
      </div>
      <div class="col-12">
        <div class="footer-text">
          Secure Login with reCAPTCHA subject to Google <a href="#">Terms & Privacy</a>
        </div>
      </div>
    </div>
  </div>

  @include('master.footer')

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Password Toggle Script -->
  <script>
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('togglePassword');

    toggleButton.addEventListener('click', () => {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      toggleButton.innerHTML = type === 'text'
        ? '<i class="bi bi-eye me-1"></i> Show'
        : '<i class="bi bi-eye-slash me-1"></i> Hide';
    });
  </script>
</body>
</html>
