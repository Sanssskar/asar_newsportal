<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class,'home'])->name('home');
Route::get('/category/{slug}', [PageController::class,'category'])->name('category');

// SanskarShrestha
// sanskarShrestha
// sanskar-shrestha
// sanskar_shrestha
