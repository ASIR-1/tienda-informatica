<?php

use App\Http\Controllers\TiendaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TiendaController::class, 'inicio']);

// Artículos
Route::get('/articulos', [TiendaController::class, 'listado']);
Route::get('/articulos/filtrar', [TiendaController::class, 'filtrar']);
Route::get('/articulos/gestionar', [TiendaController::class, 'gestionar']);
Route::get('/articulos/crear', [TiendaController::class, 'crearArticulo']);
Route::post('/articulos', [TiendaController::class, 'guardarArticulo']);
Route::get('/articulos/{id}/editar', [TiendaController::class, 'editarArticulo']);
Route::put('/articulos/{id}', [TiendaController::class, 'actualizarArticulo']);
Route::delete('/articulos/{id}', [TiendaController::class, 'borrarArticulo']);

// Categorías
Route::get('/categorias', [TiendaController::class, 'categorias']);
Route::post('/categorias', [TiendaController::class, 'guardarCategoria']);
Route::delete('/categorias/{id}', [TiendaController::class, 'borrarCategoria']);
