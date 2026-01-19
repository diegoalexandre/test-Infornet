<?php

use App\Http\Controllers\TaskController;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Route;

Route::middleware([SubstituteBindings::class])->group(function (): void {
    Route::apiResource('tasks', TaskController::class)->only([
        'index',
        'store',
        'show',
        'update',
        'destroy',
    ]);

    Route::patch('tasks/{task}/toggle', [TaskController::class, 'toggleCompletion'])
        ->name('tasks.toggle');
});
