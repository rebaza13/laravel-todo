<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Todo App')</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 50px auto; }
        h1 { text-align: center; }
        .task-list { list-style: none; padding: 0; }
        .task-item { padding: 10px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
        .completed { text-decoration: line-through; color: #888; }
        .task-actions { display: flex; gap: 10px; }
        form { display: inline; }
    </style>
</head>
<body>

    <div class="container">
        @yield('content')
    </div>

</body>
</html>