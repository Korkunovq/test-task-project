<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TaskSeeder extends Seeder
{
	public function run(): void
	{
		$user = User::first() ?? User::factory()->create();

		$tasks = [
			[
				'title' => 'Plan sprint backlog',
				'description' => 'Collect requirements and prioritize upcoming sprint tasks.',
				'status' => 'planned',
				'completion_date' => null,
			],
			[
				'title' => 'Implement authentication',
				'description' => 'Add token-based authentication to the API.',
				'status' => 'in_progress',
				'completion_date' => null,
			],
			[
				'title' => 'Write API documentation',
				'description' => 'Prepare API docs for the task management endpoints.',
				'status' => 'done',
				'completion_date' => Carbon::now()->subDay(),
			],
		];

		foreach ($tasks as $payload) {
			Task::updateOrCreate(
				['title' => $payload['title']],
				array_merge($payload, ['user_id' => $user->id])
			);
		}
	}
}




