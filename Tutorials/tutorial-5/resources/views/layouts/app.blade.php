<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Task Manager</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen bg-gray-100 px-4 py-10 text-gray-800">
    <div class="mx-auto max-w-7xl rounded-lg bg-white p-6 shadow-lg">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
