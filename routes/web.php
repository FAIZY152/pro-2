<?php

use App\Http\Controllers\UserStudent;
use App\Http\Controllers\StudentController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// name route
Route::view("user/home" , "home")->name("hm");

// Group Route
// Route::prefix('student')->group(function () {
// Route::view('/student' , "student");
// Route::get("/show" , [UserStudent::class , "show"] );
// Route::get("/add" , [UserStudent::class, "add"]); 
// });

// Group Controller
Route::controller(UserStudent::class)->group(function(){
Route::view('/student' , "student");
Route::get("/show" , "show" );
Route::get("/add" ,  "add"); 
});

Route::resource('user', StudentController::class);



