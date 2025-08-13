<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/', function () {
    return view('welcome');
});

// Custom Routes 
//AuthController Routes 
Route::get("/register-page",[AuthController::class, "registerPage"]);
Route::get("/login-page",[AuthController::class, "loginPage"]); 

//AuthController Routes with POST method
Route::post("/register",[AuthController::class, "register"]);
Route::post("/login",[AuthController::class, "login"]);

//Check cookie using middleware 
Route::middleware("user-cookie")->group(function () {
    //DashboardController Routes 
    Route::get("/dashboard",[DashboardController::class, "dashboard"]); 
    Route::get("/logout",[AuthController::class, "logout"]); //Logout route
});
