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
    form input {
      background-color: #ffe6f0 !important;
       border-radius: 10px;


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

    /* Remove background from carousel control icons */
.carousel-control-prev-icon,
.carousel-control-next-icon {
  background-image: none !important;
  background-color: transparent !important;
  filter: none !important;
}

.carousel-control-prev-icon::after,
.carousel-control-next-icon::after {
  content: '';
}

.carousel-control-prev i,
.carousel-control-next i {
  color: black !important;
}

  </style>
</head>

<body>
  <!-- Navbar -->
 @include('master.navbar')

  <!-- Feedback Section -->
  <section class="men-section" style="background-color: #ffe6f0; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div class="container text-center">
      <h2 class="mb-4 fount">{{ __('changed_lang.feedback_form') }}</h2>

      <div class="card mx-auto p-4 shadow-sm" style="max-width: 400px; border-radius: 15px; border: 1px solid black; background-color: #ffe6f0;">
        <form action="{{ route('feedback.store') }}" method="POST">
          @csrf
          <!-- Name -->
          <div class="mb-3 text-start">
            <label class="form-label fw-semibold">{{ __('changed_lang.name') }}</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
              <input type="text" class="form-control" name="name" placeholder="Enter your name" required>
            </div>
          </div>

          <!-- Email -->
          <div class="mb-3 text-start">
            <label class="form-label fw-semibold">{{ __('changed_lang.email_address') }}</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
              <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
            </div>
          </div>

          <!-- Rating -->
          <div class="mb-3 text-start">
            <label class="form-label fw-semibold">{{ __('changed_lang.rate_experience') }}</label>
            <div class="rating d-flex gap-3" id="ratingStars">
              @for($i = 1; $i <= 5; $i++)
                <i class="bi bi-star text-dark" data-value="{{ $i }}"></i>
              @endfor
            </div>
            <input type="hidden" name="rating" id="ratingInput" value="5">
          </div>

          <!-- Comments -->
          <div class="mb-3 text-start">
            <label class="form-label fw-semibold">{{ __('changed_lang.additional_comments') }}</label>
            <textarea class="form-control border border-dark rounded-3" name="message" rows="3" placeholder="Write your feedback..." required></textarea>
          </div>

          <!-- Buttons -->
          <div class="d-flex justify-content-between">
            <button type="reset" class="btn btn-outline px-4 rounded-pill" style="transition: none !important; border: solid 1px black;">{{ __('changed_lang.cancel') }}</button>
            <button type="submit" class="btn btn-dark px-4 rounded-pill" style="transition: none !important;">{{ __('changed_lang.submit') }}</button>
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- Feedback Display Section -->
  @unless($feedbacks->isEmpty())
  <section class="py-5" style="background-color: #ffe6f0;">
    <div class="container text-center">
      <h3 class="mb-4 fount">{{ __('changed_lang.what_customers_say') }}</h3>

      <div id="feedbackCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner">
          @foreach($feedbacks as $key => $feedback)
          <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <div class="card mx-auto shadow-sm p-4" style="max-width: 450px; border-radius: 15px; border: 1px solid black; background-color: #ffe6f0;">
              <div class="card-body">
                <h5 class="fw-bold mb-2 fount">{{ $feedback->name }}</h5>
                <p class="text-muted mb-3">{{ $feedback->email }}</p>
                <div class="rating mb-3">
                  @for($i = 1; $i <= 5; $i++)
                    <i class="bi {{ $i <= $feedback->rating ? 'bi-star-fill text-warning' : 'bi-star text-dark' }}"></i>
                  @endfor
                </div>
                <p class="">"{{ $feedback->message }}"</p>
              </div>
            </div>
          </div>
          @endforeach
        </div>

       <!-- Carousel Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#feedbackCarousel" data-bs-slide="prev">
        <i class="bi bi-chevron-left fs-2 text-dark"></i>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#feedbackCarousel" data-bs-slide="next">
        <i class="bi bi-chevron-right fs-2 text-dark"></i>
      </button>
      </div>
    </div>
  </section>
  @endunless


  <!-- Footer -->
 @include('master.footer')

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/script.js') }}"></script>

  <script>
  document.addEventListener('DOMContentLoaded', function () {
    const stars = document.querySelectorAll('#ratingStars i');
    const ratingInput = document.getElementById('ratingInput');

    stars.forEach((star, index) => {
      star.addEventListener('click', function () {
        const rating = index + 1;
        ratingInput.value = rating;

        // Reset all stars
        stars.forEach(s => {
          s.classList.remove('bi-star-fill', 'text-warning');
          s.classList.add('bi-star');
        });

        // Fill selected stars
        for (let i = 0; i < rating; i++) {
          stars[i].classList.remove('bi-star');
          stars[i].classList.add('bi-star-fill', 'text-warning');
        }
      });
    });
  });
  </script>
</body>

</html>
