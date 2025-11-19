<!DOCTYPE html>
<html>
	<body>
		<h2>New Task Created</h2>
		<p>Title: {{ $task->title }}</p>
		@if($task->description)
			<p>Description: {{ $task->description }}</p>
		@endif
		<p>Status: {{ $task->status }}</p>
		@if($task->completion_date)
			<p>completion: {{ $task->completion_date->toDateTimeString() }}</p>
		@endif
	</body>
	</html>


