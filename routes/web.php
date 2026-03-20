<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VoteController;
use App\Models\Article;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
    ]);
})->name('home');


Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

Route::get('/dashboard', function () {
    $user = Auth::user();

    return Inertia::render('Dashboard', [
        'articles' => $user->articles()->latest()->get(),
        'stats' => [
            'count' => $user->articles()->count(),
            'karma' => $user->karma,
        ]
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/notifications/mark-all-as-read', function () {
        Auth::user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.markAllRead');
});




// Эти только залогиненным (создание)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

    Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::patch('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
});

// Эти роуты доступны всем (чтение)
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

Route::middleware(['auth', 'verified'])->group(function () {
    // ... твои роуты постов ...
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
});

Route::post('/articles/{article}/vote', [VoteController::class, 'vote'])->middleware('auth')->name('articles.vote');


Route::get('/u/{username}', [ProfileController::class, 'show'])->name('profile.public');

require __DIR__ . '/auth.php';
