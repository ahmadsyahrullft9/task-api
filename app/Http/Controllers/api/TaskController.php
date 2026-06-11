<?php

namespace App\Http\Controllers\api;

use App\Classes\ApiResponseClass;
use App\Http\Controllers\Controller;

use App\Http\Requests\StoreTask;
use App\Http\Requests\UpdateTask;

use App\Http\Resources\PagingResource;
use App\Models\Task;

use Fig\Http\Message\StatusCodeInterface;
use Illuminate\Http\Request;

class TaskController extends Controller {

    public function get_task(Request $request) {
        $per_page = $request->input('per_page', 10);        
        $tasks = Task::simplePaginate($per_page);
        if ($tasks->isEmpty()) {
            return ApiResponseClass::sendError(
                message: 'task list not found',
                code: StatusCodeInterface::STATUS_NOT_FOUND,
            );
        }
        return ApiResponseClass::sendResponse(
            result: new PagingResource($tasks),
            message: 'fetch task list successfully'
        );
    }

    public function detail_task(Request $request, int $id) {
        $task = Task::find($id);
        if (!$task) {
            return ApiResponseClass::sendError(
                message: 'task detail not found',
                code: StatusCodeInterface::STATUS_NOT_FOUND,
            );
        }
        return ApiResponseClass::sendResponse(
            result: $task,
            message: 'fetch task detail successfully'
        );
    }

    public function store_task(StoreTask $request) {
        $storeData = $request->validated();
        $task = Task::create($storeData);
        if (!$task) {
            return ApiResponseClass::sendError(
                message: 'failed to store task',
                code: StatusCodeInterface::STATUS_NOT_ACCEPTABLE,
            );
        }
        return ApiResponseClass::sendResponse(
            result: $task,
            message: 'success to store task',
            code:StatusCodeInterface::STATUS_CREATED
        );
    }

    public function update_task(UpdateTask $request) {
        $updateData = $request->validated();
        $task = Task::find($updateData['id']);
        if (!$task) {
            return ApiResponseClass::sendError(
                message: 'task detail not found',
                code: StatusCodeInterface::STATUS_NOT_FOUND,
            );
        }
        $task->update($updateData);
        return ApiResponseClass::sendResponse(
            result: $task,
            message: 'success to update task',
            code:StatusCodeInterface::STATUS_ACCEPTED
        );
    }
}
