<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
   //how one category  relates to many products
     public function recipes(){
       return $this->hasMany(Product::class);
    }
}
