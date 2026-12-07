<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('welcome');
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/create/articles', [ArticleController::class, 'create'])->name('create.articles')->middleware('auth');
Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/categories/{category}', [ArticleController::class, 'byCategory'])->name('articles.byCategory');
