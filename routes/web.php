<?php

use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('categorias', CategoriaController::class)
        ->only(['index', 'store', 'update', 'destroy']);
});
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('productos', ProductoController::class)
        ->only(['index','create', 'store','edit','show', 'update', 'destroy']);
});
Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo');