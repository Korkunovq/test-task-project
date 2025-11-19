<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskFilterRequest;
use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;
use App\Http\Resources\TaskResource;
use App\Services\TaskService;

class TaskController extends Controller
{
	public function __construct(private readonly TaskService $taskService)
	{
	}

	public function index(TaskFilterRequest $request)
	{
		$tasks = $this->taskService->getTasks($request->validated());

		return TaskResource::collection($tasks)->additional([
			'message' => 'Tasks retrieved successfully',
		]);
	}

	public function store(TaskStoreRequest $request)
	{
		$task = $this->taskService->createTask(
			$request->safe()->only(['title','description','status','completion_date','user_id']),
			$request->file('attachment')
		);

		return (new TaskResource($task))->additional([
			'message' => 'Task created successfully',
		])->response()->setStatusCode(201);
	}

	public function show(string $id)
	{
		$task = $this->taskService->getTask($id);
		if (!$task) {
			return response()->json(['message' => 'Task not found'], 404);
		}
		return (new TaskResource($task))->additional([
			'message' => 'Task retrieved successfully',
		]);
	}

	public function update(TaskUpdateRequest $request, string $id)
	{
		$task = $this->taskService->updateTask(
			$id,
			$request->safe()->only(['title','description','status','completion_date','user_id']),
			$request->file('attachment')
		);
		if (!$task) {
			return response()->json(['message' => 'Task not found'], 404);
		}

		return (new TaskResource($task))->additional([
			'message' => 'Task updated successfully',
		]);
	}

	public function destroy(string $id)
	{
		$deleted = $this->taskService->deleteTask($id);
		if (!$deleted) {
			return response()->json(['message' => 'Task not found'], 404);
		}
		return response()->json(['message' => 'Task deleted successfully'], 200);
	}
}


