<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminNewsController;

// Public Routes
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// News Routes
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

// Image upload routes (you may want to add authentication middleware)
Route::prefix('api/images')->group(function () {
    Route::post('/upload', [ImageController::class, 'upload'])->name('images.upload');
    Route::post('/upload-multiple', [ImageController::class, 'uploadMultiple'])->name('images.upload-multiple');
    Route::delete('/delete', [ImageController::class, 'delete'])->name('images.delete');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Redirect /admin to login
    Route::get('/', function () {
        return redirect()->route('admin.login');
    });
    
    // Auth Routes
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Protected Admin Routes
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');
        
        // News Management
        Route::resource('news', AdminNewsController::class);
    });
});
