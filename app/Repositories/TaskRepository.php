<?php

namespace App\Repositories;

use App\Models\Task;
use Illuminate\Support\Collection;

class TaskRepository
{
	public function getWithFilters(array $filters): Collection
	{
		$query = Task::query()->with('user');

		if (!empty($filters['status'])) {
			$query->where('status', $filters['status']);
		}

		if (!empty($filters['user_id'])) {
			$query->where('user_id', $filters['user_id']);
		}

		if (!empty($filters['completion_date'])) {
			$query->whereDate('completion_date', '=', $filters['completion_date']);
		}

		return $query->orderByDesc('id')->get();
	}

	public function create(array $data): Task
	{
		return Task::create($data);
	}

	public function findWithUser(int|string $id): ?Task
	{
		return Task::with('user')->find($id);
	}

	public function find(int|string $id): ?Task
	{
		return Task::find($id);
	}

	public function update(Task $task, array $data): Task
	{
		$task->fill($data);
		$task->save();

		return $task;
	}

	public function delete(Task $task): void
	{
		$task->delete();
	}
}


