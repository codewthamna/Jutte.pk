<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Sales .Jutte</title>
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
         <a href="#"> Sale</a>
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

                <input type="search" id="navSearchInput" placeholder="Search for shoes...">
                 <button><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>

<main class="sales-bg">
    <img src="{{ asset('images/shoes/sale3.jpg') }}" alt="Sale">

    <div class="sales-text">
           <h1>50% off on new winter collection </h1>
               <p>Step into comfort.Step into style</p>
               <a href="/allShoes">
                   <button id="shopBtn" class="shopBtn">Shop The Sale</button>
                 </a>

      </div>




    

</main>
<section class="sale-categories">

    <h2>SHOP SALE BY CATEGORY</h2>

    <div class="sale-category-container">

        <a href="/allShoes?category=men&sale=1" class="sale-card">
            <img src="{{ asset('images/shoes/Men1.webp') }}" alt="High Nord">
            <h3>MEN</h3>
            <span>Explore Collection →</span>
        </a>

        <a href="/allShoes?category=women&sale=1" class="sale-card">
                <img src="{{ asset('images/shoes/Women1.webp') }}" alt="PLUSH HUES HURON SLIPPERS">

            <h3>WOMEN</h3>
            <span>Explore Collection →</span>
        </a>

        <a href="/allShoes?category=kids&sale=1" class="sale-card">
            <img src="{{ asset('images/shoes/Kid1.webp') }}" alt="WHALE SAMBA">
            <h3>KIDS</h3>
            <span>Explore Collection →</span>
        </a>

    </div>

</section>




<section class="special-offers">

    <h2>SPECIAL OFFERS</h2>
    <p class="offers-subtitle">Great deals. Better steps.</p>

    <div class="offers-container">

        <div class="offer-card">
            <div class="offer-info">
                <span>LIMITED OFFER</span>
                <h3>WINTER COLLECTION</h3>
                <h2>50% OFF</h2>
                <a href="/all-shoes?sale=1">SHOP NOW →</a>
            </div>

            <img src="{{ asset('images/shoes/women17.webp') }}" alt="Winter Sale">
        </div>

        <div class="offer-card">
            <div class="offer-info">
                <span>EXCLUSIVE DEAL</span>
                <h3>SELECTED SNEAKERS</h3>
                <h2>30% OFF</h2>
                <a href="/all-shoes?sale=1">SHOP NOW →</a>
            </div>

            <img src="{{ asset('images/shoes/kids17.webp') }}" alt="Sneaker Offer">
        </div>

    </div>

</section>

<script src="{{ asset('js/script.js') }}"></script>    
</body>
</html>