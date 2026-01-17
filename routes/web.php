<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', fn() => view('dashboard'));

Route::get('/lista', [ProductController::class, 'showProducts'])->name('product.lista');

Route::get('/formulario', fn() => view('formulario'));

Route::post('/formularioproducto', [ProductController::class, 'storeProduct'])->name('post.formulario');

Route::get('/formularioproducto/{id}', [ProductController::class, 'producto'])->name('post.producto');

Route::get('/formularioproducto/editar/{id}', [ProductController::class, 'editar'])->name('post.editar');

Route::patch('/formularioproducto/{id}', [ProductController::class, 'update'])->name('post.patch');

Route::delete('/formularioproducto/{id}', [ProductController::class, 'destroy'])->name('post.destroy');
