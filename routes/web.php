<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// HALAMAN PUBLIK
Route::get('/', function () {
    return view('public.landing');
})->name('home');

Route::view('/communities', 'public.communities')->name('communities');
Route::view('/events', 'public.events')->name('events');

// LOGIN & REGISTER 
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// LOGOUT (hanya yang sudah login)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// USER
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::view('/dashboard', 'user.dashboard')->name('user.dashboard');
    Route::view('/user/communities', 'user.communities')->name('user.communities');
    Route::view('/user/events', 'user.events')->name('user.events');
    Route::view('/user/training', 'user.training')->name('user.training');
    Route::view('/user/profile', 'user.profile')->name('user.profile');
    Route::view('/user/addTraining', 'user.addTraining')->name('user.addTraining');
    Route::post('/user/addTraining', [AuthController::class, 'addTraining'])->name('user.addTraining.post');
});

// ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
});