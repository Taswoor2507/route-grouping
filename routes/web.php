<?php

use App\Http\Controllers\RouteGrouping;
use App\Http\Controllers\StudentController;
use App\Http\Middleware\AgeCheck;
use App\Http\Middleware\CountryCheck;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return view('welcome');
});


Route::view("/welcome" , "welcome")->middleware("CheckAuth");
Route::view("/home-web" , "welcome")->middleware(AgeCheck::class);
// route grouping 
// Route::prefix("/user")->group(function(){
//     Route::get("/get-user" , [RouteGrouping::class , 'getUser']);
//     Route::get("/update-user" , [RouteGrouping::class , "updateUser"]);
//     ROute::get("/delete-user" ,  [RouteGrouping::class ,  "deleteUser"]);
// });


//controller route grouping 

// Route::controller(RouteGrouping::class)->group(function(){
    // Route::get("/get-user" , 'getUser')->middleware(CountryCheck::class);
// });

// Middlewares in laravel
// types of middlewares
// global middleware 
// route middleware
// group middleware


Route::middleware("CheckAuth")->group(function(){
Route::get("get-user" ,  [RouteGrouping::class, "getUser"]);
});



Route::get("/students" ,  [StudentController::class , "getAll"]);






