<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\product;

class ProductController extends Controller
{
    public function index(){
        $products = product::all();

        return view('product.index',compact('products'));

    }

    public function create(){
        return view('product.create');
    }

    public function store(Request $request){
        product::create([
            'name' => $request->name,
            'price' => $request->price,
            'desc' => $request->desc,
            'image' => $request->image,
        ]);

        return redirect() ->route('product.index');
    }
}
