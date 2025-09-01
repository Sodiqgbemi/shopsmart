<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\shopsmart\ProductController;
use App\Http\Controllers\shopsmart\ProfileController;
use App\Http\Controllers\shopsmart\AdminPanelController;


 Route::controller(ProductController::class)->group(function(){
            //homepage
            Route::get("/","homepage")->name("product.homepage");
                 Route::get("/product","index")->middleware("auth")->name("product.index");
                 Route::get("/product/create","create")->middleware("auth")->name("product.create");
                  Route::post("/product/create","store")->middleware("auth")->name("product.store");
                  Route::get("/product/{id}/detail","show")->name("product.show");
                     Route::get("/myproduct","myproduct")->middleware("auth")->name("myproduct");
              
});

    Route::middleware(['auth'])->group(function() {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});


Route::prefix("/admin")->controller(AdminPanelController::class)->middleware("auth","admin")->group(function(){

           Route::get("/dashboard","admin_dashboard")->name("admin.dashboard");
            Route::get("/users","admin_users")->name("admin.users");
             Route::get("/product","seeproduct")->name("product.seeproduct");

});




Route::get('/dashboard', function () {
    return view('user_dashboard.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';



Route::get('/index',function(){
            return view('shopsmart.index');

});