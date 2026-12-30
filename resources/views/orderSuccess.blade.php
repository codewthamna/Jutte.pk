<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Order Confirm . Jutte</title>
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

            

         <section class="order-success">

                 <h1>✓</h1>
                 <h2>ORDER PLACED SUCCESSFULLY!</h2>

                 <p>Thank you for shopping with Jutte.</p>

                 <h3>Order Details</h3>

                 <p>Order Number: {{ $order->id }}</p>
                 <p>Customer: {{ $order->customer_name }}</p>
                 <p>Phone: {{ $order->phone }}</p>
                 <p>Address: {{ $order->address }}</p>


                 <h3>Items Ordered</h3>

@foreach($order->items as $item)

                   <p>
                       {{ $item->product->name }}
                       — Size: {{ $item->size }}
                       — Quantity: {{ $item->quantity }}
                       — Rs. {{ number_format($item->price) }}
                   </p>

@endforeach

                 <h3>Total: Rs. {{ number_format($order->total) }}</h3>

                 <a href="/">Continue Shopping</a>

            </section>

        <script src="{{ asset('js/script.js') }}"></script>
    
</body>
</html>