<?php

//use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\Register;



// Route::get('/', function () {
//     return view('home');
// })->name('home');

// Route::post('/register', [UserController::class, 'register']);
// // Route::get('/register', [UserController::class, 'showRegisterForm']);

// Route::post('/logout', [UserController::class, 'logout']);

// Route::post('/login', [UserController::class, 'login']);

Route::view('/register', 'auth.register')
    ->middleware('guest')
    ->name('register');
 
Route::post('/register', Register::class)
    ->middleware('guest');

Route::get('/register', function () {
    return view('register');
});