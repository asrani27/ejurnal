<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EditorController as AdminEditorController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ManuscriptController as AdminManuscriptController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Author\DashboardController as AuthorDashboardController;
use App\Http\Controllers\Author\ManuscriptController as AuthorManuscriptController;
use App\Http\Controllers\Author\ProfileController as AuthorProfileController;
use App\Http\Controllers\Author\StatusController as AuthorStatusController;
use App\Http\Controllers\Editor\DashboardController as EditorDashboardController;
use App\Http\Controllers\Editor\ReviewController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('login');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('manuscripts', AdminManuscriptController::class)->only(['index', 'show']);
    Route::patch('manuscripts/{manuscript}/status', [AdminManuscriptController::class, 'updateStatus'])->name('manuscripts.update-status');
    Route::patch('manuscripts/{manuscript}/assign-editor', [AdminManuscriptController::class, 'assignEditor'])->name('manuscripts.assign-editor');
    Route::patch('manuscripts/{manuscript}/set-primary-editor', [AdminManuscriptController::class, 'setPrimaryEditor'])->name('manuscripts.set-primary-editor');
    Route::delete('manuscripts/{manuscript}/editors/{assignment}', [AdminManuscriptController::class, 'removeEditor'])->name('manuscripts.remove-editor');
    Route::resource('categories', CategoryController::class);
    Route::resource('users', AdminUserController::class)->only(['index', 'show', 'create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('editors', AdminEditorController::class);
    
    // Laporan (Reports)
    Route::get('/reports', [LaporanController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [LaporanController::class, 'export'])->name('reports.export');
    
    // Activity Logs
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/activity-logs/{activityLog}', [ActivityLogController::class, 'show'])->name('activity-logs.show');
    Route::delete('/activity-logs/{activityLog}', [ActivityLogController::class, 'destroy'])->name('activity-logs.destroy');
    Route::post('/activity-logs/clear-old', [ActivityLogController::class, 'clearOld'])->name('activity-logs.clear-old');
});

// Author Routes
Route::prefix('author')->name('author.')->middleware(['auth', 'role:Author'])->group(function () {
    Route::get('/dashboard', [AuthorDashboardController::class, 'index'])->name('dashboard');
    Route::resource('manuscripts', AuthorManuscriptController::class);
    Route::post('manuscripts/{manuscript}/submit', [AuthorManuscriptController::class, 'submit'])->name('manuscripts.submit');
    Route::post('manuscripts/{manuscript}/submit-revision', [AuthorManuscriptController::class, 'submitRevision'])->name('manuscripts.submit-revision');
    
    // Status
    Route::get('/status', [AuthorStatusController::class, 'index'])->name('status');
    
    // Profile
    Route::get('/profile', [AuthorProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [AuthorProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [AuthorProfileController::class, 'password'])->name('profile.password');
    Route::put('/profile/password', [AuthorProfileController::class, 'updatePassword'])->name('profile.password.update');
});

// Editor Routes
Route::prefix('editor')->name('editor.')->middleware(['auth', 'role:Editor'])->group(function () {
    Route::get('/dashboard', [EditorDashboardController::class, 'index'])->name('dashboard');

    // Jurnal Masuk
    Route::resource('journals', \App\Http\Controllers\Editor\JournalController::class)->only(['index', 'show']);
    Route::patch('journals/{manuscript}/status', [\App\Http\Controllers\Editor\JournalController::class, 'updateStatus'])->name('journals.update-status');
    
    // Review Actions
    Route::post('journals/{manuscript}/note', [\App\Http\Controllers\Editor\JournalController::class, 'storeNote'])->name('journals.note');
    Route::post('journals/{manuscript}/revision', [\App\Http\Controllers\Editor\JournalController::class, 'requestRevision'])->name('journals.revision');
    Route::post('journals/{manuscript}/approve', [\App\Http\Controllers\Editor\JournalController::class, 'approve'])->name('journals.approve');
    Route::post('journals/{manuscript}/reject', [\App\Http\Controllers\Editor\JournalController::class, 'reject'])->name('journals.reject');
    Route::post('journals/{manuscript}/publish', [\App\Http\Controllers\Editor\JournalController::class, 'publish'])->name('journals.publish');

    // Review
    Route::resource('reviews', ReviewController::class)->only(['index', 'show']);
    Route::post('reviews/{manuscript}/store', [ReviewController::class, 'storeReview'])->name('reviews.store');

    // Riwayat Review
    Route::get('/history', [\App\Http\Controllers\Editor\HistoryController::class, 'index'])->name('history');

    // Profile
    Route::get('/profile', [\App\Http\Controllers\Editor\ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [\App\Http\Controllers\Editor\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [\App\Http\Controllers\Editor\ProfileController::class, 'password'])->name('profile.password');
    Route::put('/profile/password', [\App\Http\Controllers\Editor\ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

