<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

route::middleware("guest")->group(function(){
    route::get("/login",[logincontroller::class,'login_form'])->name("login.form");
    route::post("/login",[logincontroller::class,'authenticate'])->name("login.attempt");
    });
    
    route::middleware("auth")->group(function(){
        route::get("/dashboard",[logincontroller::class,'dashboard'])->name("dashboard");
        route::post("/logout",[logincontroller::class,'logout'])->name("logout");
        
        route::get("/produk",[productcontroller::class,'index'])->name("produk.index");
        route::get("/produk/create",[productcontroller::class,'create'])->name("produk.create");
        route::post("/produk/store",[productcontroller::class,'store'])->name("produk.store");
        

});