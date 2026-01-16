<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SignupController;
use Doctrine\DBAL\Schema\View;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "Beggining of project";
});


Route::get('/signup',[SignupController::class,"show"]);
Route::post('/signup',[SignupController::class,"register"]);

Route::get("/login",[LoginController::class,"show"]);
Route::post("/login",[LoginController::class,"login"]);

Route::post("/logout",[LoginController::class,"logout"]);

Route::get("/profile",function(){
    return view("profile");
});

Route::get("/dashboard",function(){
    return view("dashboard");
})->middleware('auth');