<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;

Route::get('/', [CustomerController::class, 'index'])->name('home');
Route::get('/features', [CustomerController::class, 'features'])->name('features');
Route::get('/services', [CustomerController::class, 'services'])->name('services');
Route::get('/about', [CustomerController::class, 'about'])->name('about');
Route::get('/plans', [CustomerController::class, 'plans'])->name('plans');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.post');

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Auth Routes
Route::middleware('auth')->group(function () {
    Route::get('/plans/{plan}/confirm', [CustomerController::class, 'confirmPurchase'])->name('plans.confirm')->where('plan', '[0-9]+');
    Route::post('/buy-plan', [CustomerController::class, 'buyPlan'])->name('plans.buy');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Customer Dashboard Routes
    Route::get('/dashboard', [\App\Http\Controllers\Customer\DashboardController::class, 'index'])->name('customer.dashboard');
    Route::get('/diet', [\App\Http\Controllers\Customer\DashboardController::class, 'diet'])->name('customer.diet');
    Route::post('/dashboard/profile', [\App\Http\Controllers\Customer\DashboardController::class, 'updateProfile'])->name('customer.profile.update');
});

// Admin Routes
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/contacts', [\App\Http\Controllers\AdminController::class, 'contacts'])->name('contacts');
    Route::post('/contacts/{contact}/read', [\App\Http\Controllers\AdminController::class, 'markContactAsRead'])->name('contacts.read');
    
    // User Management Routes
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    
    // Plan Management Routes
    Route::resource('plans', \App\Http\Controllers\Admin\PlanController::class);
    
    // Workout Program Management Routes
    Route::resource('workout-programs', \App\Http\Controllers\Admin\WorkoutProgramController::class);
    
    // Diet Plan Management Routes
    Route::resource('diet-plans', \App\Http\Controllers\Admin\DietPlanController::class);
});
