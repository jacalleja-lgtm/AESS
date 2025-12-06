<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Dashboard' }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 dark:bg-gray-900">

    <div class="min-h-screen flex flex-col">

        <!-- Header -->
        <header class="bg-white dark:bg-gray-800 shadow p-4 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ $title ?? 'Admin Dashboard' }}</h1>
            </div>

            <!-- Profile / Logout -->
            <div class="flex items-center space-x-4">
                <span class="text-gray-700 dark:text-gray-300">{{ Auth::user()->name }}</span>
                <a href="{{ route('admin.profile') }}" class="text-blue-600 hover:underline">Profile</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:underline">Logout</button>
                </form>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            {{ $slot }}
        </main>

    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
