<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function getProduct(){
        $product = Product::all();
        return apiResponse($product, 200, 'Product Data Retrieved Successfully');
    }
    public function getProductById($id){
        $product = Product::with('user')->findOrFail($id);
        return apiResponse($product, 200, 'Product Data Retrieved Successfully');
    }
    public function addProduct(Request $request){
        $data = $request->validate([
            'pro_name' => 'required',
            'description' => 'nullable'
            
        ]);
        $product['user_id'] = $request->user()->id;
        if($request->hasFile('image')){
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $fileName);
            $product['image'] = url('images/' . $fileName);
        }
        $product = Product::create($data);
        return apiResponse($product, 200, 'Product Added Successfully');
    }
    
}
