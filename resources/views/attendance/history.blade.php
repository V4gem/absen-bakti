<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Absensi - Bakti Komdigi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            /* Brand Colors - Navy, Red, Gold */
            --primary: #2a3584;
            --primary-dark: #1e2760;
            --primary-light: #4a5cb8;
            --secondary: #f59e0b;
            --secondary-dark: #d97706;
            --accent: #c62229;
            --accent-light: #e84a50;

            /* Dark Navy Theme */
            --bg: #151b40;
            --bg-dark: #0f1330;
            --card: rgba(42, 53, 132, 0.5);
            --card-solid: #1e2760;
            --text: #ffffff;
            --text-muted: rgba(255, 255, 255, 0.7);
            --border: rgba(245, 158, 11, 0.2);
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
        }

        .main {
            flex: 1;
            padding: 24px 24px 36px;
            overflow-y: auto;
            flex: 1;
            max-width: 540px;
            margin: 0 auto;
            width: 100%;
        }

        .title {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 24px;
            background: linear-gradient(135deg, var(--text) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Attendance List */
        .attendance-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .attendance-item {
            background: linear-gradient(135deg, var(--card-solid) 0%, var(--primary-dark) 100%);
            border-radius: 20px;
            padding: 22px 24px;
            display: flex;
            align-items: center;
            gap: 18px;
            transition: all 0.3s ease;
            border: 1px solid var(--border);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .attendance-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .attendance-icon {
            width: 58px;
            height: 58px;
            border-radius: 16px;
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
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .attendance-date {
            font-size: 14px;
            color: var(--text-muted);
        }

        .attendance-time {
            text-align: right;
        }

        .time-value {
            font-size: 24px;
            font-weight: 800;
            font-family: 'SF Mono', 'Courier New', monospace;
            color: var(--secondary);
        }

        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            margin-top: 8px;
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

        /* User Dropdown */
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
    </style>
</head>

<body>
    <!-- Header -->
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

    <!-- Main Content -->
    <main class="main">
        <h2 class="title">Riwayat Absensi</h2>

        <div
            style="display: flex; gap: 12px; margin-bottom: 24px; background: rgba(0,0,0,0.2); padding: 4px; border-radius: 12px;">
            <button onclick="switchTab('attendance')" id="tab-attendance" class="tab-btn active"
                style="flex: 1; padding: 10px; border: none; background: transparent; color: var(--text-muted); font-weight: 600; font-size: 14px; border-radius: 10px; cursor: pointer; transition: all 0.3s ease;">
                Absensi
            </button>
            <button onclick="switchTab('leave')" id="tab-leave" class="tab-btn"
                style="flex: 1; padding: 10px; border: none; background: transparent; color: var(--text-muted); font-weight: 600; font-size: 14px; border-radius: 10px; cursor: pointer; transition: all 0.3s ease;">
                Izin/Sakit
            </button>
        </div>

        <!-- Attendance List -->
        <div id="section-attendance" class="history-section">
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
                    {{ $attendances->appends(['tab' => 'attendance'])->links() }}
                </div>
            @endif
        </div>

        <!-- Leave List -->
        <div id="section-leave" class="history-section" style="display: none;">
            <div class="attendance-list">
                @forelse($leaveRequests as $leave)
                    <div class="attendance-item">
                        <div class="attendance-icon"
                            style="background: {{ $leave->type === 'sakit' ? 'rgba(245, 158, 11, 0.2)' : 'rgba(59, 130, 246, 0.2)' }}; color: {{ $leave->type === 'sakit' ? '#f59e0b' : '#3b82f6' }};">
                            <i data-lucide="{{ $leave->type === 'sakit' ? 'thermometer' : 'file-text' }}"
                                style="width: 26px; height: 26px;"></i>
                        </div>
                        <div class="attendance-details">
                            <div class="attendance-type">{{ $leave->getTypeLabel() }}</div>
                            <div class="attendance-date">{{ $leave->date->format('l, d F Y') }}</div>
                            <div style="font-size: 13px; color: var(--text-muted); margin-top: 4px; line-height: 1.4;">
                                {{ Str::limit($leave->reason, 50) }}
                            </div>
                        </div>
                        <div class="attendance-time">
                            <span class="status-badge"
                                style="background: {{ $leave->status === 'approved' ? 'rgba(59, 233, 190, 0.2)' : ($leave->status === 'rejected' ? 'rgba(198, 34, 41, 0.2)' : 'rgba(245, 158, 11, 0.2)') }};
                                                   color: {{ $leave->status === 'approved' ? 'var(--secondary)' : ($leave->status === 'rejected' ? 'var(--accent-light)' : '#f59e0b') }};">
                                {{ $leave->getStatusLabel() }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i data-lucide="clipboard-list"></i>
                        <p>Belum ada pengajuan</p>
                        <span>Riwayat izin/sakit akan muncul di sini</span>
                    </div>
                @endforelse
            </div>

            @if($leaveRequests->hasPages())
                <div class="pagination">
                    {{ $leaveRequests->appends(['tab' => 'leave'])->links() }}
                </div>
            @endif
        </div>

        <style>
            .tab-btn.active {
                background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%) !important;
                color: var(--primary-dark) !important;
                box-shadow: 0 2px 10px rgba(245, 158, 11, 0.2);
            }
        </style>

        <script>
            function switchTab(tab) {
                // Update buttons
                document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
                document.getElementById('tab-' + tab).classList.add('active');

                // Update sections
                document.querySelectorAll('.history-section').forEach(section => section.style.display = 'none');
                document.getElementById('section-' + tab).style.display = 'block';

                // Persist selection via URL param if needed, but for now simple switch
                const url = new URL(window.location);
                url.searchParams.set('tab', tab);
                window.history.pushState({}, '', url);
            }

            // Check URL param on load
            document.addEventListener('DOMContentLoaded', () => {
                const urlParams = new URLSearchParams(window.location.search);
                const tab = urlParams.get('tab');
                if (tab && (tab === 'attendance' || tab === 'leave')) {
                    switchTab(tab);
                }
            });
        </script>
    </main>

    <!-- Bottom Navigation -->
    <nav class="nav-bottom">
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

        // User dropdown toggle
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
</body>

</html>