<?php

use App\Http\Controllers\Auth\SignupController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "Beggining of project";
});


Route::get('/signup',[SignupController::class,"show"]);
Route::post('/signup',[SignupController::class,"register"]);

Route::get("/login",)

Route::get("/dashboard",function(){
    return view("dashboard");
})->middleware('auth');