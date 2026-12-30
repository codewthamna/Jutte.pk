<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Product Details . Jutte</title>
</head>
<body>

<header class="top-nav">
    <div class="nav-left">
        
        <span class="brand"><a href="/"><i class="fa-solid fa-shoe-prints"></i> Jutte</a></span>
         
    </div>
      <nav class="nav-links">
        <a href="/"> Home</a>
         <a href="/allShoes?category=men"> Men</a>
         <a href="/allShoes?category=women"> Women</a>
         <a href="/allShoes?category=kids"> Kids</a>
         <a href="/sales"> Sale</a>
    </nav>

    <div class="nav-right">

         <div class="nav-item" data-menu="user-icons">
             <a href="/login" class="icon-btn" aria-label="user">
                     <i class="fa-solid fa-user"></i>
                 </a>
            <button class="icon-btn" aria-label="search" id="searchToggle">
                 <i class="fa-solid fa-magnifying-glass"></i>
            </button>
             <a href="/cart" class="icon-btn">
               <i class="fa-solid fa-cart-shopping"></i>
             </a>
      
         </div>
  </div>

   
</header>

            <div class="nav-search" id="navSearch"> 
                  <input type="search"  id="navSearchInput" placeholder="Search for shoes...">
                 <button><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>


      <h1>Product Details</h1>
 <div class="product-details">
    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
          <div class="product-info">
              <h1 class="prodH1">{{ $product->name }}</h1>
              @if($product->sale_price)
              <p>Rs. {{ number_format($product->sale_price) }}/-pkr</p>
               <del>Rs. {{ number_format($product->price) }}/-pkr</del>
              @else
               <p>Rs. {{ number_format($product->price) }}/-pkr</p>
               @endif
              <p>{{ $product->description }}</p>

              @if($product->stock > 0)
                  <p class="in-stock">In Stock</p>
              @else
                 <p class="out-of-stock">Out of Stock</p>
              @endif
               
              <h3>Select Size</h3>

              <select id="shoeSize">
                  <option value="">Choose Size</option>
                  <option value="39">39</option>
                  <option value="40">40</option>
                  <option value="41">41</option>
                  <option value="42">42</option>
              </select>

               <h3>Quantity</h3>

               <button id="decreaseQty">-</button>

               <span id="quantity">1</span>

               <button id="increaseQty">+</button>

               <br><br>

     @if($product->stock > 0)

           <form action="{{ url('/add-to-cart') }}" method="POST">
               @csrf

               <input type="hidden" name="product_id" value="{{ $product->id }}">

               <input type="hidden" name="quantity" id="cartQuantity" value="1">

               <input type="hidden" name="size" id="cartSize">

               <button type="submit" class="prodBtn1" id="addToCartBtn">
                   Add to Cart
               </button>
           </form>

      
           @else

    <button class="prodBtn1" disabled>Out of Stock</button>

@endif


              
              
    <form action="{{ url('/buy-now') }}" method="POST" id="buyNowForm">
    @csrf

             <input type="hidden" name="product_id" value="{{ $product->id }}">

             <input type="hidden" name="quantity" id="buyNowQuantity" value="1">

             <input type="hidden" name="size" id="buyNowSize">

             <button type="submit" class="prodBtn2">
                 Buy it now
             </button>
    </form>
                <div class="payments">
                      <div class="pay1"><i class="fa-regular fa-face-smile"></i>Pay in 3 Easy Installments</div>
                      <div class="pay1"><i class="fa-solid fa-lock"></i>100% Secure Online Payments</div>
                      <div class="pay1"><i class="fa-solid fa-credit-card"></i>Free Delivery on All Prepaid Orders</div>
                 </div>

                <div class="free-shipping">
                     <h3><i class="fa-solid fa-truck"></i>FREE SHIPPING <span>+</span></h3>

                     <P>
                        Nation wide Free Shipping on Prepaid orders only.
                    </P>

                </div>

          

              <div class="description">
          
                     <h3><i class="fa-solid fa-clipboard"></i>DESCRIPTION <span>+</span></h3>
          
                     <p>
                          Meet your new go-to sandals, designed for all-day wear.
                          Say goodbye to foot fatigue, as the flexible design moves
                                  with you, ensuring comfort that lasts from morning to night.
                      </p>
          
                      <ul>
                          <li>Cushioned Footbed: Keeps your feet at ease.</li>
                          <li>Flexible Design: Moves with you for natural comfort.</li>
                          <li>Durable Outsole: For steady steps.</li>
                      </ul>

                </div>
         </div>

    </div>



<footer class="Home-footer">

    <p>JOIN US</p>
    <a href="/">@JUTTE.PK</a>

    <section class="Footer-imgs">
        <div class="footer-divs">
             <img src="{{ asset('images/shoes/FootersImg/Footer1.webp') }}" alt="Shoes">
        </div>

        <div class="footer-divs">
             <img src="{{ asset('images/shoes/FootersImg/Footer2.webp') }}" alt="Shoes">
        </div>

        <div class="footer-divs">
             <img src="{{ asset('images/shoes/FootersImg/Footer3.webp') }}" alt="Shoes">
        </div>

        <div class="footer-divs">
             <img src="{{ asset('images/shoes/FootersImg/Footer4.webp') }}" alt="Shoes">
        </div>

        <div class="footer-divs">
             <img src="{{ asset('images/shoes/FootersImg/Footer5.webp') }}" alt="Shoes">
        </div>

        <div class="footer-divs">
             <img src="{{ asset('images/shoes/FootersImg/Footer6.webp') }}" alt="Shoes">
        </div>
    </section>
     <h1>Visit our Jutte.pk site or Go to our Social media</h1>
     <p><i class="fa-regular fa-copyright"></i>2000 - 2026, Jutte.pk,Inc or its affiliates</p>

    <section class="footer-section">
        <div class="footer-icons">
            <i class="fa-brands fa-youtube"></i>
        </div>
        <div class="footer-icons">
            <i class="fa-brands fa-facebook-f"></i>
        </div>
        <div class="footer-icons">
            <i class="fa-brands fa-instagram"></i>
        </div>
        <div class="footer-icons">
            <i class="fa-brands fa-x-twitter"></i>
        </div>
        <div class="footer-icons">
            <i class="fa-brands fa-tiktok"></i>
        </div>
    </section>

</footer>
    <script src="{{ asset('js/script.js') }}"></script>

</body>
</html>