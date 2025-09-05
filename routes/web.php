<?php

use Illuminate\Support\Facades\Route;
// Index Route
Route::get('/', function () {
    return view('index');
})->name('index');



// About Route
Route::get('/about', function () {
    return view('about');
})->name('about'); 


// Shop Route
Route::get('/shop', function () {
    return view('shop');
})->name('shop'); 

// Shop-single Route
Route::get('/product', function () {
    return view('shop-single');
})->name('product'); 



// Contact Route
Route::get('/contact', function () {
    return view('contact');
})->name('contact'); 