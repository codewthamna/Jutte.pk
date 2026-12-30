<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Cart . Jutte</title>
</head>
<body>
    <header class="top-nav">
            <div class="nav-left">
        
               <span class="brand"><a href="/"><i class="fa-solid fa-shoe-prints"></i> Jutte</a></span>
         
            </div>
          <nav class="nav-links">
        <a href="/">Home</a>
        <a href="/allShoes?category=men">Men</a>
        <a href="/allShoes?category=women">Women</a>
        <a href="/allShoes?category=kids">Kids</a>
        <a href="/sales"> Sale</a>
    </nav>

    <div class="nav-right">
        <a href="/login" class="icon-btn">
            <i class="fa-solid fa-user"></i>
        </a>
       <button class="icon-btn" aria-label="search" id="searchToggle">
                 <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        <a href="/cart" class="icon-btn">
            <i class="fa-solid fa-cart-shopping"></i>
        </a>
    </div>

 
    </header>
            <div class="nav-search" id="navSearch">
                <input type="search"  id="navSearchInput" placeholder="Search for shoes...">
                 <button><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>

        
      <section class="main-cart-title">
           <h1>Your Cart</h1>
           <div class="cart-search">
            <input type="search" id="cartSearchInput"  placeholder="search for products">
            <button class="icon-btn"  id="cartSearchBtn"  aria-label="Search">
               <i class="fa-solid fa-magnifying-glass"></i>
            </button>
           </div>
      </section>

<main class="cart-layout">


<section class="all-cart-items">

    @forelse($cartItems as $item)

        <div class="cart-item">

            <img src="{{ asset($item->product->image) }}"
                 alt="{{ $item->product->name }}">

            <div class="cart-item-info">

                <h3>{{ $item->product->name }}</h3>

                <p>
                    Rs. {{ number_format($item->product->sale_price ?? $item->product->price) }}
                </p>

                <h3>Quantity</h3>

                <div class="quantity-control">
                    <button>-</button>
                    <span>{{ $item->quantity }}</span>
                    <button>+</button>
                </div>

            </div>

               <form action="{{ url('/cart/' . $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete-btn">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                 </form>

        </div>

    @empty

        <p>Your cart is empty.</p>

    @endforelse

</section>


<section class="order-summary">

    <h2>Order Summary</h2>

    <div class="summary-row">
        <p>Subtotal</p>
        <span>Rs. {{ number_format($subtotal) }}</span>
    </div>

    <div class="summary-row">
        <p>Discount</p>
        <span>Rs. {{ number_format($discount) }}</span>
    </div>

    <div class="summary-row">
        <p>Delivery Fee</p>
        <span>Rs. {{ number_format($deliveryFee) }}</span>
    </div>

    <hr>

    <div class="summary-row total">
        <h2>Total</h2>
        <span>Rs. {{ number_format($total) }}</span>
    </div>

      @if($cartItems->count() > 0)
           <a href="/checkout">
               <button class="order-btn">Proceed to Checkout</button>
           </a>
    @else
         <button class="order-btn" disabled>
             Proceed to Checkout
         </button>
    @endif

</section>



 <script src="{{ asset('js/script.js') }}"></script>
   
</body>
</html>