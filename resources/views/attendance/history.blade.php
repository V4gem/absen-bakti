<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Absensi - InternAbsen</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            /* Brand Colors - Navy, Red, Teal */
            --primary: #2a3584;
            --primary-dark: #1e2760;
            --primary-light: #4a5cb8;
            --secondary: #3be9be;
            --secondary-dark: #2bc9a0;
            --accent: #c62229;
            --accent-light: #e84a50;

            /* Dark Navy Theme */
            --bg: #151b40;
            --bg-dark: #0f1330;
            --card: rgba(42, 53, 132, 0.5);
            --card-solid: #1e2760;
            --text: #ffffff;
            --text-muted: rgba(255, 255, 255, 0.7);
            --border: rgba(59, 233, 190, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(180deg, var(--primary) 0%, var(--bg) 30%, var(--bg-dark) 100%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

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
        }

        .main {
            flex: 1;
            padding: 20px 20px 30px;
            overflow-y: auto;
            flex: 1;
        }

        .title {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--text) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Attendance List */
        .attendance-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .attendance-item {
            background: linear-gradient(135deg, var(--card-solid) 0%, var(--primary-dark) 100%);
            border-radius: 16px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all 0.3s ease;
            border: 1px solid var(--border);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .attendance-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .attendance-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .attendance-icon.masuk {
            background: rgba(59, 233, 190, 0.2);
            color: var(--secondary);
        }

        .attendance-icon.pulang {
            background: rgba(74, 92, 184, 0.3);
            color: var(--primary-light);
        }

        .attendance-details {
            flex: 1;
        }

        .attendance-type {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .attendance-date {
            font-size: 13px;
            color: var(--text-muted);
        }

        .attendance-time {
            text-align: right;
        }

        .time-value {
            font-size: 20px;
            font-weight: 800;
            font-family: 'SF Mono', 'Courier New', monospace;
            color: var(--secondary);
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            margin-top: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-hadir {
            background: rgba(59, 233, 190, 0.2);
            color: var(--secondary);
        }

        .status-terlambat {
            background: rgba(198, 34, 41, 0.2);
            color: var(--accent-light);
        }

        .status-izin {
            background: rgba(74, 92, 184, 0.3);
            color: var(--primary-light);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }

        .empty-state i {
            width: 70px;
            height: 70px;
            margin-bottom: 20px;
            opacity: 0.5;
            color: var(--secondary);
        }

        .empty-state p {
            font-size: 18px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 24px;
        }

        .pagination a,
        .pagination span {
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 14px;
            color: var(--text-muted);
            text-decoration: none;
            background: var(--card);
            transition: all 0.3s ease;
            border: 1px solid var(--border);
            font-weight: 600;
        }

        .pagination a:hover {
            background: rgba(59, 233, 190, 0.15);
            color: var(--secondary);
            border-color: var(--secondary);
        }

        .pagination .active span {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
            color: var(--primary-dark);
            border-color: transparent;
        }

        /* Navigation */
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
    </style>
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="logo">
            <div class="logo-icon">I</div>
            <h1>InternAbsen</h1>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        <h2 class="title">Riwayat Absensi</h2>

        <div class="attendance-list">
            @forelse($attendances as $attendance)
                <div class="attendance-item">
                    <div class="attendance-icon {{ $attendance->type }}">
                        <i data-lucide="{{ $attendance->type === 'masuk' ? 'log-in' : 'log-out' }}"
                            style="width: 26px; height: 26px;"></i>
                    </div>
                    <div class="attendance-details">
                        <div class="attendance-type">Absen {{ ucfirst($attendance->type) }}</div>
                        <div class="attendance-date">{{ $attendance->checked_at->format('l, d F Y') }}</div>
                    </div>
                    <div class="attendance-time">
                        <div class="time-value">{{ $attendance->checked_at->format('H:i') }}</div>
                        <span class="status-badge status-{{ $attendance->status }}">
                            {{ ucfirst($attendance->status) }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i data-lucide="calendar-x"></i>
                    <p>Belum ada riwayat absensi</p>
                    <span>Riwayat absensi akan muncul di sini</span>
                </div>
            @endforelse
        </div>

        @if($attendances->hasPages())
            <div class="pagination">
                {{ $attendances->links() }}
            </div>
        @endif
    </main>

    <!-- Bottom Navigation -->
    <nav class="nav-bottom">
        <a href="{{ route('attendance.scan') }}" class="nav-item">
            <i data-lucide="scan"></i>
            Scan
        </a>
        <a href="{{ route('attendance.generate') }}" class="nav-item">
            <i data-lucide="qr-code"></i>
            Generate
        </a>
        <a href="{{ route('attendance.history') }}" class="nav-item active">
            <i data-lucide="clock"></i>
            Riwayat
        </a>
        <a href="{{ route('profile.edit') }}" class="nav-item">
            <i data-lucide="user"></i>
            Profil
        </a>
    </nav>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>
