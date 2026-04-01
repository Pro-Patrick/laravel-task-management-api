<?php

use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;


// 5. Bonus: Daily Report 
Route::get('/tasks/report', [TaskController::class, 'report']);

// 3. Update Task Status 
Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus']);

// 1, 2, 4. Create, List, and Delete
Route::apiResource('tasks', TaskController::class);
