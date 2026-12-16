<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PainelController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ResetPasswordController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index'])->name('home');

Route::get('/api/post/{post}', [PostController::class, 'apiShow'])->name('api.post');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store')->middleware('throttle:login');

Route::get('/cadastro', [RegisterController::class, 'show'])->name('register');
Route::post('/cadastro', [RegisterController::class, 'store'])->name('register.store')->middleware('throttle:auth-forms');

Route::get('/esqueci-senha', [ForgotPasswordController::class, 'show'])->name('password.request');
Route::post('/esqueci-senha', [ForgotPasswordController::class, 'store'])->name('password.email')->middleware('throttle:auth-forms');
Route::get('/redefinir-senha/{token}', [ResetPasswordController::class, 'show'])->name('password.reset');
Route::post('/redefinir-senha', [ResetPasswordController::class, 'store'])->name('password.update')->middleware('throttle:auth-forms');

Route::middleware(['auth.check', 'account.status'])->group(function () {
    Route::get('/painel', [PainelController::class, 'index'])->name('painel');

    Route::middleware('check.role:admin')->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin');
        Route::get('/admin/usuarios/{user}/editar', [AdminController::class, 'edit'])->name('admin.users.edit');
        Route::put('/admin/usuarios/{user}', [AdminController::class, 'update'])->name('admin.users.update');
        Route::post('/admin/usuarios/{user}/status', [AdminController::class, 'toggleActive'])
            ->name('admin.users.toggle-active');
    });

    Route::get('/posts/novo', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');

    Route::post('/posts/{post}/comentarios', [CommentController::class, 'store'])->name('comments.store');

    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    Route::delete('/comentarios/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
Route::get('/posts/{post}/imagem', [PostController::class, 'image'])->name('posts.image');

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
