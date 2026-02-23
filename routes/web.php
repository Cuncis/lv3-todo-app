<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('todos.index'));

Route::resource('todos', TodoController::class);

Route::patch('/todos/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');
Route::patch('/todos/{todo}/restore', [TodoController::class, 'restore'])->name('todos.restore');
Route::get('/todos/{todo}/restore', fn() => redirect()->route('todos.index'));
Route::delete('/todos/{todo}/force', [TodoController::class, 'forceDelete'])->name('todos.forceDelete');