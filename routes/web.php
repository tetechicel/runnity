<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\TrainingScheduleController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\PublicController;


// HALAMAN PUBLIK
Route::get('/', [PublicController::class, 'landing'])->name('home');

// LOGIN & REGISTER 
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// LOGOUT (hanya yang sudah login)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// USER
Route::middleware(['auth', 'role:user'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    // Profile
    Route::get('/profile', [UserProfileController::class, 'show'])
        ->name('user.profile');

    Route::put('/profile', [UserProfileController::class, 'update'])
        ->name('user.profile.update');

    Route::put('/profile/password', [UserProfileController::class, 'updatePassword'])
        ->name('user.profile.password');

    // Communities
    Route::get('/user/communities', [CommunityController::class, 'userIndex'])
        ->name('user.communities');

    Route::get('/user/communities/{community}', [CommunityController::class, 'userShow'])
    ->name('user.communities.show');

    // Events
    Route::get('/user/event', [EventController::class, 'userIndex'])
        ->name('user.events');
         
    Route::get('/user/event/{event}', [EventController::class, 'userShow'])
    ->name('user.events.show');

    // Training
    Route::get('/user/training', [TrainingScheduleController::class, 'index'])
        ->name('user.training');
    Route::get('/user/training/add', [TrainingScheduleController::class, 'create'])
        ->name('user.add.training');
    Route::post('/user/training', [TrainingScheduleController::class, 'store'])
        ->name('user.training.store');
    Route::post('/training/{id}/complete', [TrainingScheduleController::class, 'complete'])
        ->name('user.training.complete');
    Route::delete('/training/{id}', [TrainingScheduleController::class, 'destroy'])
        ->name('user.training.destroy');

    // Rating
    Route::get('/user/rating', [RatingController::class, 'index'])
        ->name('user.rating');

    Route::post('/user/rating', [RatingController::class, 'store'])
        ->name('user.rating.store');

    Route::get('/user/rating/submitted', [RatingController::class, 'submitted'])
        ->name('user.rating.submitted');

    // Halaman form registrasi
    Route::get('/user/event/{event}/register', [EventController::class, 'registration'])
        ->name('user.events.registration');
    Route::post('/user/event/{event}/register', [EventController::class, 'register'])
        ->name('user.events.register');
    Route::get('/user/event-registration/{registration}/notice', [EventController::class, 'notice'])
    ->name('user.events.notice');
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
    Route::get('/events', [EventController::class, 'index'])
        ->name('events');
    Route::post('/events', [EventController::class, 'store'])
        ->name('events.store');
    Route::put('/events/{event}', [EventController::class, 'update'])
        ->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])
        ->name('events.destroy');
    Route::get('/events/{event}', [EventController::class, 'show'])
        ->name('events.show');

    // REGISTRATIONS
    Route::get('/registrations', [AdminDashboardController::class, 'registrations'])->name('registrations');
    Route::post('/registrations/approve-pending', [AdminDashboardController::class, 'approvePendingRegistrations'])->name('registrations.approve-pending');
    Route::post('/registrations/{registration}/approve', [AdminDashboardController::class, 'approveRegistration'])->name('registrations.approve');
    Route::post('/registrations/{registration}/reject', [AdminDashboardController::class, 'rejectRegistration'])->name('registrations.reject');
});

