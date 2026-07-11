<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexTaskRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    public function index(IndexTaskRequest $request): JsonResponse
    {
        $data = TaskService::getInstance()
            ->withUser($request->user())
            ->list($request->validated());

        return $this->sendSuccessResponse([
            'data' => TaskResource::collection($data->items()),
            'pagination' => [
                'current_page' => $data->currentPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
                'last_page' => $data->lastPage(),
            ],
        ]);
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = TaskService::getInstance()->create($request->validated());

        return $this->sendSuccessResponse(new TaskResource($task), 201);
    }

    public function show(Task $task): JsonResponse
    {
        $data = TaskService::getInstance()->show($task);

        return $this->sendSuccessResponse(new TaskResource($data));
    }

    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $data = TaskService::getInstance()->update($task, $request->validated());

        return $this->sendSuccessResponse(new TaskResource($data));
    }

    public function destroy(Task $task): JsonResponse
    {
        TaskService::getInstance()->delete($task);

        return $this->sendNoContentResponse();
    }
}
