<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController; 


Route::get('/productos', [PostController::class, 'index'])->name('productos.index');

Route::get('/productos/crear', [PostController::class, 'create'])->name('productos.create');

Route::post('/productos', [PostController::class, 'store'])->name('productos.store');



