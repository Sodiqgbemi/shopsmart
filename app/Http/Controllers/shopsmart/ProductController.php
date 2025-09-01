<?php

namespace App\Http\Controllers\shopsmart;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
          $products = Product::all();
        return view("shopsmart.shop",["products"=>$products]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

          $categories=Category::all();
                
        return view("shopsmart.create_product",["cats"=>$categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

         $request->validate([
            "title" => "required",
            "desc" => "required",
             "amount" => "required",
            "category" => "required",
            "cover"  => "required|mimes:jpg, png, jpeg|max:6000 "
        ]);

        //upload file
        $cover = $request->file("cover");
        //generate a unique name
        $ext= $cover->getClientOriginalExtension();
        $filename = "product"."_".uniqid().".$ext";
        $path = $cover->storeAs('uploads',$filename,'public');
         $re = new Product;
         $re->title= $request->title;
         $re->description = $request->desc;
         $re->amount = $request->amount;
         $re->category_id = $request->category;
         $re->user_id = auth()->user()->id;
         $re->image = $filename;
         $re->save();

         //redirect with success
         $message = $re->title." Product added successfully";
         return redirect()->back()->with('success', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $product = Product::findOrFail($id);
       
        
          return view("shopsmart.product_detail",["product"=>$product]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

 public function homepage()
    {
        $products = Product::all();
        return view("shopsmart.index",["products"=>$products]);
      
    }

    
      public function  myproduct()
    {
            //a method that returns user own product
        return view("user_dashboard.myproduct");
    }


}
