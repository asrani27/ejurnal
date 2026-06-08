<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ManuscriptController as AdminManuscriptController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Author\DashboardController as AuthorDashboardController;
use App\Http\Controllers\Author\ManuscriptController as AuthorManuscriptController;
use App\Http\Controllers\Editor\DashboardController as EditorDashboardController;
use App\Http\Controllers\Editor\ReviewController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('role:1')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('manuscripts', AdminManuscriptController::class)->only(['index', 'show']);
        Route::patch('manuscripts/{manuscript}/status', [AdminManuscriptController::class, 'updateStatus'])->name('manuscripts.update-status');
        Route::resource('categories', CategoryController::class);
        Route::resource('users', AdminUserController::class);
    });

    // Author Routes
    Route::prefix('author')->name('author.')->middleware('role:2')->group(function () {
        Route::get('/dashboard', [AuthorDashboardController::class, 'index'])->name('dashboard');
        Route::resource('manuscripts', AuthorManuscriptController::class);
        Route::post('manuscripts/{manuscript}/submit', [AuthorManuscriptController::class, 'submit'])->name('manuscripts.submit');
    });

    // Editor Routes
    Route::prefix('editor')->name('editor.')->middleware('role:3')->group(function () {
        Route::get('/dashboard', [EditorDashboardController::class, 'index'])->name('dashboard');
        Route::resource('reviews', ReviewController::class)->only(['index', 'show']);
        Route::post('reviews/{manuscript}/store', [ReviewController::class, 'storeReview'])->name('reviews.store');
    });

    // Reviewer Routes
    Route::prefix('reviewer')->name('reviewer.')->middleware('role:4')->group(function () {
        Route::get('/dashboard', [EditorDashboardController::class, 'index'])->name('dashboard');
        Route::resource('reviews', ReviewController::class)->only(['index', 'show']);
        Route::post('reviews/{manuscript}/store', [ReviewController::class, 'storeReview'])->name('reviews.store');
    });
});
