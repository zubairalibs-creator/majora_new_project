
    <!DOCTYPE html>
<html lang="en">
<head>
@include('master.header')
</head>
<body>
    
    @include('master.navbar')
    
    <div class="container my-5">
        <div class="row g-4 d-flex">
            <ul class="d-flex align-items-center list-unstyled mb-3 flex-wrap px-3">
                <li>
                    <a href="#" class="text-black text-decoration-none d-flex align-items-center">
                        HOME <i class="bi bi-chevron-right mx-2"></i>
                    </a>
                </li>
                <li>
                    <a href="#" class="text-black text-decoration-none d-flex align-items-center">
                        Cart
                    </a>
                </li>
            </ul>
            <!-- Cart Items -->
            <div class="col-12 col-md-7">
                <h3 class="mb-3">Your Cart</h3>
                <div class=" p-2" style="border-radius: 20px; border: solid 1px black;">
                    <div class="cart-item d-flex p-3 mb-0 position-relative">
                        <!-- Image -->
                        <img src="images/f04a017db094f9a20c2328f54a31b153619784f3.png" alt="Gradient Graphic T-shirt"
                            class="cart-img">

                        <!-- Product info -->
                        <div class="ms-3 flex-grow-1 d-flex flex-column justify-content-center">
                            <h6 class="mb-2">Gradient Graphic T-shirt</h6>
                            <small><b>Size:</b> Large</small>
                            <small><b>Color:</b> White</small>
                            <p class="mb-0 mt-3"><b>$145</b></p>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex flex-column justify-content-between align-items-end">
                            <!-- Delete button top-right -->
                            <i class="bi bi-trash delete-btn"></i>

                            <!-- Quantity controls bottom-right -->
                            <div class="quantity-controls d-flex align-items-center">
                                <button class="btn btn-sm qty-btn">-</button>
                                <span class="mx-2">1</span>
                                <button class="btn btn-sm qty-btn">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="" style="width: 90%; height: 1px; background: #000 !important; margin: auto;"></div>
                    <div class="cart-item d-flex p-3 mb-0 position-relative">
                        <!-- Image -->
                        <img src="images/f04a017db094f9a20c2328f54a31b153619784f3.png" alt="Gradient Graphic T-shirt"
                            class="cart-img">

                        <!-- Product info -->
                        <div class="ms-3 flex-grow-1 d-flex flex-column justify-content-center">
                            <h6 class="mb-2">Gradient Graphic T-shirt</h6>
                            <small><b>Size:</b> Large</small>
                            <small><b>Color:</b> White</small>
                            <p class="mb-0 mt-3"><b>$145</b></p>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex flex-column justify-content-between align-items-end">
                            <!-- Delete button top-right -->
                            <i class="bi bi-trash delete-btn"></i>

                            <!-- Quantity controls bottom-right -->
                            <div class="quantity-controls d-flex align-items-center">
                                <button class="btn btn-sm qty-btn">-</button>
                                <span class="mx-2">1</span>
                                <button class="btn btn-sm qty-btn">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="" style="width: 90%; height: 1px; background: #000 !important; margin: auto;"></div>

                    <div class="cart-item d-flex p-3 mb-0 position-relative">
                        <!-- Image -->
                        <img src="images/f04a017db094f9a20c2328f54a31b153619784f3.png" alt="Gradient Graphic T-shirt"
                            class="cart-img">

                        <!-- Product info -->
                        <div class="ms-3 flex-grow-1 d-flex flex-column justify-content-center">
                            <h6 class="mb-2">Gradient Graphic T-shirt</h6>
                            <small><b>Size:</b> Large</small>
                            <small><b>Color:</b> White</small>
                            <p class="mb-0 mt-3"><b>$145</b></p>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex flex-column justify-content-between align-items-end">
                            <!-- Delete button top-right -->
                            <i class="bi bi-trash delete-btn"></i>

                            <!-- Quantity controls bottom-right -->
                            <div class="quantity-controls d-flex align-items-center">
                                <button class="btn btn-sm qty-btn">-</button>
                                <span class="mx-2">1</span>
                                <button class="btn btn-sm qty-btn">+</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>





            <!-- Order Summary -->
            <div class="col-12 col-md-5">
                <div class="order-summary p-4 rounded-4 shadow-sm mt-5" style="border: 1px solid #000;margin-top: 0px;">
                    <h4 class="mb-4 text-start">Order Summary</h4>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>$565</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Discount (-20%)</span>
                        <span class="text-danger">-$113</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery Fee</span>
                        <span>$15</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between  mb-3 fs-5">
                        <span>Total</span>
                        <span>$467</span>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 border-dark rounded-start-pill">
                                <i class="bi bi-tag-fill"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 border-dark rounded-end-pill"
                                placeholder="Add promo code">
                        </div>
                        <button class="apply-btn btn btn-dark rounded-pill ms-2 px-4">Apply</button>
                    </div>



                    <button class="checkout-btn btn btn-dark w-100 rounded-pill py-2 fw-semibold">
                        Go to Checkout &rarr;
                    </button>
                </div>
            </div>

        </div>
    </div>






    <!-- Newsletter Section -->
    <section class="litel py-4" style="background-color: #ffe6f0;">
        <div class="container">
            <div class="row justify-content-center align-items-center bg-black text-center text-md-start"
                style="border-radius: 15px; padding: 30px;">
                <div class="col-12 col-md-6 mb-3 mb-md-0">
                    <h4 class="fw-bold text-uppercase" style="color: gold;">
                        STAY UPTO DATE ABOUT <br> LATEST OFFERS
                    </h4>
                </div>
                <div class="col-12 col-md-4 d-flex flex-column align-items-center align-items-md-end">
                    <button class="btn d-flex align-items-center justify-content-center gap-2 w-75 mb-2"
                        style="background-color: white; color: black; border-radius: 30px; border: 1px solid #000;">
                        <i class="bi bi-envelope-fill"></i>
                        Enter your email address
                    </button>
                    <button class="btn w-75"
                        style="background-color: gold; color: black; border-radius: 30px; border: 1px solid #000;">
                        Subscribe to Newsletter
                    </button>
                </div>
            </div>
        </div>
    </section>

   
@include('master.footer')
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>