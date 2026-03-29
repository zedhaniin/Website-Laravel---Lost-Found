<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserItemController;
use App\Http\Controllers\AdminItemController;

Route::get('/', function () {
    $recentItems = \App\Models\Item::with(['category', 'user'])
        ->latest()
        ->take(6)
        ->get();
    return view('welcome', compact('recentItems'));
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Google OAuth Routes
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);

// User Routes
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [UserItemController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/feed', [UserItemController::class, 'feed'])->name('user.feed');
    Route::get('/items', [UserItemController::class, 'myItems'])->name('user.items.index');
    Route::get('/items/create', [UserItemController::class, 'create'])->name('user.items.create');
    Route::post('/items', [UserItemController::class, 'store'])->name('user.items.store');
    Route::get('/items/{item}', [UserItemController::class, 'show'])->name('user.items.show');
    Route::post('/items/{item}/claim', [UserItemController::class, 'claim'])->name('user.items.claim');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminItemController::class, 'index'])->name('admin.dashboard');
    Route::patch('/admin/items/{item}', [AdminItemController::class, 'updateStatus'])->name('admin.items.update');
    Route::post('/admin/claims/{claim}/approve', [AdminItemController::class, 'approveClaim'])->name('admin.claims.approve');
    Route::post('/admin/claims/{claim}/reject', [AdminItemController::class, 'rejectClaim'])->name('admin.claims.reject');
    Route::delete('/admin/items/{item}', [AdminItemController::class, 'destroy'])->name('admin.items.destroy');
});
