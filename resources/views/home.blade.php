<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Home . Jutte</title>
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
           
                 @if(Auth::check())

                        <button type="button" class="icon-btn" aria-label="logout"
                             onclick="window.confirmLogout()">
                               <i class="fa-solid fa-right-from-bracket"></i>
                         </button>

                 @else

                         <a href="/login" class="icon-btn" aria-label="user">
                              <i class="fa-solid fa-user"></i>
                         </a>

                @endif
            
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

            




<section class="Title-home" id="Title-home">
      <img src="{{ asset('images/shoes/HomeImg.jfif') }}" alt="Shoes">
      <div class="Title-home-text">
           <h1>WELCOME TO JUTTE</h1>
               <p>Step into comfort.Step into style</p>
               <a href="/allShoes">
                   <button id="shopBtn" class="shopBtn">Shop Now</button>
                 </a>

      </div>
     
</section>

<main id="main" class="main">
    <h1> MEN</h1>
    <section class="men-section">
        
     @foreach($menProducts as $product)
          <div class="men-shoe">

             <a href="{{ url('/productDetails/' . $product->id) }}">
                   <img src="{{ asset($product->image) }}"
                    alt="{{ $product->name }}">
              </a>

                <p class="MenParah">{{ $product->name }}</p>

                @if($product->sale_price)
                    <span>Rs.{{ number_format($product->sale_price) }}/-pkr</span>
                @else
                    <span>Rs.{{ number_format($product->price) }}/-pkr</span>
                @endif

                <p class="MenParah">FREE SHIPPING ON PRE-PAID ORDERS</p>

                <a href="{{ url('/productDetails/' . $product->id) }}">
                    <button class="MenBtn">View Details</button>
                </a>

            </div>
     @endforeach
    
          <a href="/allShoes?category=men">
               <button class="FullView">View All</button>
          </a>


    </section>

    <section class="women-section">
        <h1>WOMEN</h1>
        @foreach($womenProducts as $product)
              
               <div class="women-shoe">

                         <a href="{{ url('/productDetails/' . $product->id) }}">
                             <img src="{{ asset($product->image) }}"
                                  alt="{{ $product->name }}">
                         </a>

                         <p class="MenParah">{{ $product->name }}</p>

                         @if($product->sale_price)
                             <span>Rs.{{ number_format($product->sale_price) }}/-pkr</span>
                         @else
                             <span>Rs.{{ number_format($product->price) }}/-pkr</span>
                         @endif

                         <p class="MenParah">FREE SHIPPING ON PRE-PAID ORDERS</p>

                         <a href="{{ url('/productDetails/' . $product->id) }}">
                             <button class="MenBtn">View Details</button>
                         </a>

                </div>
         @endforeach

              <a href="/allShoes?category=women">
                    <button class="FullView">View All</button>
               </a>
        
    </section>
</main>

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



<div id="logoutPopup" class="logout-popup" style="display:none;">

    <p>Are you sure you want to log out?</p>

    
    <form action="/logout" method="POST">
        @csrf
        <button type="submit">LOGOUT</button>
    </form>

    <button type="button" onclick="closeLogout()">CANCEL</button>

</div>

<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>