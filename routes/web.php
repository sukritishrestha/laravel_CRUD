<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperationController;

Route::get('/', [OperationController::class, 'index'])->name('operations.index');
Route::get('/operations/create', [OperationController::class, 'create'])->name('operations.create');
Route::post('/operations', [OperationController::class, 'store'])->name('operations.store');

Route::get('/operations/{id}', [OperationController::class, 'show'])->name('operations.show');
Route::get('/operations/{id}/edit', [OperationController::class, 'edit'])->name('operations.edit');
Route::put('/operations/{id}', [OperationController::class, 'update'])->name('operations.update');
