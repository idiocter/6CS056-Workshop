@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Training Institute Management System">
    <title>{{ $title }} | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-navbar />

    <main class="container min-w-0 max-w-[1120px] px-4 py-8 sm:px-6 lg:py-12">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
