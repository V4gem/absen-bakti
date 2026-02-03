<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - InternAbsen</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            /* Brand Colors - Navy, Red, Teal */
            --primary: #2a3584;
            --primary-dark: #1e2760;
            --primary-light: #4a5cb8;
            --primary-glow: rgba(42, 53, 132, 0.3);

            --secondary: #ffffff;
            --secondary-dark: #1e2760;
            --secondary-light: #b6b2b2;
            --secondary-glow: rgba(207, 207, 207, 0.3);

            --accent: #c62229;
            --accent-dark: #a51d23;
            --accent-light: #e84a50;
            --accent-glow: rgba(198, 34, 41, 0.3);

            /* Backgrounds */
            --bg-main: #f0f4f8;
            --bg-card: #ffffff;
            --bg-glass: rgba(255, 255, 255, 0.7);

            /* Text */
            --text-primary: #1a202c;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;

            /* Borders & Shadows */
            --border: #e2e8f0;
            --border-light: #f1f5f9;
            --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);

            /* Status Colors */
            --success: #10b981;
            --success-light: #d1fae5;
            --warning: #f59e0b;
            --warning-light: #fef3c7;
            --danger: #c62229;
            --danger-light: #fee2e2;
            --info: #f59e0b;
            --info-light: #fef3c7;

            /* Sizing */
            --sidebar-width: 280px;
            --navbar-height: 72px;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-main);
            color: var(--text-primary);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ==================== SIDEBAR ==================== */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 50%, #151b40 100%);
            z-index: 1000;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
        }

        .sidebar-header {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 14px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, transparent 100%);
        }

        .sidebar-logo {
            width: 48px;
            height: 48px;
            background: white;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-dark);
            font-weight: 800;
            font-size: 18px;
            box-shadow: 0 4px 20px rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease;
        }

        .sidebar-logo:hover {
            transform: scale(1.05) rotate(-3deg);
        }

        .sidebar-brand h1 {
            font-size: 20px;
            font-weight: 700;
            color: white;
            margin-bottom: 2px;
            letter-spacing: -0.5px;
        }

        .sidebar-brand span {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 500;
        }

        .sidebar-nav {
            padding: 24px 16px;
        }

        .nav-section {
            margin-bottom: 28px;
        }

        .nav-section-title {
            color: rgba(255, 255, 255, 0.35);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 0 16px;
            margin-bottom: 12px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none;
            border-radius: var(--radius-md);
            margin-bottom: 6px;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 14px;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }

        .nav-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 0;
            background: var(--secondary);
            border-radius: 0 4px 4px 0;
            transition: height 0.25s ease;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.08);
            color: white;
            transform: translateX(4px);
        }

        .nav-item:hover::before {
            height: 60%;
        }

        .nav-item.active {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
            color: var(--primary-dark);
            font-weight: 600;
            box-shadow: 0 4px 20px var(--secondary-glow);
        }

        .nav-item.active::before {
            display: none;
        }

        .nav-item i {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        /* ==================== MAIN CONTENT ==================== */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            background: var(--bg-main);
        }

        /* ==================== NAVBAR ==================== */
        .navbar {
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            height: var(--navbar-height);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-title {
            font-size: 22px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 10px 16px;
            background: white;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            transition: all 0.2s ease;
        }

        .user-info:hover {
            box-shadow: var(--shadow-md);
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 16px;
            box-shadow: 0 4px 12px var(--primary-glow);
        }

        .user-details h4 {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .user-details span {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* ==================== PAGE CONTENT ==================== */
        .page-content {
            padding: 32px;
            max-width: 1600px;
        }

        /* ==================== CARDS ==================== */
        .card {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-sm);
        }

        .card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
            border-color: var(--border-light);
        }

        .card-header {
            padding: 24px 28px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(180deg, white 0%, var(--bg-main) 100%);
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title::before {
            content: '';
            width: 4px;
            height: 20px;
            background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 2px;
        }

        .card-body {
            padding: 28px;
        }

        /* ==================== STATS CARDS ==================== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            padding: 28px;
            border: 1px solid var(--border);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-glow) 0%, transparent 70%);
            transform: translate(30%, -30%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-xl);
            border-color: var(--secondary);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            position: relative;
        }

        .stat-icon.primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            box-shadow: 0 8px 24px var(--primary-glow);
        }

        .stat-icon.secondary {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
            color: var(--primary-dark);
            box-shadow: 0 8px 24px var(--secondary-glow);
        }

        .stat-icon.warning {
            background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%);
            color: white;
            box-shadow: 0 8px 24px rgba(245, 158, 11, 0.3);
        }

        .stat-icon.danger {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
            color: white;
            box-shadow: 0 8px 24px var(--accent-glow);
        }

        .stat-value {
            font-size: 36px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 6px;
            letter-spacing: -1px;
        }

        .stat-label {
            font-size: 14px;
            color: var(--text-secondary);
            font-weight: 500;
        }

        /* ==================== TABLE ==================== */
        .table-container {
            overflow-x: auto;
            border-radius: var(--radius-md);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        th {
            text-align: left;
            padding: 16px 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            background: linear-gradient(180deg, var(--bg-main) 0%, #e8ecf1 100%);
            border-bottom: 2px solid var(--border);
            position: sticky;
            top: 0;
        }

        th:first-child {
            border-radius: var(--radius-md) 0 0 0;
        }

        th:last-child {
            border-radius: 0 var(--radius-md) 0 0;
        }

        td {
            padding: 18px 20px;
            border-bottom: 1px solid var(--border-light);
            font-size: 14px;
            color: var(--text-primary);
            transition: all 0.15s ease;
        }

        tr:hover td {
            background: linear-gradient(90deg, var(--bg-main) 0%, white 50%, var(--bg-main) 100%);
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* ==================== BUTTONS ==================== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            font-size: 14px;
            font-weight: 600;
            border-radius: var(--radius-md);
            border: none;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .btn::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.4s ease, height 0.4s ease;
        }

        .btn:active::after {
            width: 300px;
            height: 300px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: 0 4px 16px var(--primary-glow);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px var(--primary-glow);
        }

        .btn-secondary {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
            color: var(--primary-dark);
            box-shadow: 0 4px 16px var(--secondary-glow);
        }

        .btn-secondary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px var(--secondary-glow);
        }

        .btn-outline {
            background: white;
            border: 2px solid var(--border);
            color: var(--text-primary);
        }

        .btn-outline:hover {
            background: var(--bg-main);
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-sm {
            padding: 8px 14px;
            font-size: 12px;
            border-radius: var(--radius-sm);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
            color: white;
            box-shadow: 0 4px 16px var(--accent-glow);
        }

        .btn-danger:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px var(--accent-glow);
        }

        /* ==================== BADGES ==================== */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 50px;
            letter-spacing: 0.3px;
        }

        .badge-success {
            background: linear-gradient(135deg, var(--success-light) 0%, #a7f3d0 100%);
            color: #047857;
        }

        .badge-warning {
            background: linear-gradient(135deg, var(--warning-light) 0%, #fde68a 100%);
            color: #b45309;
        }

        .badge-danger {
            background: linear-gradient(135deg, var(--danger-light) 0%, #fecaca 100%);
            color: #b91c1c;
        }

        .badge-info {
            background: linear-gradient(135deg, var(--info-light) 0%, #99f6e4 100%);
            color: #0d9488;
        }

        /* ==================== FORM CONTROLS ==================== */
        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 10px;
            letter-spacing: 0.3px;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px;
            font-size: 14px;
            border: 2px solid var(--border);
            border-radius: var(--radius-md);
            transition: all 0.25s ease;
            background: white;
            color: var(--text-primary);
        }

        .form-control:hover {
            border-color: var(--text-muted);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-glow);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748B'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 18px;
            padding-right: 48px;
            cursor: pointer;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        /* ==================== ALERTS ==================== */
        .alert {
            padding: 18px 24px;
            border-radius: var(--radius-md);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-weight: 500;
            animation: slideInDown 0.4s ease;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: linear-gradient(135deg, var(--success-light) 0%, #a7f3d0 100%);
            color: #065f46;
            border-left: 4px solid var(--success);
        }

        .alert-error {
            background: linear-gradient(135deg, var(--danger-light) 0%, #fecaca 100%);
            color: #991b1b;
            border-left: 4px solid var(--accent);
        }

        /* ==================== PAGINATION ==================== */
        .pagination {
            display: flex;
            gap: 8px;
            justify-content: center;
            margin-top: 28px;
        }

        .pagination a,
        .pagination span {
            padding: 10px 16px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: 2px solid var(--border);
            color: var(--text-secondary);
            transition: all 0.2s ease;
            background: white;
        }

        .pagination a:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px var(--primary-glow);
        }

        .pagination .active span {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 4px 12px var(--primary-glow);
        }

        /* ==================== CHARTS ==================== */
        .chart-container {
            height: 300px;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            padding: 24px;
            gap: 16px;
            background: linear-gradient(180deg, var(--bg-main) 0%, white 100%);
            border-radius: var(--radius-md);
        }

        .chart-bar-group {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .chart-bars {
            display: flex;
            gap: 6px;
            align-items: flex-end;
            height: 200px;
        }

        .chart-bar {
            width: 28px;
            border-radius: 8px 8px 0 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .chart-bar.hadir {
            background: linear-gradient(180deg, var(--secondary) 0%, var(--secondary-dark) 100%);
            box-shadow: 0 4px 12px var(--secondary-glow);
        }

        .chart-bar.terlambat {
            background: linear-gradient(180deg, var(--accent) 0%, var(--accent-dark) 100%);
            box-shadow: 0 4px 12px var(--accent-glow);
        }

        .chart-bar:hover {
            transform: scaleY(1.08);
            transform-origin: bottom;
            filter: brightness(1.1);
        }

        .chart-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .page-content {
                padding: 20px;
            }
        }

        /* ==================== ANIMATIONS ==================== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            opacity: 0;
        }

        .delay-1 {
            animation-delay: 0.1s;
        }

        .delay-2 {
            animation-delay: 0.2s;
        }

        .delay-3 {
            animation-delay: 0.3s;
        }

        .delay-4 {
            animation-delay: 0.4s;
        }

        /* ==================== SCROLLBAR ==================== */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-main);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* ==================== SELECTION ==================== */
        ::selection {
            background: var(--secondary);
            color: var(--primary-dark);
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div style="display: flex; align-items: center; gap: 15px; padding: 20px;">
                <div
                    style="background: white; padding: 12px; border-radius: 20px; box-shadow: 0 4px 15px rgba(255,255,255,0.15);">
                    <img src="{{ asset('images/logo.png') }}" alt=""
                        style="width: 48px; height: 48px; object-fit: contain; display: block;">
                </div>

                <div class="sidebar-brand">
                    <h1 style="margin: 0; font-size: 1.2rem; color: white; font-weight: bold;">Bakti Komdigi</h1>
                    <span
                        style="font-size: 0.75rem; color: rgba(255,255,255,0.7); display: block; line-height: 1.3;">Sistem
                        Absensi Magang</span>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-section-title">Menu Utama</div>
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard"></i>
                    Dashboard
                </a>
                <a href="{{ route('admin.scan') }}"
                    class="nav-item {{ request()->routeIs('admin.scan*') ? 'active' : '' }}">
                    <i data-lucide="scan"></i>
                    Scan QR
                </a>
                <a href="{{ route('admin.attendance.index') }}"
                    class="nav-item {{ request()->routeIs('admin.attendance.*') ? 'active' : '' }}">
                    <i data-lucide="scan-line"></i>
                    Kehadiran
                </a>
                <a href="{{ route('admin.leave.index') }}"
                    class="nav-item {{ request()->routeIs('admin.leave.*') ? 'active' : '' }}">
                    <i data-lucide="file-clock"></i>
                    Izin/Sakit
                </a>
                <a href="{{ route('admin.reports.index') }}"
                    class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i data-lucide="file-bar-chart"></i>
                    Laporan
                </a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Data Master</div>
                <a href="{{ route('admin.interns.index') }}"
                    class="nav-item {{ request()->routeIs('admin.interns.*') ? 'active' : '' }}">
                    <i data-lucide="graduation-cap"></i>
                    Data Internship
                </a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Pengaturan</div>
                <a href="{{ route('admin.holidays.index') }}"
                    class="nav-item {{ request()->routeIs('admin.holidays.*') ? 'active' : '' }}">
                    <i data-lucide="calendar-days"></i>
                    Hari Libur
                </a>
                <a href="{{ route('admin.settings.index') }}"
                    class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i data-lucide="settings"></i>
                    Pengaturan
                </a>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Navbar -->
        <header class="navbar">
            <h2 class="navbar-title">@yield('title', 'Dashboard')</h2>

            <div class="navbar-right">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="user-details">
                        <h4>{{ auth()->user()->name }}</h4>
                        <span>Administrator</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">
                        <i data-lucide="log-out" style="width: 16px; height: 16px;"></i>
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- Page Content -->
        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success animate-fade-in">
                    <i data-lucide="check-circle" style="width: 20px; height: 20px;"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error animate-fade-in">
                    <i data-lucide="alert-circle" style="width: 20px; height: 20px;"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>

    @stack('scripts')
</body>

</html>