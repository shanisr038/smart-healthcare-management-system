<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 dark:bg-gray-900 font-sans min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white dark:bg-gray-800 shadow p-4 flex justify-between items-center">
        <a href="{{ route('dashboard') }}" class="font-bold text-xl text-gray-800 dark:text-gray-100">
            {{ config('app.name', 'Laravel') }}
        </a>

        <div class="space-x-4">
            @auth
                <span class="text-gray-700 dark:text-gray-200">Hi, {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-red-600 hover:underline">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
                <a href="{{ route('register') }}" class="text-purple-600 hover:underline">Register</a>
            @endauth
        </div>
    </nav>

    <!-- Page Content -->
    <main class="p-6">
        @yield('content')
    </main>

</body>
</html>
