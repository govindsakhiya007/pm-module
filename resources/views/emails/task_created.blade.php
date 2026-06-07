<!DOCTYPE html>
<html>
<head>
    <title>Task Created</title>
</head>

<body>

<h2>New Task Created</h2>

<p>
A new task has been created.
</p>

<p>
<strong>Title:</strong>
{{ $task->task_name }}
</p>

<p>
<strong>Status:</strong>
{{ $task->status }}
</p>

<p>
<strong>Description:</strong>
{{ $task->description ?? 'N/A' }}
</p>

</body>

</html>