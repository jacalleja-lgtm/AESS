@props([
    'title' => 'Admin Dashboard',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>

    <style>
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f3f4f6; }
        ::-webkit-scrollbar-thumb { background: #0B6623; border-radius: 10px; }
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-800">

<div class="flex h-screen overflow-hidden">
    <div class="flex-1 flex flex-col overflow-hidden">

        <!-- HEADER -->
        <header class="flex items-center justify-between px-8 py-4 bg-white shadow-sm border-b border-gray-200 sticky top-0 z-20">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('images/logo-aess.png') }}" class="w-12 h-12" alt="AESS Logo">
                <h1 class="text-2xl font-bold text-[#0B6623] tracking-wide select-none">{{ $title }}</h1>
            </div>

            <!-- Right profile dropdown only -->
            <div class="flex items-center space-x-5">
                <div class="relative group">
                    <button class="flex items-center space-x-3 bg-gray-100 px-4 py-2 rounded-full hover:bg-gray-200 transition">
                        <img src="/images/admin-default.png" class="w-9 h-9 rounded-full border border-[#0B6623] shadow-sm" alt="Admin Profile">
                        <span class="text-gray-700 font-semibold">Admin</span>
                        <i data-feather="chevron-down" class="w-5 h-5 text-gray-600"></i>
                    </button>
                    <div class="absolute right-0 mt-3 w-48 bg-white shadow-lg rounded-xl py-2
                        opacity-0 invisible group-hover:opacity-100 group-hover:visible
                        transition-all duration-200">
                        <a href="{{ route('admin.profile') }}" class="block px-4 py-2 hover:bg-green-50 hover:text-[#0B6623]">Profile</a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button class="w-full text-left px-4 py-2 hover:bg-green-50 hover:text-[#0B6623]">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="flex-1 overflow-y-auto p-8">
            {{ $slot }}
        </main>

        <!-- FOOTER -->
        <footer class="bg-white border-t border-gray-200 p-4 text-center text-green-800 text-sm">
            &copy; {{ date('Y') }} AESS. All rights reserved.
        </footer>

    </div>
</div>

<script>
    feather.replace();
</script>

</body>
</html>
