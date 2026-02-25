<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/todo-app', [TaskController::class, 'index']);
Route::post('/add', [TaskController::class, 'store']);
Route::post('/done/{id}', [TaskController::class,'update']);
Route::get('/delete/{id}', [TaskController::class, 'delete']);
Route::get('/edit/{id}', [TaskController::class, 'edit']);
Route::post('/update/{id}', [TaskController::class, 'updateTitle']);
