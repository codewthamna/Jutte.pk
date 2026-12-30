<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
     <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap">
     <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>All Products . Jutte</title>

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
                <input type="search"  id="navSearchInput"  placeholder="Search for shoes...">
                 <button><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>

<section class="main1-section">
    

    <h1>All Shoes</h1>
    
    <div class="search-div">
        <input type="text" id="search-bar" class="search-bar" placeholder="Search Shoes....">

          <button class="search-btn" id="searchBtn" >
              <i class="fa-solid fa-magnifying-glass"></i>
          </button>
    </div>
    
    <div class="sort-div">
             <button class="sortBtn">
                 Sort By <i class="fa-solid fa-triangle"></i>
             </button>

             <select id="sortSelect">
                 <option value="default">Default</option>
                 <option value="name-asc">Name : A - Z</option>
                 <option value="name-desc">Name : Z - A</option>
                 <option value="price-asc">Price : Low -> High</option>
                 <option value="price-desc">Price : High -> Low</option>
             </select>
     </div>

</section>

<main class="main">
    @if(request('category') == null)
    
<h1>MEN</h1>
     <section class="men-section">

    @foreach($menProducts as $product)

        <div class="men-shoe">

            <a href="{{ url('/productDetails/' . $product->id) }}">
                <img src="{{ asset($product->image) }}"
                     alt="{{ $product->name }}">
            </a>

            <p class="MenParah">{{ $product->name }}</p>

           <span class="shoe-price"
               data-price="{{ $product->sale_price ?? $product->price }}">
                Rs. {{ number_format($product->sale_price ?? $product->price) }}/-pkr
            </span>

            <p class="MenParah">FREE SHIPPING ON PRE-PAID ORDERS</p>

            <a href="{{ url('/productDetails/' . $product->id) }}">
                <button class="MenBtn">View Details</button>
            </a>

        </div>

    @endforeach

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

            <span class="shoe-price"
                   data-price="{{ $product->sale_price ?? $product->price }}">
                  Rs. {{ number_format($product->sale_price ?? $product->price) }}/-pkr
               </span>

            <p class="MenParah">
                FREE SHIPPING ON PRE-PAID ORDERS
            </p>

            <a>
                <button class="MenBtn">
                    View Details
                </button>
            </a>

        </div>

    @endforeach

</section>



    <section class="kids-section">
        <h1>KIDS</h1>

        @foreach($kidsProducts as $product)
        
        <div class="kids-shoe">
             <a href="{{ url('/productDetails/' . $product->id) }}">
                 <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
              </a>
            <p class="MenParah"> {{ $product->name }}</p>
            <span class="shoe-price"
                data-price="{{ $product->sale_price ?? $product->price }}">
                Rs. {{ number_format($product->sale_price ?? $product->price) }}/-pkr
            </span>
            <p class="MenParah"> FREE SHIPPING ON PRE-PAID ORDERS</p>
             <a>
                <button class="MenBtn">
                    View Details   
                </button>
            </a>


        </div>
  
         
          

          @endforeach
    
    </section>

   
    @else

<h1>{{ strtoupper($category) }}</h1>

<section class="men-section">

    @foreach($products as $product)

        <div class="men-shoe">

            <a href="{{ url('/productDetails/' . $product->id) }}">
                <img src="{{ asset($product->image) }}"
                     alt="{{ $product->name }}">
            </a>

            <p class="MenParah">{{ $product->name }}</p>

             <span class="shoe-price"
                  data-price="{{ $product->sale_price ?? $product->price }}">
                 Rs. {{ number_format($product->sale_price ?? $product->price) }}/-pkr
             </span>

            <p class="MenParah">FREE SHIPPING ON PRE-PAID ORDERS</p>

            <a href="{{ url('/productDetails/' . $product->id) }}">
                <button class="MenBtn">View Details</button>
            </a>

        </div>

    @endforeach

</section>

@endif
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

<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>