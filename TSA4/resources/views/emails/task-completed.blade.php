<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Completed</title>
</head>
<body>
    <h2>Task Completed</h2>

    <p>A task has been marked as done in Tasks for Today.</p>

    <p><strong>Task:</strong> {{ $task->title }}</p>
    <p><strong>Description:</strong> {{ $task->description ?: 'No description provided.' }}</p>
    <p><strong>Status:</strong> {{ ucfirst($task->status) }}</p>
    <p><strong>Completed:</strong> {{ now()->format('F j, Y g:i A') }}</p>

    <p>This notification was generated automatically by the application.</p>
</body>
</html>
