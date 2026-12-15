<?php

use App\Enums\UserRole;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PainelController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'show'])->name('home');

Route::get('/api/post', [PostController::class, 'apiShow'])->name('api.post');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');

Route::middleware(['auth.check', 'account.status'])->group(function () {
    Route::get('/painel', [PainelController::class, 'index'])->name('painel');

    Route::get('/admin', [AdminController::class, 'index'])
        ->middleware('check.role:admin')
        ->name('admin');

    Route::post('/comentarios', [CommentController::class, 'store'])->name('comments.store');

    Route::delete('/comentarios/{comment}', [CommentController::class, 'destroy'])
        ->middleware('check.role:'.UserRole::Admin->value)
        ->name('comments.destroy');
});

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
