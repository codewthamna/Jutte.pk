<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Signup . Jutte</title>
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
                <input type="search"  id="navSearchInput"  placeholder="Search for shoes...">
                 <button><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>

 
 <section class="user-signup">
    <h1>SIGN UP</h1>
    <p>Please fill in the information below:</p>

    <form action="/signup" method="POST">
        @csrf

        <input type="text" id="Firstname" name="first_name" placeholder="First name">

        <input type="text" id="Lastname" name="last_name" placeholder="Last name">

        <input type="email" id="email" name="email" placeholder="Email">

        <input type="password" id="password" name="password" placeholder="Password">

        <button type="submit" class="user-signup">
            CREATE ACCOUNT
        </button>
    </form>

    <p>Already have an account
        <a href="/login">Login</a>
    </p>
</section>



<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>