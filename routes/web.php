<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [MainController::class, 'index']);

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [MainController::class, 'dashboard'])->name('dashboard');

    // Obreiros
    Route::get('/obreiros', [MainController::class, 'obreiros'])->name('obreiros');
    Route::post('/obreiros/create-obreiro', [MainController::class, 'createObreiro'])->name('obreiros.create-obreiro');
    Route::get('/obreiros/{id}/edit', [MainController::class, 'editObreiro'])->name('obreiros.edit');
    Route::delete('/obreiros/{id}', [MainController::class, 'deleteObreiro'])->name('obreiros.delete');

    // Escalas
    Route::get('/escalas', [MainController::class, 'escalas'])->name('escalas');
    Route::get('/escalas/create-escala', [MainController::class, 'createEscala'])->name('escalas.create-escala');
});
