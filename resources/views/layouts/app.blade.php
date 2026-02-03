<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            /* Brand Colors - Navy, Red, Gold */
            --primary: #2a3584;
            --primary-dark: #1e2760;
            --primary-light: #4a5cb8;
            --secondary: #f59e0b;
            --secondary-dark: #d97706;
            --accent: #c62229;

            /* Dark Navy Theme for Interns */
            --bg: #151b40;
            --bg-dark: #0f1330;
            --card: rgba(42, 53, 132, 0.5);
            --card-solid: #1e2760;
            --text: #ffffff;
            --text-muted: rgba(255, 255, 255, 0.7);
            --border: rgba(245, 158, 11, 0.2);
        }

        body {
            background: linear-gradient(180deg, var(--primary) 0%, var(--bg) 30%, var(--bg-dark) 100%);
            color: var(--text);
            min-height: 100vh;
        }

        .bg-white {
            background-color: var(--card-solid) !important;
            color: var(--text) !important;
            border: 1px solid var(--border);
        }

        .text-gray-800 {
            color: var(--text) !important;
        }

        .text-gray-600,
        .text-gray-500,
        .text-gray-400 {
            color: var(--text-muted) !important;
        }

        .text-gray-800 {
            color: var(--text) !important;
        }

        .text-gray-600,
        .text-gray-500,
        .text-gray-400 {
            color: var(--text-muted) !important;
        }

        .text-gray-900,
        .text-gray-700 {
            color: var(--text) !important;
        }

        /* Form inputs */
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            background-color: var(--primary-dark) !important;
            border-color: var(--border) !important;
            color: var(--text) !important;
        }

        .bg-gray-50 {
            background-color: var(--primary-dark) !important;
        }

        /* Bottom Nav */
        .nav-bottom {
            background: linear-gradient(180deg, var(--primary-dark) 0%, var(--bg-dark) 100%);
            padding: 14px 20px 20px;
            display: flex;
            justify-content: space-around;
            border-top: 1px solid var(--border);
            width: 100%;
            margin-top: auto;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .nav-item.active,
        .nav-item:hover {
            color: var(--secondary);
            background: rgba(59, 233, 190, 0.1);
        }

        .nav-item i {
            width: 24px;
            height: 24px;
        }

        /* Buttons */
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white !important;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        /* Header Style for Interns */
        .header {
            background: transparent;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 44px;
            height: 44px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
            color: var(--primary-dark);
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
        }

        .logo h1 {
            font-size: 20px;
            font-weight: 700;
            color: white;
        }

        .user-menu {
            position: relative;
        }

        .user-dropdown-trigger {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .user-dropdown-trigger:hover {
            background: rgba(59, 233, 190, 0.1);
            border-color: var(--secondary);
        }

        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }

        .user-dropdown-trigger .chevron {
            width: 16px;
            height: 16px;
            color: var(--text-muted);
            transition: transform 0.3s ease;
        }

        .user-dropdown-trigger.active .chevron {
            transform: rotate(180deg);
        }

        .user-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 180px;
            background: var(--card-solid);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 8px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .user-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            color: var(--text);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.2s ease;
            border: none;
            background: transparent;
            width: 100%;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background: rgba(59, 233, 190, 0.1);
            color: var(--secondary);
        }

        .dropdown-item.logout {
            color: #ef4444;
        }

        .dropdown-item.logout:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
        }

        .dropdown-item i {
            width: 18px;
            height: 18px;
        }

        .btn-sm {
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid var(--border);
            background: var(--card);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            transition: all 0.3s ease;
            color: var(--text);
        }

        .btn-sm:hover {
            background: var(--secondary);
            color: var(--primary-dark);
            border-color: var(--secondary);
        }

        .btn-outline {
            background: var(--card);
            border: 1px solid var(--border);
            color: var(--text);
        }
    </style>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-transparent flex flex-col">
        @if(Auth::user()->isAdmin())
            @include('layouts.navigation')
        @else
            <header class="header">
                <div class="logo">
                    <div
                        style="background: white; padding: 10px; border-radius: 16px; box-shadow: 0 4px 15px rgba(255,255,255,0.15);">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo"
                            style="width: 36px; height: 36px; object-fit: contain; display: block;">
                    </div>
                    <h1>Bakti Komdigi</h1>
                </div>
                <div class="user-menu">
                    <div class="user-dropdown-trigger" onclick="toggleDropdown()">
                        <i data-lucide="user-circle" style="width: 20px; height: 20px; color: var(--secondary);"></i>
                        <span class="user-name">{{ auth()->user()->display_name }}</span>
                        <i data-lucide="chevron-down" class="chevron"></i>
                    </div>
                    <div class="user-dropdown" id="userDropdown">
                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                            <i data-lucide="user"></i>
                            Profil Saya
                        </a>
                        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                            @csrf
                            <button type="submit" class="dropdown-item logout">
                                <i data-lucide="log-out"></i>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </header>
        @endif

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-gray-800 shadow"
                style="background: var(--card); border-bottom: 1px solid rgba(255,255,255,0.05);">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            @hasSection('content')
                @yield('content')
            @else
                {{ $slot ?? '' }}
            @endif
        </main>

        <!-- Bottom Navigation for Interns (no Scan - moved to admin) -->
        @if(!Auth::user()->isAdmin())
            <nav class="nav-bottom">
                <a href="{{ route('attendance.generate') }}" class="nav-item">
                    <i data-lucide="qr-code"></i>
                    Generate
                </a>
                <a href="{{ route('attendance.history') }}" class="nav-item">
                    <i data-lucide="clock"></i>
                    Riwayat
                </a>
                <a href="{{ route('profile.edit') }}" class="nav-item active">
                    <i data-lucide="user"></i>
                    Profil
                </a>
            </nav>
            <script>
                lucide.createIcons();

                function toggleDropdown() {
                    const trigger = document.querySelector('.user-dropdown-trigger');
                    const dropdown = document.getElementById('userDropdown');
                    trigger.classList.toggle('active');
                    dropdown.classList.toggle('active');
                }

                // Close dropdown when clicking outside
                document.addEventListener('click', function (e) {
                    const userMenu = document.querySelector('.user-menu');
                    if (userMenu && !userMenu.contains(e.target)) {
                        const trigger = document.querySelector('.user-dropdown-trigger');
                        const dropdown = document.getElementById('userDropdown');
                        if (trigger && dropdown) {
                            trigger.classList.remove('active');
                            dropdown.classList.remove('active');
                        }
                    }
                });
            </script>
        @endif
    </div>
</body>

</html>