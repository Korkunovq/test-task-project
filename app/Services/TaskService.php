<?php

namespace App\Services;

use App\Mail\TaskCreatedMail;
use App\Models\Task;
use App\Repositories\TaskRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;

class TaskService
{
	public function __construct(private readonly TaskRepository $repository)
	{
	}

	public function getTasks(array $filters): Collection
	{
		return $this->repository->getWithFilters($filters);
	}

	public function createTask(array $data, ?UploadedFile $attachment = null): Task
	{
		$task = $this->repository->create($data);

		$this->syncAttachment($task, $attachment);
		$this->notifyAssignee($task);

		return $task->load('user');
	}

	public function getTask(int|string $id): ?Task
	{
		return $this->repository->findWithUser($id);
	}

	public function updateTask(int|string $id, array $data, ?UploadedFile $attachment = null): ?Task
	{
		$task = $this->repository->find($id);
		if (!$task) {
			return null;
		}

		$this->repository->update($task, $data);
		$this->syncAttachment($task, $attachment);

		return $task->load('user');
	}

	public function deleteTask(int|string $id): bool
	{
		$task = $this->repository->find($id);
		if (!$task) {
			return false;
		}

		$this->repository->delete($task);
		return true;
	}

	protected function syncAttachment(Task $task, ?UploadedFile $attachment = null): void
	{
		if (!$attachment || !method_exists($task, 'addMedia')) {
			return;
		}

		$task->clearMediaCollection('attachments');
		$task->addMedia($attachment)->toMediaCollection('attachments');
	}

	protected function notifyAssignee(Task $task): void
	{
		try {
			$recipient = $task->user?->email ?? config('mail.from.address');
			if ($recipient) {
				Mail::to($recipient)->send(new TaskCreatedMail($task));
			}
		} catch (\Throwable) {
			
		}
	}
}


