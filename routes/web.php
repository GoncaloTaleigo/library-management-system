<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SignupController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\ProfileController;
use Doctrine\DBAL\Schema\View;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "Beggining of project";
});


Route::get('/signup',[SignupController::class,"show"]);
Route::post('/signup',[SignupController::class,"register"]);

Route::get("/login",[LoginController::class,"show"])->name("login");
Route::post("/login",[LoginController::class,"login"]);

Route::post("/logout",[LoginController::class,"logout"]);

Route::get("/profile",[ProfileController::class,"show"])->name("profile");
Route::post("/profile",[ProfileController::class,""]);

Route::post("/update",[ProfileController::class,"update"]);

Route::get("/issuedBooks",[BooksController::class,"show"])->name("issuedBooks");


Route::get("/dashboard",function(){
    return view("dashboard");
})->middleware('auth')->name("dashboard");