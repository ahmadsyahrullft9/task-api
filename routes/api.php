<?php

use App\Http\Controllers\api\TaskController;

use Illuminate\Support\Facades\Route;

Route::prefix('/task')->group(function () {
    Route::get('', [TaskController::class, 'get_task']);
    Route::get('/{id}', [TaskController::class, 'detail_task']);
    Route::post('', [TaskController::class, 'store_task']);
    Route::put('', [TaskController::class, 'update_task']);
});
