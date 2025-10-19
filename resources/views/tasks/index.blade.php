<div>
    <!-- Let all your things have their places; let each part of your business have its time. - Benjamin Franklin -->
</div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Todo App</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 50px auto; }
        h1 { text-align: center; }
        .task-list { list-style: none; padding: 0; }
        .task-item { padding: 10px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
        .completed { text-decoration: line-through; color: #888; }
        form { display: inline; }
    </style>
</head>
<body>

    <h1>My Todo List</h1>

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <input type="text" name="name" placeholder="What needs to be done?" required style="width: 70%; padding: 8px;">
        <button type="submit" style="padding: 8px 15px;">Add Task</button>
    </form>

    <hr>

    <ul class="task-list">
        @foreach ($tasks as $task)
            <li class="task-item">
                <span class="{{ $task->is_completed ? 'completed' : '' }}">
                    {{ $task->name }}
                </span>

                <div>
                    <form method="POST" action="{{ route('tasks.update', $task) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="is_completed" value="{{ $task->is_completed ? 0 : 1 }}">
                        <button type="submit">
                            {{ $task->is_completed ? 'Undo' : 'Complete' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>

</body>
</html>