<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// name route
// Route::view("user/home" , "home")->name("hm");

// Group Route
Route::prefix('student')->group(function () {
Route::view('/home' , "home");
Route::get("/show" , "student");
Route::get("/add" , "add");
});
