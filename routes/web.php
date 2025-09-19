<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->middleware('auth')->name("home");

Route::get("/login", [LoginController::class, 'showLoginForm']);
Route::post("/login", [LoginController::class, 'login'])->name("login");
Route::post("/logout", [LoginController::class, 'logout'])->name("logout");

// google login
Route::get("/auth/google", [LoginController::class, 'googleAuthentication']);
Route::get("/auth/google/callback", [LoginController::class, 'googleCallback']);

//facebook login
Route::get("/auth/facebook", [LoginController::class, 'facebookAuthentication']);
Route::get("/auth/facebook/callback", [LoginController::class, 'facebookCallback']);

//github login
Route::get("/auth/github", [LoginController::class, 'githubAuthentication']);
Route::get("/auth/github/callback", [LoginController::class, 'githubCallback']);