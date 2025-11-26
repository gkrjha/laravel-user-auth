<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\API\Auth\RegisterController;
use App\Http\Controllers\API\Auth\LoginController;
use App\Http\Controllers\API\UserController;

Route::get('/', function () {
    return view('welcome');
});




// Route::post('register', [RegisterController::class, 'register']);
// Route::post('login', [LoginController::class, 'login']);

// Route::middleware('auth:sanctum')->group(function () {
//     Route::get('user', [UserController::class, 'me']);
//     Route::post('logout', [LoginController::class, 'logout']);
// });