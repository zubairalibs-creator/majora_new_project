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
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+SC:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('master.header')
<style>
  * { box-sizing: border-box; }

  body {
    background-color: #f5d8ca;
    font-family: 'Cormorant SC', serif;
    min-height: 100vh;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
  }

  .login-form-container {
    background: #f5d8ca;
    padding: 2.5rem;
    border-radius: 20px;
    max-width: 400px;
    width: 100%;
  }

  h2 {
    text-align: center;
    font-weight: 500;
    margin-bottom: 1.5rem;
    font-size: 1.8rem;
  }

  .form-control {
    border-radius: 10px !important;
    border: 1px solid #000 !important;
    background-color: #f5d8ca !important;
    padding: 12px 15px;
    font-size: 1rem;
  }

  .btn-black {
    background: #000;
    color: #fff;
    border-radius: 30px;
    width: 50%;
    margin: 1.5rem auto 0;
    padding: 12px;
    font-weight: 500;
    border: none;
    font-size: 1.1rem;
    display: block;
    text-align: center;
  }

  /* ✅ Hover effect completely disabled */
  .btn-black:hover,
  .btn-black:focus,
  .btn-black:active {
    background: #000 !important;
    color: #fff !important;
    box-shadow: none !important;
    transform: none !important;
  }

  .toggle-password {
    border: none;
    background: none;
    color: #6c757d;
    font-size: 0.9rem;
    padding: 0;
    margin: 0;
  }

  .toggle-password i { font-size: 1.1rem; }

  .text-center a {
    color: #000;
    text-decoration: none;
    font-size: 0.95rem;
  }

  .text-center a:hover { text-decoration: underline; }

  .recaptcha-note {
    font-size: 0.8rem;
    color: #555;
    text-align: center;
    margin-top: 1.5rem;
  }

  .recaptcha-note a {
    color: #000;
    text-decoration: underline;
  }
</style>

</head>
<body>
     @include('master.navbar')

  <div class="login-form-container">
    <h2><i class="bi bi-person-circle"></i><br>Admin Login</h2>
    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
      @csrf
      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" required>
      </div>

      <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center">
          <label for="password" class="form-label mb-0">Password</label>
          <button class="btn toggle-password" type="button" id="togglePassword">
            <i class="bi bi-eye-slash me-1" id="toggleIcon"></i> <span id="toggleText">Hide</span>
          </button>
        </div>
        <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
      </div>

      <!-- Button is now perfectly centered with fixed width -->
      <button type="submit" class="btn btn-black">Log In</button>
    </form>

    <div class="recaptcha-note">
      Secure Login with reCAPTCHA subject to Google <a href="#">Terms & Privacy</a>
    </div>
  </div>

    @include('master.footer')

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Password Toggle Script -->
  <script>
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('togglePassword');
    const toggleIcon = document.getElementById('toggleIcon');
    const toggleText = document.getElementById('toggleText');

    toggleButton.addEventListener('click', () => {
      const isPassword = passwordInput.getAttribute('type') === 'password';
      passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
      toggleIcon.className = isPassword ? 'bi bi-eye me-1' : 'bi bi-eye-slash me-1';
      toggleText.textContent = isPassword ? 'Show' : 'Hide';
    });
  </script>
</body>
</html>