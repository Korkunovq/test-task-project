<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		return [
			'id' => $this->id,
			'title' => $this->title,
			'description' => $this->description,
			'status' => $this->status,
			'completion_date' => optional($this->completion_date)?->toISOString(),
			'user' => $this->whenLoaded('user', fn () => [
				'id' => $this->user?->id,
				'name' => $this->user?->name,
				'email' => $this->user?->email,
			]),
		'attachment_url' => method_exists($this->resource, 'getFirstMediaUrl')
			? ($this->resource->getFirstMediaUrl('attachments') ?: null)
			: null,
			'created_at' => $this->created_at?->toISOString(),
			'updated_at' => $this->updated_at?->toISOString(),
		];
	}
}


