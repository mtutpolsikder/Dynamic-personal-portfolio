<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Frontend\AIChatbotController;

// ✅ ফ্রন্টেন্ড রুট (middleware শুধুমাত্র 'web', custom middleware নেই)
Route::group(['middleware' => ['web']], function () {
    Route::get('/', fn() => view('frontend.home'))->name('home');
    Route::post('/ai-chat', [AIChatbotController::class, 'chat'])->name('ai.chat');
    // ...other dynamic routes: blog, projects, services, etc.
});

// ✅ অ্যাডমিন রুট
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
        // More admin routes (content CRUD etc.) here
    });
});

// ✅ সাইটম্যাপ রুট
Route::get('/sitemap.xml', function() {
    $blogs = \App\Models\Blog::where('is_published', 1)->get();
    return response()->view('frontend.sitemap', compact('blogs'))->header('Content-Type', 'application/xml');
});