<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Task Manager</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
</head>

<body>

<div class="container">

    <h1>Task Manager</h1>

    <form method="GET" class="top-bar">
        <select name="project_id" onchange="this.form.submit()">
            <option value="">All Projects</option>
            @foreach($projects as $project)
                <option value="{{ $project->id }}" @selected($projectId == $project->id)>
                    {{ $project->name }}
                </option>
            @endforeach
        </select>
    </form>

    <form method="POST" action="/tasks">
        @csrf
        <input name="name" placeholder="Task name" required>

        <select name="project_id">
            @foreach($projects as $project)
                <option value="{{ $project->id }}">
                    {{ $project->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Add Task</button>
    </form>

    <ul id="task-list">
        @foreach($tasks as $task)
            <li data-id="{{ $task->id }}">
                <span>{{ $task->name }}</span>
                <span class="priority">#{{ $task->priority }}</span>
            </li>
        @endforeach
    </ul>

</div>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>