@props([
    'title' => 'AESS',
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
    body { font-family: 'Inter', sans-serif; background: #f8fafc; scroll-behavior: smooth; }
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: #f0f0f3; border-radius: 8px; }
    ::-webkit-scrollbar-thumb { background: #0B6623; border-radius: 10px; }

    .card { background: #fff; border-radius: 1rem; box-shadow: 0 4px 16px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.08); }

    .tooltip { 
        position: absolute; left: 50%; transform: translateX(-50%); 
        background: #065f46; color: #fff; padding: 0.25rem 0.5rem; border-radius: 0.375rem; font-size: 0.75rem; 
        white-space: nowrap; opacity: 0; pointer-events: none; transition: opacity 0.2s;
    }
    .nav-link:hover .tooltip { opacity: 1; }

    /* Nav animation */
    .nav-link {
        position: relative;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 1rem;
        font-weight: 500;
        color: #374151;
        transition: all 0.3s ease;
    }

    .nav-link i {
        transition: transform 0.3s ease, color 0.3s ease;
    }

    .nav-link:hover {
        background-color: #ecfdf5; /* green-50 */
        color: #0B6623;
    }

    .nav-link:hover i {
        transform: translateY(-2px) scale(1.1);
        color: #0B6623;
    }

    .nav-link::after {
        content: '';
        position: absolute;
        bottom: 4px;
        left: 50%;
        width: 0;
        height: 2px;
        background-color: #0B6623;
        border-radius: 1px;
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }

    .nav-link:hover::after {
        width: 50%;
    }
</style>
</head>
<body class="text-gray-800 selection:bg-green-200 selection:text-green-900">

<div class="flex flex-col h-screen overflow-hidden">

    <!-- HEADER / NAV (BIG HEADER) -->
    <header class="flex items-center justify-between px-10 py-6 bg-white shadow-md sticky top-0 z-30">
        <div class="flex items-center gap-5">
            <img src="{{ asset('images/logo-aess.png') }}" class="w-16 h-16 rounded-xl" alt="Logo">
            <h1 class="text-3xl font-bold text-[#0B6623] tracking-wide">{{ $title }}</h1>
        </div>

        <!-- NAV LINKS -->
        <nav class="hidden md:flex items-center gap-6">
            @php
                $navLinks = [
                    ['route'=>'dashboard','icon'=>'home','label'=>'Dashboard'],
                    ['route'=>'applicants.index','icon'=>'users','label'=>'Applicants'],
                    ['route'=>'evaluations.index','icon'=>'check-circle','label'=>'Evaluations'],
                    ['route'=>'reports.index','icon'=>'file-text','label'=>'Reports']
                ];
            @endphp
            @foreach($navLinks as $link)
                <a href="{{ route($link['route']) }}" class="nav-link relative">
                    <i data-feather="{{ $link['icon'] }}" class="w-5 h-5"></i>
                    <span>{{ $link['label'] }}</span>
                    <span class="tooltip">{{ $link['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <!-- PROFILE + NOTIFICATIONS -->
        <div class="flex items-center gap-5 relative">

            <!-- Notifications dropdown -->
            <div class="relative">
                <button id="notificationsButton" class="p-3 bg-gray-100 rounded-full hover:bg-gray-200 transition">
                    <i data-feather="bell" class="w-6 h-6 text-gray-700"></i>
                </button>
                <div id="notificationsPanel" class="absolute right-0 mt-2 w-80 max-h-96 bg-white shadow-lg rounded-xl flex flex-col p-2 opacity-0 pointer-events-none overflow-y-auto transition-opacity duration-200 z-50">
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-green-50">
                        <i data-feather="check-circle" class="w-5 h-5 text-green-600 mt-1"></i>
                        <div>
                            <p class="text-sm text-gray-700">New applicant <span class="font-semibold">John Doe</span> submitted an application.</p>
                            <p class="text-xs text-gray-500">2 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-yellow-50">
                        <i data-feather="alert-triangle" class="w-5 h-5 text-yellow-600 mt-1"></i>
                        <div>
                            <p class="text-sm text-gray-700">Evaluation for <span class="font-semibold">Jane Smith</span> is pending.</p>
                            <p class="text-xs text-gray-500">5 hours ago</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile and Account Settings dropdown -->
            <div class="relative">
                <button id="profileButton" class="p-3 bg-gray-100 rounded-full hover:bg-gray-200 transition">
                    <i data-feather="user" class="w-6 h-6 text-gray-700"></i>
                </button>
                <div id="profilePanel" class="absolute right-0 mt-2 w-80 bg-white shadow-lg rounded-xl flex flex-col gap-2 p-4 opacity-0 pointer-events-none transition-opacity duration-200 z-50">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-gray-700 rounded-xl hover:bg-green-50 hover:text-[#0B6623] transition">
                        <i data-feather="user" class="w-4 h-4"></i>
                        Profile Information
                    </a>
                    <a href="{{ route('settings.account') }}" class="flex items-center gap-2 px-4 py-2 text-gray-700 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition">
                        <i data-feather="settings" class="w-4 h-4"></i>
                        Account Settings
                    </a>
                    <a href="{{ route('settings.preferences') }}" class="flex items-center gap-2 px-4 py-2 text-gray-700 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition">
                        <i data-feather="sliders" class="w-4 h-4"></i>
                        Preferences
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-2 px-4 py-2 w-full text-left text-gray-700 rounded-xl hover:bg-red-50 hover:text-red-600 transition">
                            <i data-feather="log-out" class="w-4 h-4"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-1 overflow-y-auto p-8 space-y-8 bg-gray-50">
        {{ $slot }}
    </main>

    <footer class="bg-white border-t border-gray-200 p-4 text-center text-green-800 text-sm rounded-t-xl shadow-inner">
        &copy; {{ date('Y') }} {{ $title }}. All rights reserved.
    </footer>
</div>

@if (session('success'))
    <div class="fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="fixed top-5 right-5 bg-red-500 text-white px-4 py-2 rounded-lg shadow-lg z-50">
        {{ session('error') }}
    </div>
@endif

<script>
    feather.replace();

    const profileButton = document.getElementById('profileButton');
    const profilePanel = document.getElementById('profilePanel');
    const notificationsButton = document.getElementById('notificationsButton');
    const notificationsPanel = document.getElementById('notificationsPanel');

    profileButton.addEventListener('click', () => {
        profilePanel.classList.toggle('opacity-0');
        profilePanel.classList.toggle('pointer-events-none');
        notificationsPanel.classList.add('opacity-0');
        notificationsPanel.classList.add('pointer-events-none');
    });

    notificationsButton.addEventListener('click', () => {
        notificationsPanel.classList.toggle('opacity-0');
        notificationsPanel.classList.toggle('pointer-events-none');
        profilePanel.classList.add('opacity-0');
        profilePanel.classList.add('pointer-events-none');
    });

    document.addEventListener('click', (e) => {
        if (!profileButton.contains(e.target) && !profilePanel.contains(e.target)) {
            profilePanel.classList.add('opacity-0');
            profilePanel.classList.add('pointer-events-none');
        }
        if (!notificationsButton.contains(e.target) && !notificationsPanel.contains(e.target)) {
            notificationsPanel.classList.add('opacity-0');
            notificationsPanel.classList.add('pointer-events-none');
        }
    });
</script>
</body>
</html>
