<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskFilterRequest extends FormRequest
{
	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			'status' => ['nullable','in:planned,in_progress,done'],
			'user_id' => ['nullable','integer','exists:users,id'],
			'completion_date' => ['nullable','date'],
		];
	}
}




