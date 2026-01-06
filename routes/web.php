<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PdamController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [PdamController::class, 'dashboard'])->name('dashboard');

Route::get('/database', [PdamController::class, 'index'])->name('database');
Route::post('/database/store', [PdamController::class, 'store'])->name('pdams.store');
Route::delete('/database/{id}', [PdamController::class, 'destroy'])->name('pdams.destroy');
Route::get('/pdams/{id}', [PdamController::class, 'show'])->name('pdams.show');

Route::get('/pdams/{id}/edit', [PdamController::class, 'edit'])->name('pdams.edit');
Route::put('/pdams/{id}', [PdamController::class, 'update'])->name('pdams.update');