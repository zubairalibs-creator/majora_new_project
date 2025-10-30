<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Custom Styles -->

  @include('master.header')
  <style>
    .fount{
    font-family: 'Cormorant SC', serif;
  }
    /* Input Group Styling */
    .input-group {
      border-radius: 10px;
      border: 1px solid black;
      background-color: #ffe6f0;
      overflow: hidden;
    }

    .input-group-text {
      border: none;
      background-color: #ffe6f0;
    }

    .input-group span {
      background-color: #ffe6f0 !important;
    }

    .input-group span i {
      border: 1px solid black;
      border-radius: 50%;
      color: black !important;
      padding: 8px;
      width: 35px;
      height: 35px;
      text-align: center;
      line-height: 18px;
    }

    /* Input Field */
    .input-group input,
    textarea.form-control {
      background-color: #ffe6f0 !important;
      border: none;
      box-shadow: none;
    }

    .rating {
      font-size: 20px;
      color: gold;
    }
       /* Input Group Styling */
    .input-group {
      border-radius: 10px;
      border: 1px solid black;
      background-color: #ffe6f0;
      overflow: hidden;
    }

    .input-group-text {
      border: none;
      background-color: #ffe6f0;
    }

    .input-group span {
      background-color: #ffe6f0 !important;
    }

    .input-group span i {
      border: 1px solid black;
      border-radius: 50%;
      color: black !important;
      padding: 8px;
      width: 35px;
      height: 35px;
      text-align: center;
      line-height: 18px;
    }

    /* Input Field */
    .input-group input,
    textarea.form-control {
      background-color: #ffe6f0 !important;
      border: none;
      box-shadow: none;
    }

    .rating {
      font-size: 20px;
      color: gold;
    }
  </style>
</head>

<body>
  <!-- Navbar -->
 @include('master.navbar')

  <!-- Feedback Section -->
  <section class="men-section" style="background-color: #ffe6f0; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div class="container text-center">
      <h2 class="mb-4 fount">FEEDBACK FORM</h2>

      <div class="card mx-auto p-4 shadow-sm" style="max-width: 400px; border-radius: 15px; border: 1px solid black; background-color: #ffe6f0;">
        <form action="submit_feedback.php" method="POST">
          <!-- Name -->
          <div class="mb-3 text-start">
            <label class="form-label fw-semibold">Name:</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
              <input type="text" class="form-control" name="name" placeholder="Enter your name" required>
            </div>
          </div>

          <!-- Email -->
          <div class="mb-3 text-start">
            <label class="form-label fw-semibold">Email Address:</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
              <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
            </div>
          </div>

          <!-- Rating -->
          <div class="mb-3 text-start">
            <label class="form-label fw-semibold">Rate your experience:</label>
            <div class="rating d-flex gap-3">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star text-dark"></i>
            </div>
          </div>

          <!-- Comments -->
          <div class="mb-3 text-start">
            <label class="form-label fw-semibold">Additional comments:</label>
            <textarea class="form-control border border-dark rounded-3" name="message" rows="3" placeholder="Write your feedback..." required></textarea>
          </div>

          <!-- Buttons -->
          <div class="d-flex justify-content-between">
            <button type="reset" class="btn btn-outline px-4 rounded-pill" style="transition: none !important; border: solid 1px black;">Cancel</button>
            <button type="submit" class="btn btn-dark px-4 rounded-pill" style="transition: none !important;">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </section>





  <!-- Footer -->
 @include('master.footer')

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>