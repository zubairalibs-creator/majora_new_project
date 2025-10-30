<!DOCTYPE html>
<html lang="en">
<head>
@include('master.header')
  <style>
    body {
      background-color: #fde8de;
      
      color: #1a1a1a;
    }

    .fount{
    font-family: 'Cormorant SC', serif;
  }

    .order-container {
      max-width: 1100px;
      margin: 60px auto;
      background-color: #fde8de;
    }

    .order-box {
    
      padding: 20px;
      
    }

    .order-item {
      position: relative;
      display: flex;
      align-items: center;
      
     
    }

    .order-item:last-child {
      border-bottom: none;
    }

    .order-img {
      width: 80px;
      height: 100px;
      border-radius: 5px;
      object-fit: cover;
    }

    .order-details {
      flex: 1;
      margin-left: 20px;
    }

    .order-details h6 {
      font-size: 17px;
      font-weight: 300;
      margin-bottom: 5px;
    }

    .order-details p {
      font-size: 14px;
      margin: 0;
      color: #555;
    }

    .price-quantity {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 8px;
    }

    .price {
      font-weight: bold;
      font-size: 12px;
    }

    .quantity {
      font-size: 16px;
      color: #444;
      background-color: #fde8de;
      padding: 2px 10px;
      border-radius: 20px;
      border: 1px solid black;
    }

    .remove-btn {
      position: absolute;
      top: 10px;
      right: 10px;
      color: #ff4d4d;
      font-size: 18px;
      cursor: pointer;
      transition: 0.3s;
    }

 

    .summary-box {
      background-color: #fde8de;
      border-radius: 10px;
      padding: 25px;
      height: fit-content;
    }

    .summary-box h5 {
      font-weight: 600;
      margin-bottom: 20px;
    }

    .summary-box p {
      display: flex;
      justify-content: space-between;
      margin: 5px 0;
    }

    .summary-box p span {
      font-weight: 500;
    }

    .discount {
      color: #d93636;
    }

    .total {
      border-top: 1px solid #ccc;
      padding-top: 10px;
      font-weight: bold;
    }

    .cancel-btn {
      background-color: #000;
      color: #fff;
      border: none;
      border-radius: 30px;
      padding: 10px 30px;
      margin-top: 20px;
      font-size: 15px;
      transition: 0.3s;
    }

  
  </style>
</head>
<body>
    @include('master.navbar')

  <div class="order-container">
    <h4 class="mb-4 fount">My Orders</h4>

    <div class="row g-3">
      <!-- Left: Order List -->
      <div class="col-md-8" >
        <div class="order-box" style="border: #000 solid 1px; border-radius: 20px;">
          <!-- Item 1 -->
          <div class="order-item">
            <div class="remove-btn"><i class="bi bi-trash3-fill"></i></div>
            <img src="images/f04a017db094f9a20c2328f54a31b153619784f3 - Copy.png" alt="T-Shirt" class="order-img">
            <div class="order-details">
              <h6 class="fount">Goofiest Graphic T-shirt</h6>
              <p> <b>Size:</b> Large</p>
              <p> <b>Color:</b> White</p>
              <div class="price-quantity">
                <div class="price">$145</div>
                <div class="quantity">1</div>
              </div>
            </div>
          </div>
          <div class="mt-3 mb-3" style="height: 1px; background-color: #000;"></div>

          <!-- Item 2 -->
          <div class="order-item">
            <div class="remove-btn"><i class="bi bi-trash3-fill"></i></div>
            <img src="images/image.png" alt="Jeans" class="order-img">
            <div class="order-details">
              <h6 class="fount">Checkered Shirt</h6>
              <p><b>Size:</b> Medium</p>
              <p><b>Color:</b>  Red</p>
              <div class="price-quantity">
                <div class="price">$130</div>
                <div class="quantity">1</div>
              </div>
            </div>
          </div>
           <div class="mt-3 mb-3" style="height: 1px; background-color: #000;"></div>

          <!-- Item 3 -->
          <div class="order-item">
            <div class="remove-btn"><i class="bi bi-trash3-fill"></i></div>
            <img src="images/769b9d60ff941dde9bc0e54431b8d8fe3182f5e9.png" alt="Jeans" class="order-img">
            <div class="order-details">
              <h6 class="fount">Skinny Fit Jeans</h6>
              <p ><b>Size:</b> Free</p>
              <p> <b>Color:</b> Blue</p>
              <div class="price-quantity">
                <div class="price">$280</div>
                <div class="quantity">1</div>
              </div>
            </div>
          </div>
           <div class="mt-3 mb-3" style="height: 1px; background-color: #000;"></div>
        </div>
      </div>

      

      <!-- Right: Order Summary -->
      <div class="col-md-4" >
        <div class="summary-box" style="border: #000 solid 1px; border-radius: 20px;">
          <h5 class="fount">Order Summary</h5>
          <p class="fount"><span>Subtotal</span> <span>$965</span></p>
          <p class="fount discount"><span>Discount (13%)</span> <span>-$113</span></p>
          <p class="fount"><span>Delivery Fee</span> <span>$15</span></p>
          <p class="fount total"><span>Total</span> <span>$467</span></p>
          <button class="cancel-btn w-100">Cancel Order</button>
        </div>
      </div>
    </div>
  </div>

   @include('master.footer')

</body>
</html>
