<?php

namespace App\Http\Controllers\shopsmart;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use  App\Models\User;
use App\Models\Product;



class AdminPanelController extends Controller
{
    //admin_dashboard
 public function admin_dashboard()
    {
        return view("admin_dashboard.dashboard");
    }


    //admin_user
    public function admin_users()
    {
            $users= User::all();
        return view("admin_dashboard.allusers",["users"=>$users]);
    }

      public function seeproduct()
     {
        //
          $products = Product::all();
        return view("admin_dashboard.seeproduct",["products"=>$products]);

    }
}


