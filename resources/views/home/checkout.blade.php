
<!DOCTYPE html>
<html lang="en">
<head>
@include('master.header')
</head>
<body>

  <!-- Navbar -->
 @include('master.navbar')


    <div class="container my-5">
        <div class="row g-4 d-flex">
            <ul class="d-flex align-items-center list-unstyled mb-3 flex-wrap px-3">
                <li>
                    <a href="#" class="text-black text-decoration-none d-flex align-items-center">
                        Cart <i class="bi bi-chevron-right mx-2"></i>
                    </a>
                </li>
                <li>
                    <a href="#" class="text-black text-decoration-none d-flex align-items-center">
                        Checkout
                    </a>
                </li>
            </ul>
            <!-- Cart Items -->
            <div class="col-12 col-md-6">
                <h3 class="mb-3">SHIPPING</h3>
                <div class=" p-2" style="border-radius: 20px; border: solid 1px black;">


                    <div class="" style="padding: 20px;">

                        <div class="checkout-form">
                            <!-- Contact Info -->
                            <div class="form-section">
                                <h6 class="mb-3">CONTACT INFO</h6>
                                <input type="email" class="form-control mb-3" placeholder="Email">
                                <input type="text" class="form-control" placeholder="Phone">
                            </div>

                            <!-- Shipping Address -->
                            <div class="form-section">
                                <h6 class="mt-4 mb-3">SHIPPING ADDRESS</h6>
                                <div class="row g-3">

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" placeholder="First Name">
                                        </div>
                                        <div class="col-md-6">
                                            <select class="form-select">
                                                <option selected disabled>Last Name</option>
                                                <option>Ahmed</option>
                                                <option>Ali</option>
                                                <option>Khan</option>
                                                <option>Shaikh</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <select class="form-select">
                                            <option selected>Country</option>
                                            <option>Pakistan</option>
                                            <option>USA</option>
                                            <option>UK</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <input type="text" class="form-control" placeholder="Street / Region">
                                    </div>
                                    <div class="col-md-12">
                                        <input type="text" class="form-control" placeholder="Address">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="City">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="Postal Code">
                                    </div>
                                </div>
                            </div>
                        </div>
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