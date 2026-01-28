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
            /* Brand Colors - Navy, Red, Teal */
            --primary: #2a3584;
            --primary-dark: #1e2760;
            --primary-light: #4a5cb8;
            --secondary: #3be9be;
            --secondary-dark: #2bc9a0;
            --accent: #c62229;

            /* Dark Navy Theme for Interns */
            --bg: #151b40;
            --bg-dark: #0f1330;
            --card: rgba(42, 53, 132, 0.5);
            --card-solid: #1e2760;
            --text: #ffffff;
            --text-muted: rgba(255, 255, 255, 0.7);
            --border: rgba(59, 233, 190, 0.2);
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
            background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
            color: var(--primary-dark);
            box-shadow: 0 4px 15px rgba(59, 233, 190, 0.3);
        }

        .logo h1 {
            font-size: 20px;
            font-weight: 700;
            color: white;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-name {
            font-size: 14px;
            color: var(--text-muted);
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
                    <div class="logo-icon">I</div>
                    <h1>InternAbsen</h1>
                </div>
                <div class="user-menu">
                    <span class="user-name">{{ auth()->user()->display_name }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-sm btn-outline">
                            <i data-lucide="log-out" style="width: 16px; height: 16px;"></i>
                        </button>
                    </form>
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
            {{ $slot }}
        </main>

        <!-- Bottom Navigation for Employees -->
        @if(!Auth::user()->isAdmin())
            <nav class="nav-bottom">
                <a href="{{ route('attendance.scan') }}" class="nav-item">
                    <i data-lucide="scan"></i>
                    Scan
                </a>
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
            <script>lucide.createIcons();</script>
        @endif
    </div>
</body>

</html>
