<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Task extends Model implements HasMedia
{
	use HasFactory, InteractsWithMedia;

	protected $fillable = [
		'title',
		'description',
		'status',
		'completion_date',
		'user_id',
	];

	protected $casts = [
		'completion_date' => 'datetime',
	];

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class, 'user_id');
	}

	public function registerMediaCollections(): void
	{
		$this->addMediaCollection('attachments')
			->useDisk('public')
			->singleFile();
	}
}


