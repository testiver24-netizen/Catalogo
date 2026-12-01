<?php

use App\Http\Controllers\AjusteController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;
 Route::view('/welcome', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('ajustes', AjusteController::class)
        ->only(['index','update']);
});
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('categorias', CategoriaController::class)
        ->only(['index', 'store', 'update', 'destroy']);
});
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('productos', ProductoController::class)
        ->only(['index','create', 'store','edit','show', 'update', 'destroy']);
});
Route::get('/productos-fotos',[ProductoController::class, 'listadoFotos'])->name('admin.productoFotos')->middleware('auth');
Route::get('productos-fotos/crear', [ProductoController::class, 'crearFotos'])
    ->name('productos.fotos.create')->middleware('auth');
Route::get('productos-fotos/crear', [ProductoController::class, 'crearFotos'])
    ->name('productos.fotos.create')->middleware('auth');
    // Guardar fotografías
Route::post('productos-fotos', [ProductoController::class, 'guardarFotos'])
    ->name('productos.fotos.store');
    // 

Route::get('/', [CatalogoController::class, 'index'])->name('catalogo');
Route::get('/producto/{producto}', [CatalogoController::class, 'show'])->name('producto.detalle');