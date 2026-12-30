<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Models\Product;
use App\Models\CartItem;
use App\Http\Controllers\AuthController;

Route::get('/', [ProductController::class, 'home']);

Route::get('/allShoes', [ProductController::class, 'index']);

//ultimate nav bar search
Route::get('/search-products', [ProductController::class, 'search']);

//This tells Laravel to send the shoe's ID to a controller method called show.
Route::get('/productDetails/{id}', [ProductController::class, 'show']);



Route::get('/login', function () {
    return view('login');
});

Route::get('/signup', function() {
    return view('signup');
});
Route::get('/cart', function() {
    return view('cart');
});

Route::get('/sales', function() {
    return view('sales');
});

//add to cart button and cart page
Route::get('/cart', [CartController::class, 'index']);//Display the cart

Route::post('/add-to-cart', [CartController::class, 'store'])
    ->middleware('auth'); //Save a cart item  if no logged in then
    //Laravel blocks the request and redirects them to login.

//dlt item in cart
Route::delete('/cart/{id}', [CartController::class, 'destroy']);

// buy now cart

Route::post('/buy-now', [CartController::class, 'buyNow'])
    ->middleware('auth');//This ensures guests cannot bypass login by submitting the Buy Now request directly

//order succes details
Route::get('/checkout', function () {

    $cartItems = CartItem::with('product')->get();//Laravel fetches all cart items from the database

    if ($cartItems->isEmpty()) {
        return redirect('/cart');
    }

    return view('checkout');
})->middleware('auth');

//buy now route
Route::get('/buy-now/checkout', function () {

    $buyNow = session('buy_now');

    if (!$buyNow) {
        return redirect('/');
    }

    $product = Product::findOrFail($buyNow['product_id']);

    return view('checkout', compact('buyNow', 'product'));
})->middleware('auth');



Route::post('/place-order', [CartController::class, 'placeOrder']) ->middleware('auth');

//buyNowPlaceOrder() gets only that selected product from the session, not the cart.
Route::post('/place-buy-now-order', [CartController::class, 'buyNowPlaceOrder']) ->middleware('auth');

//sucess msg
Route::get('/order-success/{id}', [CartController::class, 'success'])->middleware('auth');


//sign up 
Route::get('/signup', function () {
    return view('signup');   //display signup page
});

Route::post('/signup', [AuthController::class, 'signup']); // the vals to authcontrol via post req


//login
Route::post('/login', [AuthController::class, 'login']); //checks the credentials

Route::get('/login', function () { //displays the login page.
    return view('login');
});


//logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth');