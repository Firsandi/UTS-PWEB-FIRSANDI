<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Class Management</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">
    @if (!Request::is('login'))
        <x-navbar />
    @endif

    <main class="container mx-auto px-4 py-6">
        @yield('content')
    </main>

    @if (!Request::is('login'))
        <x-footer />
    @endif
</body>
</html>
