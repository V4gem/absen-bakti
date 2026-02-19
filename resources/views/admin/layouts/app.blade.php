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
            --bg-glass: rgba(255, 255, 255, 0.85);

            /* Text */
            --text-primary: #1a202c;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;

            /* Borders & Shadows */
            --border: #e2e8f0;
            --border-light: #f1f5f9;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.04), 0 1px 2px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.08), 0 2px 4px -1px rgba(0, 0, 0, 0.04);
            --shadow-lg: 0 10px 20px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.03);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 10px 10px -5px rgba(0, 0, 0, 0.02);

            /* Status Colors */
            --success: #10b981;
            --success-light: #d1fae5;
            --warning: #f59e0b;
            --warning-light: #fef3c7;
            --danger: #c62229;
            --danger-light: #fee2e2;
            --info: #3b82f6;
            --info-light: #dbeafe;

            /* Sizing */
            --sidebar-width: 272px;
            --sidebar-collapsed-width: 80px;
            --navbar-height: 68px;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;

            /* Transitions */
            --transition-fast: 0.15s ease;
            --transition-base: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-smooth: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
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
            transition: all var(--transition-smooth);
            overflow-y: auto;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }

        .sidebar::-webkit-scrollbar {
            width: 3px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 4px;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.08) 0%, transparent 100%);
            flex-shrink: 0;
        }

        .sidebar-header-inner {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .sidebar-logo-wrap {
            background: white;
            padding: 10px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.15);
            transition: transform var(--transition-base);
            flex-shrink: 0;
        }

        .sidebar-logo-wrap:hover {
            transform: scale(1.05) rotate(-2deg);
        }

        .sidebar-logo-wrap img {
            width: 36px;
            height: 36px;
            object-fit: contain;
            display: block;
        }

        .sidebar-brand {
            overflow: hidden;
            transition: opacity var(--transition-base);
        }

        .sidebar-brand h1 {
            font-size: 17px;
            font-weight: 700;
            color: white;
            margin-bottom: 1px;
            letter-spacing: -0.3px;
            white-space: nowrap;
        }

        .sidebar-brand span {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.45);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            font-weight: 500;
            white-space: nowrap;
        }

        .sidebar-nav {
            padding: 16px 12px;
            flex: 1;
        }

        .nav-section {
            margin-bottom: 24px;
        }

        .nav-section-title {
            color: rgba(255, 255, 255, 0.3);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 0 14px;
            margin-bottom: 10px;
            white-space: nowrap;
            overflow: hidden;
            transition: opacity var(--transition-base);
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 4px;
            transition: all var(--transition-base);
            font-size: 13.5px;
            font-weight: 500;
            position: relative;
            overflow: hidden;
            white-space: nowrap;
        }

        .nav-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 0;
            background: white;
            border-radius: 0 4px 4px 0;
            transition: height var(--transition-base);
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.08);
            color: white;
            transform: translateX(3px);
        }

        .nav-item:hover::before {
            height: 55%;
        }

        .nav-item.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }

        .nav-item.active::before {
            height: 70%;
            background: var(--accent);
        }

        .nav-item i {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .nav-item-text {
            overflow: hidden;
            transition: opacity var(--transition-base), width var(--transition-base);
        }

        /* Nav badge for notifications */
        .nav-badge {
            margin-left: auto;
            background: var(--accent);
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 50px;
            min-width: 20px;
            text-align: center;
            line-height: 1.4;
            animation: badgePulse 2s ease-in-out infinite;
        }

        @keyframes badgePulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }

        /* Sidebar collapse (desktop) */
        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar.collapsed .sidebar-brand,
        .sidebar.collapsed .nav-section-title,
        .sidebar.collapsed .nav-item-text,
        .sidebar.collapsed .nav-badge {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        .sidebar.collapsed .sidebar-header-inner {
            justify-content: center;
        }

        .sidebar.collapsed .nav-item {
            justify-content: center;
            padding: 12px;
        }

        .sidebar.collapsed+.main-content {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* Sidebar collapse toggle */
        .sidebar-toggle {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            width: 100%;
            height: 36px;
            padding: 0 16px;
            background: rgba(255, 255, 255, 0.04);
            border: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            color: rgba(255, 255, 255, 0.4);
            cursor: pointer;
            transition: all var(--transition-base);
            flex-shrink: 0;
        }

        .sidebar-toggle:hover {
            background: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.8);
        }

        .sidebar-toggle i,
        .sidebar-toggle svg {
            width: 16px;
            height: 16px;
            transition: transform var(--transition-smooth);
        }

        .sidebar.collapsed .sidebar-toggle {
            justify-content: center;
            padding: 0;
            height: 44px;
            background: rgba(255, 255, 255, 0.08);
        }

        .sidebar.collapsed .sidebar-toggle:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .sidebar.collapsed .sidebar-toggle i,
        .sidebar.collapsed .sidebar-toggle svg {
            transform: rotate(180deg);
        }

        /* Mobile sidebar overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 999;
            opacity: 0;
            transition: opacity var(--transition-smooth);
        }

        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }

        /* ==================== MAIN CONTENT ==================== */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            background: var(--bg-main);
            transition: margin-left var(--transition-smooth);
        }

        /* ==================== NAVBAR ==================== */
        .navbar {
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            height: var(--navbar-height);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        /* Mobile hamburger */
        .mobile-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: white;
            border: 1px solid var(--border);
            cursor: pointer;
            color: var(--text-primary);
            transition: all var(--transition-base);
        }

        .mobile-toggle:hover {
            background: var(--bg-main);
            border-color: var(--primary);
            color: var(--primary);
        }

        .mobile-toggle i {
            width: 20px;
            height: 20px;
        }

        .navbar-info {
            display: flex;
            flex-direction: column;
        }

        .navbar-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .navbar-breadcrumb {
            font-size: 12px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .navbar-breadcrumb a {
            color: var(--text-muted);
            text-decoration: none;
            transition: color var(--transition-fast);
        }

        .navbar-breadcrumb a:hover {
            color: var(--primary);
        }

        .navbar-breadcrumb .separator {
            font-size: 10px;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 14px;
            background: white;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            transition: all var(--transition-base);
        }

        .user-info:hover {
            box-shadow: var(--shadow-md);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 14px;
        }

        .user-details h4 {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1.2;
        }

        .user-details span {
            font-size: 11px;
            color: var(--text-muted);
        }

        /* ==================== PAGE CONTENT ==================== */
        .page-content {
            padding: 28px;
            max-width: 1600px;
            animation: pageIn 0.4s ease forwards;
        }

        @keyframes pageIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ==================== CARDS ==================== */
        .card {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            overflow: hidden;
            transition: box-shadow var(--transition-smooth), border-color var(--transition-smooth);
            box-shadow: var(--shadow-sm);
        }

        .card:hover {
            box-shadow: var(--shadow-md);
            border-color: #d4dbe5;
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(180deg, #fafbfc 0%, #f5f7fa 100%);
        }

        .card-title {
            font-size: 16px;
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
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 2px;
            flex-shrink: 0;
        }

        .card-body {
            padding: 24px;
        }

        /* ==================== STATS CARDS ==================== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            padding: 24px;
            border: 1px solid var(--border);
            transition: all var(--transition-smooth);
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            opacity: 0;
            transition: opacity var(--transition-base);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: #d4dbe5;
        }

        .stat-card:hover::after {
            opacity: 1;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .stat-icon i {
            width: 22px;
            height: 22px;
        }

        .stat-icon.primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            box-shadow: 0 6px 20px var(--primary-glow);
        }

        .stat-icon.secondary {
            background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
            color: var(--primary-dark);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
        }

        .stat-icon.warning {
            background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%);
            color: white;
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.25);
        }

        .stat-icon.danger {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
            color: white;
            box-shadow: 0 6px 20px var(--accent-glow);
        }

        .stat-value {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 4px;
            letter-spacing: -1px;
        }

        .stat-label {
            font-size: 13px;
            color: var(--text-secondary);
            font-weight: 500;
        }

        /* ==================== TABLE ==================== */
        .table-container {
            overflow-x: auto;
            border-radius: var(--radius-md);
        }

        .table-container::-webkit-scrollbar {
            height: 6px;
        }

        .table-container::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 3px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        th {
            text-align: left;
            padding: 14px 18px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-muted);
            background: #f7f9fb;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
        }

        th:first-child {
            border-radius: var(--radius-sm) 0 0 0;
        }

        th:last-child {
            border-radius: 0 var(--radius-sm) 0 0;
        }

        td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-light);
            font-size: 13.5px;
            color: var(--text-primary);
            transition: background var(--transition-fast);
        }

        tr:hover td {
            background: #f8fafc;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* ==================== FILTER BAR ==================== */
        .filter-bar {
            display: flex;
            gap: 14px;
            margin-bottom: 24px;
            flex-wrap: wrap;
            align-items: flex-end;
            padding: 18px 20px;
            background: #f8fafc;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-light);
        }

        .filter-bar .form-group {
            margin-bottom: 0;
        }

        .filter-bar .form-label {
            font-size: 11px;
            margin-bottom: 6px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filter-bar .form-control {
            padding: 10px 14px;
            font-size: 13px;
            min-width: 140px;
        }

        /* ==================== DETAIL FIELD ==================== */
        .detail-field {
            margin-bottom: 20px;
        }

        .detail-field .detail-label {
            display: block;
            font-size: 11px;
            color: var(--text-muted);
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .detail-field .detail-value {
            font-size: 15px;
            font-weight: 500;
            color: var(--text-primary);
        }

        /* ==================== BUTTONS ==================== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            font-size: 13.5px;
            font-weight: 600;
            border-radius: var(--radius-md);
            border: none;
            cursor: pointer;
            transition: all var(--transition-base);
            text-decoration: none;
            position: relative;
            overflow: hidden;
            white-space: nowrap;
        }

        .btn:active {
            transform: scale(0.97);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: 0 3px 12px var(--primary-glow);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px var(--primary-glow);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
            color: var(--text-primary);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-outline {
            background: white;
            border: 1.5px solid var(--border);
            color: var(--text-primary);
        }

        .btn-outline:hover {
            background: var(--bg-main);
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-sm {
            padding: 7px 12px;
            font-size: 12px;
            border-radius: var(--radius-sm);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
            color: white;
            box-shadow: 0 3px 12px var(--accent-glow);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px var(--accent-glow);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
            color: white;
            box-shadow: 0 3px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3);
        }

        /* ==================== BADGES ==================== */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            font-size: 11.5px;
            font-weight: 600;
            border-radius: 50px;
            letter-spacing: 0.2px;
        }

        .badge-success {
            background: var(--success-light);
            color: #047857;
        }

        .badge-warning {
            background: var(--warning-light);
            color: #b45309;
        }

        .badge-danger {
            background: var(--danger-light);
            color: #b91c1c;
        }

        .badge-info {
            background: var(--info-light);
            color: #1d4ed8;
        }

        /* ==================== FORM CONTROLS ==================== */
        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
            letter-spacing: 0.2px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            font-size: 14px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-md);
            transition: all var(--transition-base);
            background: white;
            color: var(--text-primary);
            font-family: inherit;
        }

        .form-control:hover {
            border-color: #cbd5e1;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-glow);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748B'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
            padding-right: 44px;
            cursor: pointer;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        /* Form section dividers */
        .form-section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 12px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--border);
            font-size: 15px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .form-section-title i {
            width: 20px;
            height: 20px;
            color: var(--primary);
        }

        /* ==================== ALERTS ==================== */
        .alert {
            padding: 14px 20px;
            border-radius: var(--radius-md);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            font-size: 14px;
            animation: alertSlideIn 0.4s ease;
        }

        @keyframes alertSlideIn {
            from {
                opacity: 0;
                transform: translateY(-12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: var(--success-light);
            color: #065f46;
            border-left: 4px solid var(--success);
        }

        .alert-error {
            background: var(--danger-light);
            color: #991b1b;
            border-left: 4px solid var(--accent);
        }

        .alert-info {
            background: var(--info-light);
            color: #1d4ed8;
            border-left: 4px solid var(--info);
        }

        /* ==================== PAGINATION ==================== */
        .pagination {
            display: flex;
            gap: 6px;
            justify-content: center;
            margin-top: 24px;
        }

        .pagination a,
        .pagination span {
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: 1.5px solid var(--border);
            color: var(--text-secondary);
            transition: all var(--transition-base);
            background: white;
        }

        .pagination a:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 3px 10px var(--primary-glow);
        }

        .pagination .active span {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 3px 10px var(--primary-glow);
        }

        /* ==================== CHARTS ==================== */
        /* PREVIOUS CODE */
        /* .chart-container {
            height: 300px;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            padding: 20px;
            gap: 12px;
            background: linear-gradient(180deg, #f8fafc 0%, white 100%);
            border-radius: var(--radius-md);
        }

        .chart-container {
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            gap: 8px;
            padding: 8px 0;
        } */

        .chart-container {
        height: 300px;
        display: flex;
        align-items: flex-end;

        justify-content: space-between;

        padding: 20px 5px; 

        gap: 6px; 

        background: linear-gradient(180deg, #f8fafc 0%, white 100%);
        border-radius: var(--radius-md);

        width: 100%; 
        box-sizing: border-box;
        }

        .chart-bar-group {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .chart-bars {
            display: flex;
            gap: 4px;
            align-items: flex-end;
            height: 200px;
        }

        .chart-bar {
            width: 24px;
            border-radius: 6px 6px 0 0;
            transition: all var(--transition-smooth);
            position: relative;
            cursor: pointer;
        }

        .chart-bar.hadir {
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-light) 100%);
        }

        .chart-bar.terlambat {
            background: linear-gradient(180deg, var(--accent) 0%, var(--accent-light) 100%);
        }

        .chart-bar:hover {
            filter: brightness(1.15);
            transform: scaleY(1.05);
            transform-origin: bottom;
        }

        .chart-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* ==================== EMPTY STATE ==================== */
        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: var(--text-secondary);
        }

        .empty-state-icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 16px;
            background: var(--bg-main);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
        }

        .empty-state-icon i {
            width: 28px;
            height: 28px;
        }

        .empty-state-text {
            font-size: 14px;
            font-weight: 500;
        }

        .empty-state-sub {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* ==================== RESULT COUNT ==================== */
        .result-count {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 16px;
            font-weight: 500;
        }

        .result-count strong {
            color: var(--text-primary);
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-toggle {
                display: none;
            }

            .main-content {
                margin-left: 0 !important;
            }

            .mobile-toggle {
                display: flex;
            }

            .page-content {
                padding: 20px 16px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .user-details {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .filter-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-bar .form-control {
                min-width: unset;
                width: 100%;
            }

            .navbar {
                padding: 0 16px;
            }

            .navbar-title {
                font-size: 16px;
            }
        }

        /* ==================== ANIMATIONS ==================== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            opacity: 0;
        }

        .delay-1 {
            animation-delay: 0.08s;
        }

        .delay-2 {
            animation-delay: 0.16s;
        }

        .delay-3 {
            animation-delay: 0.24s;
        }

        .delay-4 {
            animation-delay: 0.32s;
        }

        /* ==================== SCROLLBAR ==================== */
        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #c7cdd5;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a0aab5;
        }

        /* ==================== SELECTION ==================== */
        ::selection {
            background: var(--primary);
            color: white;
        }

        /* ==================== TOAST ==================== */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .toast {
            padding: 14px 20px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            font-size: 14px;
            box-shadow: var(--shadow-lg);
            animation: toastIn 0.35s ease, toastOut 0.35s ease 4s forwards;
            min-width: 300px;
            max-width: 450px;
        }

        .toast-success {
            background: white;
            color: #065f46;
            border-left: 4px solid var(--success);
        }

        .toast-error {
            background: white;
            color: #991b1b;
            border-left: 4px solid var(--accent);
        }

        @keyframes toastIn {
            from {
                opacity: 0;
                transform: translateX(40px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes toastOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }

            to {
                opacity: 0;
                transform: translateX(40px);
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-header-inner">
                <div class="sidebar-logo-wrap">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo">
                </div>
                <div class="sidebar-brand">
                    <h1 style="margin: 0; font-size: 1.2rem; color: white; font-weight: bold;">BAKTI KOMDIGI</h1>
                    <span
                        style="font-size: 0.75rem; color: rgba(255,255,255,0.7); display: block; line-height: 1.3;">Sistem
                        Absensi Magang</span>
                </div>
            </div>
        </div>

        <!-- Collapse/Expand Toggle -->
        <button class="sidebar-toggle" onclick="toggleCollapse()" title="Collapse sidebar">
            <i data-lucide="chevrons-left"></i>
        </button>

        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-section-title">Menu Utama</div>
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard"></i>
                    <span class="nav-item-text">Dashboard</span>
                </a>
                <a href="{{ route('admin.scan') }}"
                    class="nav-item {{ request()->routeIs('admin.scan*') ? 'active' : '' }}">
                    <i data-lucide="scan"></i>
                    <span class="nav-item-text">Scan QR</span>
                </a>
                <a href="{{ route('admin.attendance.index') }}"
                    class="nav-item {{ request()->routeIs('admin.attendance.*') ? 'active' : '' }}">
                    <i data-lucide="scan-line"></i>
                    <span class="nav-item-text">Kehadiran</span>
                </a>
                <a href="{{ route('admin.leave.index') }}"
                    class="nav-item {{ request()->routeIs('admin.leave.*') ? 'active' : '' }}">
                    <i data-lucide="file-clock"></i>
                    <span class="nav-item-text">Izin/Sakit</span>
                    @php $pendingLeaveTotal = \App\Models\LeaveRequest::pending()->count(); @endphp
                    @if($pendingLeaveTotal > 0)
                        <span class="nav-badge">{{ $pendingLeaveTotal }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.reports.index') }}"
                    class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i data-lucide="file-bar-chart"></i>
                    <span class="nav-item-text">Laporan</span>
                </a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Data Master</div>
                <a href="{{ route('admin.interns.index') }}"
                    class="nav-item {{ request()->routeIs('admin.interns.*') ? 'active' : '' }}">
                    <i data-lucide="graduation-cap"></i>
                    <span class="nav-item-text">Data Internship</span>
                </a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Pengaturan</div>
                <a href="{{ route('admin.holidays.index') }}"
                    class="nav-item {{ request()->routeIs('admin.holidays.*') ? 'active' : '' }}">
                    <i data-lucide="calendar-days"></i>
                    <span class="nav-item-text">Hari Libur</span>
                </a>
                <a href="{{ route('admin.settings.index') }}"
                    class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i data-lucide="settings"></i>
                    <span class="nav-item-text">Pengaturan</span>
                </a>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <!-- Navbar -->
        <header class="navbar">
            <div class="navbar-left">
                <button class="mobile-toggle" onclick="toggleSidebar()">
                    <i data-lucide="menu"></i>
                </button>
                <div class="navbar-info">
                    <h2 class="navbar-title">@yield('title', 'Dashboard')</h2>
                    <div class="navbar-breadcrumb">
                        @php
                            $hour = now()->format('H');
                            $greeting = $hour < 12 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));
                        @endphp
                        <span>{{ $greeting }}, {{ auth()->user()->name }}</span>
                        <span class="separator">•</span>
                        <span>{{ now()->locale('id')->isoFormat('dddd, D MMM Y') }}</span>
                    </div>
                </div>
            </div>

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
                        <i data-lucide="log-out" style="width: 15px; height: 15px;"></i>
                        <span class="user-details">Logout</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Page Content -->
        <div class="page-content">
            <!-- Toast Notifications -->
            @if(session('success'))
                <div class="toast-container" id="toastContainer">
                    <div class="toast toast-success">
                        <i data-lucide="check-circle"
                            style="width: 18px; height: 18px; color: var(--success); flex-shrink: 0;"></i>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="toast-container" id="toastContainer">
                    <div class="toast toast-error">
                        <i data-lucide="alert-circle"
                            style="width: 18px; height: 18px; color: var(--accent); flex-shrink: 0;"></i>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Sidebar toggle (mobile)
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        }

        // Sidebar collapse (desktop)
        function toggleCollapse() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('collapsed');
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            // Re-render icons after DOM change
            setTimeout(() => lucide.createIcons(), 100);
        }

        // Restore sidebar state
        if (localStorage.getItem('sidebarCollapsed') === 'true' && window.innerWidth > 1024) {
            document.getElementById('sidebar').classList.add('collapsed');
        }

        // Auto-remove toasts
        setTimeout(() => {
            const container = document.getElementById('toastContainer');
            if (container) {
                setTimeout(() => container.remove(), 4500);
            }
        }, 100);

        // Close sidebar on nav click (mobile)
        if (window.innerWidth <= 1024) {
            document.querySelectorAll('.nav-item').forEach(item => {
                item.addEventListener('click', () => {
                    document.getElementById('sidebar').classList.remove('open');
                    document.getElementById('sidebarOverlay').classList.remove('show');
                });
            });
        }
    </script>

    @stack('scripts')
</body>

</html>