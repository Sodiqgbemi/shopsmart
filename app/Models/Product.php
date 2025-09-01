<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
     //how 1 product relates with a user: 1:1 

    public function user(){
       return $this->belongsTo(User::class);
    }

    //how one product relates to category

     public function category(){
       return $this->belongsTo(Category::class);
    }

    
    
}
