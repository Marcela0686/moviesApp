<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;

Route::get('/movies', [MovieController::class, 'index']); // GET todos
Route::get('/movies/{id}', [MovieController::class, 'show']); // GET por ID
Route::post('/movies', [MovieController::class, 'store']); // POST crear
Route::put('/movies/{id}', [MovieController::class, 'update']); // PUT modificar
Route::delete('/movies/{id}', [MovieController::class, 'destroy']); // DELETE eliminar