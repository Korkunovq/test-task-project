<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskUpdateRequest extends FormRequest
{
	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			'title' => ['sometimes','required','string','max:255'],
			'description' => ['sometimes','nullable','string'],
			'status' => ['sometimes','required','in:planned,in_progress,done'],
			'completion_date' => ['sometimes','nullable','date'],
			'user_id' => ['sometimes','nullable','exists:users,id'],
			'attachment' => ['sometimes','nullable','file','max:10240'],
		];
	}
}




