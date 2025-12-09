<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// Rota principal - redireciona para tasks
Route::get('/', function () {
    return view('welcome');
});

// Rotas para Tasks
Route::prefix('tasks')->group(function () {
    
    Route::get('/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/{id}', [TaskController::class, 'show'])->name('tasks.show');
    Route::get('/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/{id}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::post('/{id}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
    Route::get('/', [TaskController::class, 'index'])->name('tasks.index');
});


// Rotas de API (opcional)
Route::prefix('api')->group(function () {
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks', [TaskController::class, 'store']);
    Route::get('/tasks/{id}', [TaskController::class, 'show']);
    Route::put('/tasks/{id}', [TaskController::class, 'update']);
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);
});