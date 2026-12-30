<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Your Details . Jutte</title>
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
    
            <h1>Checkout</h1>
            

          @if(isset($buyNow))
             <!-- Buy Now product summary goes here -->
            @endif

   <form action="{{ isset($buyNow) ? url('/place-buy-now-order') : url('/place-order') }}"
          method="POST">

               @csrf

               <input
                   type="text"
                   name="customer_name"
                   placeholder="Full Name"
                   required
               >

                <input
                     type="tel"
                     name="phone"
                     placeholder="Phone Number"
                     required
                 >

                 <textarea
                     name="address"
                     placeholder="Delivery Address"
                     required
                 ></textarea>

                 <button type="submit">Place Order</button>

        </form>


        
  <script src="{{ asset('js/script.js') }}"></script>
  
</body>
</html>