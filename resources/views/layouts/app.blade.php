<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patwari Genie</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-gray-100">
    <nav class="bg-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between">
            <a href="/" class="font-bold text-lg">Patwari Genie</a>
            <div>
                @auth
                    <a href="/dashboard" class="text-blue-600">Dashboard</a>
                @else
                    <a href="/login" class="text-blue-600">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="py-6">
        @yield('content')
    </main>
</body>
</html>