<?php

namespace App\Http\Controllers;

use App\Models\Product;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $category = request('category');   //GET REQUEST

        //IF A CATEGORY WAS SELECTED
        if($category) {
            $category = ucfirst(strtolower($category));

            $products = Product::where('category', $category)->get();
             
             return view('allShoes', [
            'products' =>$products,
            'category' => $category
        ]);


        }

        //IF SHOP NOW WAS CLICKED, GELL ALL CATEGORIES
        $menProducts = Product::where('category', 'Men')->get();
        $womenProducts = Product::where('category', 'Women')->get();
        $kidsProducts = Product::where('category', 'Kids')->get();


        return view('allShoes', compact(
        'menProducts',
        'womenProducts',
        'kidsProducts'
          ));

    }

    //product-details
    public function show($id)  //method called "show" that receives the shoe ID.
    {
        $product = Product::findOrFail($id);  //searches your products table for that ID.
        return view('productDetails', compact('product'));  //sends the $product variable to my Blade page.
    }

//home page dynamic
    public function home()
{
    $menProducts = Product::where('category', 'Men')->take(6)->get();
    $womenProducts = Product::where('category', 'Women')->take(6)->get();
    $kidsProducts = Product::where('category', 'Kids')->take(6)->get();

    return view('home', compact(
        'menProducts',
        'womenProducts',
        'kidsProducts'
    ));
}


// navbar search bar
  public function search(Request $request)
{
    $query = $request->input('q');

    if (!$query) {
        return response()->json([]);
    }

    $products = Product::where('is_active', 1)
        ->where('name', 'LIKE', '%' . $query . '%')
        ->limit(8)
        ->get(['id', 'name', 'price', 'sale_price', 'image']);

    return response()->json($products);
}


}

