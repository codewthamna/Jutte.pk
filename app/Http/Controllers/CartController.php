<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function store(Request $request)
    {
       
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity' => 'required|integer|min:1',
        'size' => 'required|in:39,40,41,42',
    ]);

    $product = Product::findOrFail($request->product_id);

    if ($request->quantity > $product->stock) {
        return back()->with('error', 'Not enough stock available.');
    }

    CartItem::create([
        'product_id' => $product->id,
        'quantity' => $request->quantity,
        'size' => $request->size,
    ]);

    return redirect('/cart');
   }


     public function index()
{
    $cartItems = CartItem::with('product')->get();

    $subtotal = 0;
    $discount = 0;

    foreach ($cartItems as $item) {

        $price = $item->product->sale_price ?? $item->product->price;

        $subtotal += $price * $item->quantity;

        if ($item->product->sale_price) {
            $discount += ($item->product->price - $item->product->sale_price) * $item->quantity;
        }
    }

    $deliveryFee = $cartItems->isEmpty() ? 0 : 200;

    $total = $subtotal + $deliveryFee;

    return view('cart', compact(
        'cartItems',
        'subtotal',
        'discount',
        'deliveryFee',
        'total'
    ));
 }

 //dlt cart item
 public function destroy($id)
{
    $cartItem = CartItem::findOrFail($id);

    $cartItem->delete();

    return redirect('/cart');
}


//order submission

public function placeOrder(Request $request)
{
    // Validate customer details
    $request->validate([
        'customer_name' => 'required|string|max:255',
        'phone' => 'required|string|max:30',
        'address' => 'required|string',
    ]);

    // Get cart products
    $cartItems = CartItem::with('product')->get();

    if ($cartItems->isEmpty()) {
        return redirect('/cart')->with('error', 'Your cart is empty.');
    }

    // Check stock availability
    foreach ($cartItems as $item) {
        if (!$item->product || $item->quantity > $item->product->stock) {
            return redirect('/cart')->with('error', 'Not enough stock available.');
        }
    }

    // Save order and order items together
    $order = DB::transaction(function () use ($request, $cartItems) {

        $subtotal = 0;

        foreach ($cartItems as $item) {
            $price = $item->product->sale_price ?? $item->product->price;
            $subtotal += $price * $item->quantity;
        }

        $deliveryFee = 200;
        $total = $subtotal + $deliveryFee;

        // Create main order
        $order = Order::create([
            'customer_name' => $request->customer_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'subtotal' => $subtotal,
            'delivery_fee' => $deliveryFee,
            'total' => $total,
            'status' => 'pending',
        ]);

        // Save each shoe in order_items
        foreach ($cartItems as $item) {

            $price = $item->product->sale_price ?? $item->product->price;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'size' => $item->size,
                'price' => $price,
            ]);

            // Reduce available stock
            $item->product->decrement('stock', $item->quantity);
        }

        // Empty cart after successful order
        CartItem::query()->delete();

        return $order;
    });

    return redirect('/order-success/' . $order->id);
}


//sucess message
public function success($id)
{
    $order = Order::with('items.product')->findOrFail($id);

    return view('orderSuccess', compact('order'));
}





// buy now btn
//Stores selected product in session.
public function buyNow(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity' => 'required|integer|min:1',
        'size' => 'required|in:39,40,41,42',
    ]);

    $product = Product::findOrFail($request->product_id);//find the prod in db

    if ($request->quantity > $product->stock) {
        return back()->with('error', 'Not enough stock available.');// chk stock
    }
//buy now gets value from session
    session([
        'buy_now' => [
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'size' => $request->size,
        ]
    ]);

    return redirect('/buy-now/checkout');
}




//Saves order and reduces stock.
public function buyNowPlaceOrder(Request $request)
{
    $request->validate([
        'customer_name' => 'required|string|max:255',
        'phone' => 'required|string|max:30',
        'address' => 'required|string',
    ]);

    //Retrieve the selected product from the session
    $buyNow = session('buy_now');

    if (!$buyNow) {
        return redirect('/');
    }

    $product = Product::findOrFail($buyNow['product_id']);

    if ($buyNow['quantity'] > $product->stock) {
        return back()->with('error', 'Not enough stock available.');
    }

    $price = $product->sale_price ?? $product->price;

    $deliveryFee = 200;
    $subtotal = $price * $buyNow['quantity'];
    $total = $subtotal + $deliveryFee;

    $order = DB::transaction(function () use (
        $request, $buyNow, $product, $price, $deliveryFee, $subtotal, $total
    ) {

        $order = Order::create([
            'customer_name' => $request->customer_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'subtotal' => $subtotal,
            'delivery_fee' => $deliveryFee,
            'total' => $total,
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $buyNow['quantity'],
            'size' => $buyNow['size'],
            'price' => $price,
        ]);

        $product->decrement('stock', $buyNow['quantity']);

        return $order;
    });

    session()->forget('buy_now');

    return redirect('/order-success/' . $order->id);
}

 }
