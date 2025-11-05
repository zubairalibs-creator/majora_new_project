<!DOCTYPE html>
<html lang="en">
<head>
    @include('master.header')
    
   <style>
    /* --------------------------------------------------------------
       GLOBAL & LAYOUT
    -------------------------------------------------------------- */
    body { margin:0; background:#fff; color:#000; }
    .fount { font-family:'Cormorant SC',serif; }

    .navbar { background:#343a40; border-radius:0 0 20px 20px; }
    .navbar .dropdown-toggle::after { display:none; }

    /* --------------------------------------------------------------
       BUTTONS & INPUTS
    -------------------------------------------------------------- */
    .qty-btn,  {
        transition:none !important;
        background: #F0F0F0 !important; color: #F0F0F0 !important; border-color:#000 !important;
    }

    /* Remove number input arrows (spinner) - Chrome, Safari, Edge, Opera */
.qty-input::-webkit-outer-spin-button,
.qty-input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Remove number input arrows (spinner) - Firefox */
.qty-input[type=number] {
  -moz-appearance: textfield;
}


.qty-btn {
    transition:none !important;
    background: #F0F0F0 !important;
    color: #000 !important;
    border-color:#000 !important;
    margin-top:-10px !important;
}


 .quantity-selector {
  display: flex;
  align-items: center;
  border-radius: 30px;
  border: 1px solid #000;
  overflow: hidden;
  background: #F0F0F0 !important;
}

.qty-btn {
  width: 53px;
  height: 50px;
  border: none;
  font-size: 40px;
  line-height: 1;
}

.qty-input {
  width: 63px;
  height: 50px;
  border: none;
  text-align: center;
  font-size: 16px;
  background: #F0F0F0 !important;
}

/* ---------- ADD TO CART BUTTON (FULL-WIDTH ON LARGE, WIDER ON MOBILE) ---------- */
.add-cart-btn {
  border-radius: 30px;
  padding: 12px;
  font-size: 16px;
  width: 100%;
  max-width: 400px;
  flex: 1 1 auto;
  background: #000 !important;
  color: #fff !important;
}

/* ---------- Mobile Adjustments ---------- */
@media (max-width: 576px) {
  .quantity-selector {
     width: 100px;
    border-radius: 25px;
    background: #F0F0F0 !important;
    border: none !important;
    overflow: hidden;
  }

  .qty-btn {
    width: 10px;           /* Smaller buttons */
    height: 40px;
    padding: 0px;
   
    font-size: 28px;
  }

  .qty-input {
    width: 20px;           /* Reduced width for input */
    height: 40px;
    font-size: 14px;
     padding: 0px;
     font-size: 20px;

  }

  .add-cart-btn {
    width: auto !important;
    max-width: 210px !important;
    font-size: 15px;
    padding: 12px 18px !important;
    flex: 1 1 auto;
  }
}



    .btn-size {
        border-radius:30px; font-weight:500;
        font-size:1.1rem; min-width:70px; background:#F0F0F0;
        border:1px solid #000; color:#000; transition:none;
    }

   


    .discount-badge {
        border-radius:30px; margin-left:50px; color:red; border:1px solid red;
        background:#f0a2a2; padding:.3rem .9rem; font-weight:500;
    }

    /* --------------------------------------------------------------
       IMAGES & CARDS
    -------------------------------------------------------------- */
    .custom-img { height:170px; object-fit:cover; width:100%; border-radius:10px; }
    .custom-img-large { height:550px; width:100%; object-fit:cover; border-radius:12px; }
    .shadow-box { box-shadow:0 6px 18px rgba(0,0,0,.25); transition:transform .2s; }

   

    .collection-card:hover { transform:translateY(-5px); }
    .collection-card .product-image {
        width:100%; height:250px; object-fit:cover; border-radius:10px;
        transition:transform .3s;
    }
    .collection-card:hover .product-image { transform:scale(1.05); }

    /* --------------------------------------------------------------
       COLORS & TABS
    -------------------------------------------------------------- */
    .color-circle {
        width:35px; height:35px; border-radius:50%; cursor:pointer;
        border:2px solid transparent; display:flex; align-items:center; justify-content:center;
    }
    .color-circle.selected { border:2px solid #000; }
    .color-circle.selected i { display:block; font-size:20px; color:#fff; }

    .tab-item { flex:1; text-align:center; }
    .tab-line-div {
        height:3px; width:0; background:#000; transition:width .3s; margin:4px auto 0;
    }
    .tab-item.active .tab-line-div { width:100%; }

    /* --------------------------------------------------------------
       CART / ORDER SUMMARY
    -------------------------------------------------------------- */
    .cart-img { max-height:110px; width:auto; object-fit:cover; }
    .delete-btn { cursor:pointer; font-size:1.3rem; color:red; }
    .quantity-controls {
        background:#ece9e9; border-radius:30px; padding:3px 8px;
        box-shadow:0 0 4px rgba(0,0,0,.1);
    }
    .quantity-controls button {
        border:none !important; background:#ece9e9 !important;
        font-weight:bold; font-size:1.3rem; padding:.25rem .6rem;
    }
    .input-group span, .input-group input { background:#ece9e9 !important; border-radius:30px !important; }
    .form-control, .form-select {
        border:1px solid #3c2f2f; border-radius:30px; background:transparent;
        padding:10px 15px; font-size:.95rem;
    }



     .large-img { border-radius:10px; width:100%; max-height:500px; object-fit:cover; }
    .small-images img {
        border-radius:10px; cursor:pointer; transition:transform .3s;
        height:155px !important; width:100% !important; object-fit:cover;
    }
    .small-images img:hover { transform:scale(1.05); }
    /* --------------------------------------------------------------
       RESPONSIVE
    -------------------------------------------------------------- */
  @media (max-width: 767px) {
     .large-img { 
        border-radius:10px !important; 
        width:100%;
         max-height:400px !important ;
          object-fit:cover;
         }
  .men-section .row {
    text-align: center;
  }

  /* Small images container */
  .small-images {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: -10px;
    flex-wrap: nowrap; /* prevent wrapping unless needed */
    gap: 4px;
    width: 100% !important;
    overflow-x: auto; /* allow horizontal scroll if images overflow */
    padding: 5px 0;
  }

  /* Small individual images */
  .small-images img {
    width: 100px !important; /* adjust this value for your desired size */
    height: 100px !important;
    object-fit: cover !important;
    border-radius: 10px;
    flex-shrink: 0; /* prevent shrinking */
  }

  .quantity-selector {
    justify-content: center;
  }

  .large-img {
    max-height: 310px !important;
    width: 100%;
    object-fit: cover;
  }

  .collection-card .product-image {
    height: 180px;
  }
}

    @media (max-width:576px){
        .review-btn{ width:100%; }
        .col-12.col-md-8 > .d-flex{ flex-direction:column; gap:10px; }
    }
</style>
</head>
<body>

@include('master.navbar')

<section class="men-section" style="background:#ffe6f0;">
    <div class="container-fluid">
        <!-- Breadcrumb -->
        <ul class="d-flex align-items-center list-unstyled mb-3 flex-wrap" style="margin-left:30px;">
            <li><a href="{{ route('home.index') }}" class="text-black text-decoration-none d-flex align-items-center">{{ __('changed_lang.home') }}<i class="bi bi-chevron-right mx-2"></i></a></li>
            @foreach($product->categories as $category)
                <li><a href="{{ route('home.category',$category->id) }}" class="text-black text-decoration-none d-flex align-items-center">{{ $category->category }} <i class="bi bi-chevron-right mx-2"></i></a></li>
            @endforeach
            <li class="text-muted">{{ $product->title }}</li>
        </ul>
    </div>

    <div class="container-fluid" style="padding:30px;padding-top:0;">
        <div class="row align-items-start justify-content-center g-4">

            <!-- Small images -->
            <div class="col-12 col-md-2 d-flex flex-md-column gap-3 justify-content-center order-2 order-md-1 small-images">
                <img src="{{ asset($product->variant_image) }}" alt="{{ $product->title }}" class="img-fluid small-img">
                <img src="{{ asset($product->variant_image) }}" alt="{{ $product->title }}" class="img-fluid small-img">
                <img src="{{ asset($product->variant_image) }}" alt="{{ $product->title }}" class="img-fluid small-img">
            </div>

            <!-- Large image -->
            <div class="col-12 col-md-4 text-center order-1 order-md-2 mb-3 mb-md-0">
                <img src="{{ asset($product->variant_image) }}" alt="{{ $product->title }}" class="img-fluid large-img">
            </div>

            <!-- Product info -->
            <div class="col-12 col-md-6 order-3 text-center text-md-start">
                <h2 class="text-black fw-bold mb-3 mt-4 mt-md-0">{{ $product->title }}</h2>

                <div class="d-flex align-items-center justify-content-center justify-content-md-start mb-3">
                    <div class="me-2">@for($i=1;$i<=5;$i++)<i class="bi bi-star-fill text-warning"></i>@endfor</div>
                    <div class="text-muted">4.5/5</div>
                </div>

                <div class="mb-3 d-flex align-items-center justify-content-center justify-content-md-start gap-3 flex-wrap">
                    <span class="fs-4 fw-bold">${{ $product->price }}</span>
                    @if($product->old_price)
                        <span class="fs-5 text-muted text-decoration-line-through">${{ $product->old_price }}</span>
                        <button class="discount-badge btn btn-sm btn-danger">
                            -{{ round((($product->old_price-$product->price)/$product->old_price)*100) }}%
                        </button>
                    @endif
                </div>

                <p class="text-black mb-4">{{ $product->description }}</p>
                <div style="height:1px;background:#000;"></div>

                @if($product->variants->count())
                    <div class="mb-4 mt-4">
                        <h5 class="fount">Select Color</h5>
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            @foreach($product->variants->where('type', 'Color')->unique('name') as $v)
                                <div class="color-circle" style="background:{{ $v->name }};" data-color="{{ $v->name }}"></div>
                            @endforeach
                        </div>
                    </div>
                    <div style="height:1px;background:#000;"></div>
                    <div class="mb-4 mt-4">
                        <h5 class="fount">{{ __('changed_lang.select_size') }}</h5>
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            @foreach($product->variants->where('type', 'Size')->unique('name') as $v)
                                <button type="button" class="btn btn-outline-dark btn-size" data-size="{{ $v->name }}">{{ $v->name }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-4" style="height:1px;background:#000;"></div>
                @endif

               <div class="d-flex flex-row flex-wrap align-items-center justify-content-center justify-content-md-start gap-3">
                  <div class="quantity-selector d-flex align-items-center">
                    <button type="button" class="btn btn-outline-dark qty-btn" data-action="decrement">-</button>
                    <input type="number" name="quantity" value="1" min="1" class="qty-input text-center" style="width: 60px;">
                    <button type="button" class="btn btn-outline-dark qty-btn" data-action="increment">+</button>
                  </div>

                  <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex flex-grow-1 justify-content-center justify-content-md-start">
                    @csrf
                    <input type="hidden" name="quantity" class="form-qty" value="1">
                    <input type="hidden" name="color" id="selectedColor" value="{{ $product->variants->first()->color ?? '' }}">
                    <input type="hidden" name="size" id="selectedSize">
                    <button type="submit" class="btn btn-dark add-cart-btn">{{ __('changed_lang.add_to_cart') }}</button>
                  </form>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Tabs -->
<section class="mid py-3" style="background:#ffe6f0;">
    <div class="container d-flex justify-content-between">
        <div class="tab-item text-center" data-tab="details"><h5 class="fw-bold mb-1 fount">{{ __('changed_lang.product_details') }}</h5><div class="tab-line-div mt-3"></div></div>
        <div class="tab-item text-center" data-tab="reviews"><h5 class="fw-bold mb-1 fount">{{ __('changed_lang.rating_reviews') }}</h5><div class="tab-line-div mt-3"></div></div>
        <div class="tab-item text-center" data-tab="faqs"><h5 class="fw-bold mb-1 fount">{{ __('changed_lang.faqs') }}</h5><div class="tab-line-div mt-3"></div></div>
    </div>
</section>

<style>
/* Default (Desktop) styles */
.tab-item h5 {
  font-size: 18px;
}

/* Mobile (max-width: 768px) */
@media (max-width: 768px) {
  .tab-item h5 {
    font-size: 13px !important; /* smaller font */
  }

  .mid .container {
    flex-wrap: nowrap !important;
    justify-content: space-between !important;
  }

  .tab-item {
    flex: 1;
  }

  .tab-line-div {
    margin-top: 4px !important;
  }
}
</style>


<!-- Reviews header -->
<section style="background:#ffe6f0;">
  <div class="container">
    <div class="row align-items-center reviews-row" style="width:90%;margin:auto;flex-wrap:nowrap;">
      
      <!-- Title -->
      <div class="col-12 col-md-4 review-title-col">
        <h5 id="sectionTitle" class="mb-0 fw-bold fount">
          {{ __('changed_lang.all_reviews') }}
          <span id="sectionCount" class="text-muted fw-normal">(451)</span>
        </h5>
      </div>

      <!-- Actions -->
      <div class="col-12 col-md-8 review-actions-col">
        <div class="d-flex justify-content-md-end align-items-center gap-2 review-actions">
            <div class="div-dog">
        <div class=" ">
          <button class="btn filter-btn" data-bs-toggle="modal" data-bs-target="#filterModal">
            <i class="bi bi-sliders2-vertical"></i>
          </button>
          </div>
          <div class="dropdown review-dropdown">
            <button class="btn d-flex align-items-center" id="latestDropdown" data-bs-toggle="dropdown">
              LATEST <i class="bi bi-chevron-down ms-1"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#">{{ __('changed_lang.latest') }}</a></li>
              <li><a class="dropdown-item" href="#">{{ __('changed_lang.oldest') }}</a></li>
              <li><a class="dropdown-item" href="#">{{ __('changed_lang.top_rated') }}</a></li>
            </ul>
          </div>
          <div class="">
          <button class="btn review-btn" data-bs-toggle="modal" data-bs-target="#reviewModal">
            Write a Review
          </button>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
    .div-dog{
        display:flex;
        gap: 20px;
    }
/* ===== Desktop Default ===== */
.filter-btn {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: none;
  background: #F0F0F0 !important;
  color: #000;
}

.review-dropdown button {
  border: none;
  background: #F0F0F0;
  font-weight: 500;
  color: #000;
}

.review-btn {
  border-radius: 30px;
  font-weight: bold;
  background: #000;
  color: #fff;
  padding: 10px 20px;
}

/* ===== Remove Hover Effects ===== */
.filter-btn:hover,
.review-dropdown button:hover {
  background: #F0F0F0 !important;
  color: #000 !important;
  box-shadow: none !important;
}
.review-btn:hover {
  background: #000 !important;
  color: #fff !important;
  box-shadow: none !important;
}

/* ===== Mobile View ===== */
@media (max-width: 768px) {
      .div-dog{
        display:flex;
        gap: 20px;
    }
  .reviews-row {
    display: flex !important;
    flex-wrap: nowrap !important;
    justify-content: space-between !important;
    align-items: center !important;
  }

  .review-title-col,
  .review-actions-col {
    flex: 0 0 auto !important;
    width: auto !important;
    padding: 0 !important;
    margin: 0 !important;
  }

  #sectionTitle {
    font-size: 12px !important;
    white-space: nowrap !important;
    margin: 0 !important;
  }

  .review-actions {
    display: flex !important;
    flex-wrap: nowrap !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 6px !important;
  }

  .review-dropdown {
    display: none !important; /* hide dropdown on mobile */
  }


  .filter-btn {
    width: 28px !important;
    height: 28px !important;
    font-size: 13px !important;
    padding: 0 !important;
   
   
  }

  .review-btn {
    font-size: 10px !important;
    padding: 5px 8px !important;
    border-radius: 20px !important;
    white-space: nowrap !important;
  }
}
</style>





 <div class="" style="height:50px;  background-color: #ffe6f0;"></div>

<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1" style="margin: 20px !important;" >
    <div class="modal-dialog modal-dialog-centered bg-dark">
        <div class="modal-content" style=" border: 1px solid black !important; border-radius: 15px !important;" >
            <div class="modal-header"><h5 class="fount modal-title">{{ __('changed_lang.filter_reviews') }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <h6>Filter by Rating</h6>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    @for($i=5;$i>=1;$i--)
                        <button class="btn btn-outline-dark rating-filter" data-rating="{{ $i }}">{{ $i }} <i class="bi bi-star-fill text-warning"></i></button>
                    @endfor
                </div>
                <hr>
                <h6 class="fount">{{ __('changed_lang.sort_by') }}</h6>
                <select class="form-select mt-2" id="sortSelect">
                    <option value="latest">{{ __('changed_lang.latest') }}</option>
                    <option value="oldest">{{ __('changed_lang.oldest') }}</option>
                    <option value="top">{{ __('changed_lang.top_rated') }}</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('changed_lang.cancel') }}</button>
                <button type="button" class="btn btn-dark apply-filter-btn">{{ __('changed_lang.apply_filter') }}</button>
            </div>
        </div>
    </div>
</div>
<!-- Write Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content"style="border-radius:15px !important; border: solid 1px black !important;">
            <div class="modal-header"><h5 class="modal-title fw-bold">{{ __('changed_lang.write_a_review') }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                @auth
                    <form action="{{ route('review.store',$product->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">{{ __('changed_lang.rating') }}</label>
                            <div class="d-flex gap-1">
                                @for($i=1;$i<=5;$i++)
                                    <input type="radio" name="rating" id="modalRating{{ $i }}" value="{{ $i }}" class="d-none">
                                    <label for="modalRating{{ $i }}" style="cursor:pointer;">
                                        <i class="bi bi-star fs-4 text-secondary modal-rating-star" data-value="{{ $i }}"></i>
                                    </label>
                                @endfor
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">{{ __('changed_lang.your_review') }}</label>
                            <textarea name="review" class="form-control" rows="3" placeholder="Write your review..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 rounded-pill">{{ __('changed_lang.submit_review') }}</button>
                    </form>
                @else
                    <p class="text-center">{{ __('changed_lang.please') }} <a href="{{ route('login') }}" class="fw-bold">{{ __('changed_lang.login') }}</a> {{ __('changed_lang.to_write_a_review') }}</p>
                @endauth
            </div>
        </div>
    </div>
</div>

<!-- Product Details -->
<section class="product-details-section mt-0" style="background:#ffe6f0;display:none;">
    <div class="container-fluid" style="width:90%;">
        <div class="row g-3">
            @php
                $details = [
                    'Process' => $product->process,
                    'Variety' => $product->variety,
                    'Length' => $product->length,
                    'Width' => $product->width,
                    'Height' => $product->height,
                    'Description' => $product->description,
                ];
            @endphp
            @foreach($details as $title => $value)
                @if($value)
                    <div class="col-12 col-md-6">
                        <div class="detail-card p-3 border h-100" style="background:#ffe6f0;border-radius:30px;">
                            <h5 class="fount fw-bold mb-2">{{ $title }}</h5>
                            <p style="font-size:.95rem;line-height:1.4;">{{ $value }}</p>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

<!-- Reviews -->
<section class="reviews-section mt-0" style="background:#ffe6f0;display:none;">
    <div class="container-fluid" style="width:90%;">
        <div class="row g-3">
            @forelse($product->reviews as $review)
                <div class="col-12 col-md-6">
                    <div class="review-card p-3 border h-100" style="background:#ffe6f0;border-radius:30px;"
                         data-rating="{{ $review->rating }}" data-date="{{ $review->created_at->format('Y-m-d') }}">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-1">
                                @for($i=1;$i<=5;$i++)
                                    <i class="bi bi-star{{ $i<=$review->rating ? '-fill text-warning' : '' }}"></i>
                                @endfor
                                <span class="ms-2">({{ $review->rating }})</span>
                            </div>
                            <button class="btn btn-sm btn-outline-secondary p-1 border-0"><i class="bi bi-three-dots"></i></button>
                        </div>
                        <div class="mb-2"><span class="fw-bold">{{ $review->user->FName ?? 'Guest' }} {{ $review->user->LName ?? '' }} <i class="bi bi-check-circle-fill text-success"></i></span></div>
                        <p class="fount mb-2" style="font-size:.95rem;line-height:1.4;">"{{ $review->review }}"</p>
                        <p class="fount text-muted mb-0" style="font-size:.85rem;">Posted on {{ $review->created_at->format('F d, Y') }}</p>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center"><p class="fount">{{ __('changed_lang.no_reviews_yet') }}</p></div>
            @endforelse
        </div>
        @if($product->reviews->count()>6)
            <div class="text-center pt-4">
                <button class="btn" style="border-radius:30px;font-weight:bold;background:#ffe6f0;border:1px solid #000;color:#000;">Load More Reviews</button>
            </div>
        @endif
    </div>
</section>

<!-- FAQs -->
@if($product->faqs->count())
<section class="faqs-section mt-0" style="background:#ffe6f0;">
    <div class="container-fluid" style="width:90%;">
        <div class="row g-3">
            @foreach($product->faqs as $faq)
                <div class="col-12">
                    <div class="faq-card p-3 border h-100" style="background:#ffe6f0;border-radius:30px;">
                        <h5 class="fount fw-bold mb-2">{{ $faq->question }}</h5>
                        <p style="font-size:.95rem;line-height:1.4;">{{ $faq->answer }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Related Products -->
<section class="last-section py-5" style="background: #ffe6f0;">
    <div class="container">
        <div class="section-header text-center mb-4"><h2 class="m-0 fount">{{ __('changed_lang.you_might_also_like') }}</h2></div>
        <div class="row g-3 mt-5 justify-content-center">
            @forelse($relatedProducts as $related)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="collection-card text-dark p-3 border rounded shadow-sm h-100 d-flex flex-column align-items-center text-center">
                        <a href="{{ route('home.product',$related->id) }}" class="d-block w-100 mb-2" style="overflow:hidden;border-radius:10px;">
                            <img src="{{ asset($related->variant_image ?? 'images/default.jpg') }}" alt="{{ $related->title }}" class="img-fluid product-image">
                        </a>
                        <p class="fw-bold mb-1">{{ $related->title }}</p>
                        <div class="d-flex align-items-center justify-content-center gap-1 mb-2">
                            @for($i=1;$i<=5;$i++)
                                <i class="bi bi-star{{ $i <= round($related->reviews->avg('rating')??0) ? '-fill text-warning' : '' }}"></i>
                            @endfor
                            <span class="ms-2">({{ number_format($related->reviews->avg('rating')??0,1) }})</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap mt-auto">
                            <span class="fs-5 fw-bold">${{ $related->price }}</span>
                            @if($related->old_price)
                                <span class="fs-6 text-muted text-decoration-line-through">${{ $related->old_price }}</span>
                                <button class="discount-badge btn btn-sm btn-danger">
                                    -{{ round((($related->old_price-$related->price)/$related->old_price)*100) }}%
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">{{ __('changed_lang.no_related_products_found') }}.</p>
            @endforelse
        </div>
    </div>
</section>


<!-- Newsletter Section -->
<section class="newsletter-section">
  <div class="container">
    <div class="newsletter-wrapper">

      <!-- Left Column -->
      <div class="newsletter-left">
        <h4 class="newsletter-title">
          {{ __('changed_lang.stay_upto_date_about') }} <br> {{ __('changed_lang.latest_offers') }}
        </h4>
      </div>

      <!-- Right Column -->
      <div class="newsletter-right">
        <form method="POST" action="{{ route('newsletter.store') }}" class="newsletter-form">
          @csrf

          <!-- Email Input -->
          <div class="input-wrapper">
            <i class="bi bi-envelope-fill newsletter-icon"></i>
            <input type="email" name="email" 
              placeholder="{{ __('changed_lang.enter_your_email_address') }}" required
              class="newsletter-input">
          </div>

          <!-- Subscribe Button -->
          <button type="submit" class="newsletter-btn">
            {{ __('changed_lang.subscribe_to_newsletter') }}
          </button>
        </form>
      </div>

    </div>
  </div>
</section>
<style>
    /* Newsletter Section */
.newsletter-section {
  background-color: #ffe6f0;
  padding: 1rem 0;
}

.newsletter-wrapper {
  background-color: #1C1E21;
  border-radius: 15px;
  padding: 30px;
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  align-items: center;
  text-align: center;
}

@media (min-width: 768px) {
  .newsletter-wrapper {
    text-align: left;
    flex-wrap: nowrap;
  }
}

/* Left Column */
.newsletter-left {
  width: 100%;
  margin-bottom: 1.5rem;
}

@media (min-width: 768px) {
  .newsletter-left {
    width: 50%;
    margin-bottom: 0;
  }
}

.newsletter-title {
  color: gold;
  font-weight: bold;
  text-transform: uppercase;
  margin: 0;
  text-align: center;
}

@media (min-width: 768px) {
  .newsletter-title {
    text-align: left;
  }
}

/* Right Column */
.newsletter-right {
  width: 100%;
  display: flex;
  justify-content: center;
}

@media (min-width: 768px) {
  .newsletter-right {
    width: 40%;
    justify-content: flex-end;
  }
}

.newsletter-form {
  width: 75%;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

/* Input Wrapper */
.input-wrapper {
  position: relative;
  margin-bottom: 0.5rem;
}

.newsletter-icon {
  position: absolute;
  left: 20px;
  top: 50%;
  transform: translateY(-50%);
  color: black;
  font-size: 1.1rem;
}

.newsletter-input {
  width: 100%;
  padding: 10px 10px 10px 40px;
  border-radius: 30px;
  border: 1px solid #000;
  text-align: center;
  font-size: 1rem;
}

.newsletter-input::placeholder {
  color: #666;
}

/* Button */
.newsletter-btn {
  background-color: gold;
  color: black;
  border: 1px solid #000;
  border-radius: 30px;
  padding: 10px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.newsletter-btn:hover {
  background-color: #e6c200;
  transform: translateY(-1px);
}
</style>



@include('master.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/script.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    /* ---------- Quantity ---------- */
    const qtyInput = document.querySelector('.qty-input');
    const formQty = document.querySelector('.form-qty');
    document.querySelector('.qty-btn[data-action="increment"]').addEventListener('click', () => { qtyInput.value = +qtyInput.value + 1; formQty.value = qtyInput.value; });
    document.querySelector('.qty-btn[data-action="decrement"]').addEventListener('click', () => { if (+qtyInput.value > 1) { qtyInput.value = +qtyInput.value - 1; formQty.value = qtyInput.value; } });
    qtyInput.addEventListener('input', () => { if (+qtyInput.value < 1) qtyInput.value = 1; formQty.value = qtyInput.value; });

    /* ---------- Size ---------- */
    document.querySelectorAll('.btn-size').forEach(b => b.addEventListener('click', function () {
        document.querySelectorAll('.btn-size').forEach(x => x.classList.remove('active'));
        this.classList.add('active');
        document.getElementById('selectedSize').value = this.textContent.trim();
    }));

    /* ---------- Color ---------- */
    document.querySelectorAll('.color-circle').forEach(c => c.addEventListener('click', function () {
        document.querySelectorAll('.color-circle').forEach(x => { x.classList.remove('selected'); x.innerHTML = ''; });
        this.classList.add('selected');
        this.innerHTML = '<i class="bi bi-check text-white"></i>';
        document.getElementById('selectedColor').value = this.style.backgroundColor;
    }));

    /* ---------- Tabs ---------- */
    const tabs = document.querySelectorAll('.tab-item');
    const sections = {
        details: document.querySelector('.product-details-section'),
        reviews: document.querySelector('.reviews-section'),
        faqs: document.querySelector('.faqs-section')
    };
    const title = document.getElementById('sectionTitle');
    const count = document.getElementById('sectionCount');

    tabs.forEach(t => t.addEventListener('click', () => {
        Object.values(sections).forEach(s => s.style.display = 'none');
        tabs.forEach(x => x.classList.remove('active'));

        const key = t.dataset.tab;
        sections[key].style.display = 'block';
        t.classList.add('active');

        if (key === 'details') { title.textContent = 'Product Details'; count.textContent = ''; }
        else if (key === 'reviews') { title.textContent = 'All Reviews'; count.textContent = `(${sections.reviews.querySelectorAll('.review-card').length})`; }
        else { title.textContent = 'FAQs'; count.textContent = `(${sections.faqs.querySelectorAll('.faq-card').length})`; }
    }));
    tabs[0].click();

    /* ---------- Review filter (demo) ---------- */
    document.querySelector('.apply-filter-btn')?.addEventListener('click', () => {
        const rating = document.querySelector('.rating-filter.btn-dark')?.dataset.rating || 'Any';
        const sort = document.getElementById('sortSelect').value;
        alert(`Filter: Rating ${rating} | Sort: ${sort}`);
        bootstrap.Modal.getInstance(document.getElementById('filterModal')).hide();
    });

    /* ---------- Dropdown sort ---------- */
    document.querySelectorAll('#latestDropdown ~ .dropdown-menu .dropdown-item').forEach(item => {
        item.addEventListener('click', e => {
            e.preventDefault();
            const type = item.textContent.toLowerCase();
            const cards = Array.from(document.querySelectorAll('.review-card'));
            cards.sort((a, b) => {
                if (type === 'latest') return new Date(b.dataset.date) - new Date(a.dataset.date);
                if (type === 'oldest') return new Date(a.dataset.date) - new Date(b.dataset.date);
                return +b.dataset.rating - +a.dataset.rating;
            });
            const container = document.querySelector('.reviews-section .row');
            cards.forEach(c => container.appendChild(c));
        });
    });

    /* ---------- Modal star rating ---------- */
    document.querySelectorAll('.modal-rating-star').forEach(s => s.addEventListener('click', function () {
        const val = this.dataset.value;
        document.querySelectorAll('.modal-rating-star').forEach(x => x.classList.remove('text-warning'));
        for (let i = 0; i < val; i++) document.querySelectorAll('.modal-rating-star')[i].classList.add('text-warning');
        document.getElementById(`modalRating${val}`).checked = true;
    }));
});
</script>
<!-- SweetAlert CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    @if (session('success'))
        Swal.fire({
            title: "Success!",
            text: @json(session('success')),
            icon: "success",
             timer: 2000,
            showConfirmButton: 'ok'
        });
    @endif

    @if (session('error'))
        Swal.fire({
            title: "Error!",
            text: @json(session('error')),
            icon: "error",
            timer: 2000,
            confirmButtonText: "OK"
        });
    @endif
</script>
</body>
</html>
