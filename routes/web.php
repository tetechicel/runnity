<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminProfileController;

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
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [AdminProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');

    // communities
    Route::get('/communities', [CommunityController::class, 'index'])
        ->name('communities');
    Route::get('/communities/{community}', [CommunityController::class, 'show'])
        ->name('communities.show');
    Route::post('/communities', [CommunityController::class, 'store'])
        ->name('communities.store');
    Route::put('/communities/{community}', [CommunityController::class, 'update'])
        ->name('communities.update');
    Route::delete('/communities/{community}', [CommunityController::class, 'destroy'])
        ->name('communities.destroy');



    // EVENTS
    Route::get('/events', [EventController::class, 'index'])->name('events');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');

    // REGISTRATIONS
    Route::get('/registrations', [AdminDashboardController::class, 'registrations'])->name('registrations');

});

