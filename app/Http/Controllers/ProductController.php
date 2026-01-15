<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    //Store value endpoint
    public function store(Request $request){
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric'
        ]);
        Product::create($request->all());
        return redirect('/products');
    }
    public function test() {
        $products = Product::all();
        return view('edit', compact('products'));
    }
    public function delete($id) {
        Product::destroy($id);
        return redirect('/products');
    }
}
