<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Generate QR Code - Bakti Komdigi</title>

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
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 20px 30px;
        }

        .qr-container {
            width: 100%;
            max-width: 480px;
            text-align: center;
        }

        .title {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 10px;
            background: linear-gradient(135deg, var(--text) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .subtitle {
            color: var(--text-muted);
            font-size: 15px;
            margin-bottom: 28px;
        }

        /* Type Selector */
        .type-selector {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }

        .type-btn {
            flex: 1;
            padding: 22px;
            border-radius: 16px;
            border: 2px solid var(--border);
            background: var(--card);
            color: var(--text);
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .type-btn.active {
            border-color: var(--secondary);
            background: rgba(59, 233, 190, 0.15);
        }

        .type-btn i {
            width: 26px;
            height: 26px;
        }

        .type-btn.active i {
            color: var(--secondary);
        }

        /* QR Display Box */
        .qr-box {
            background: linear-gradient(180deg, var(--card-solid) 0%, var(--primary-dark) 100%);
            border-radius: 28px;
            padding: 36px;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .qr-code {
            background: white;
            border-radius: 20px;
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
        }

        .qr-code svg {
            width: 220px;
            height: 220px;
        }

        /* Timer */
        .timer {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 24px;
            background: rgba(59, 233, 190, 0.1);
            border-radius: 12px;
            color: var(--secondary);
            font-weight: 700;
            font-size: 16px;
            border: 1px solid var(--border);
        }

        .timer.warning {
            background: rgba(198, 34, 41, 0.15);
            color: var(--accent-light);
            border-color: rgba(198, 34, 41, 0.3);
            animation: pulse 1s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.02);
            }
        }

        /* Expired State */
        .expired-overlay {
            display: none;
            position: absolute;
            inset: 0;
            background: rgba(15, 19, 48, 0.95);
            backdrop-filter: blur(4px);
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }

        .expired-overlay.show {
            display: flex;
        }

        .expired-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            box-shadow: 0 8px 30px rgba(198, 34, 41, 0.4);
        }

        .expired-icon i {
            color: white;
            width: 32px;
            height: 32px;
        }

        .expired-text {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        /* Buttons */
        .btn {
            width: 100%;
            padding: 16px 28px;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
            color: var(--primary-dark);
            box-shadow: 0 4px 20px rgba(59, 233, 190, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(59, 233, 190, 0.4);
        }

        .btn-primary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        /* Info Card */
        .user-info {
            background: var(--card);
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 28px;
            text-align: left;
            border: 1px solid var(--border);
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 14px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--text-muted);
            font-size: 14px;
        }

        .info-value {
            font-weight: 600;
            font-size: 15px;
            color: var(--secondary);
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

        .loading {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .spinner {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(0, 0, 0, 0.2);
            border-top-color: var(--primary-dark);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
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

@php
    $isWeekend = now()->isWeekend();
    $dayName = now()->locale('id')->isoFormat('dddd');
@endphp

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

    @if($isWeekend)
        <!-- Weekend Popup Modal -->
        <div id="weekendModal"
            style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); display: flex; align-items: center; justify-content: center; z-index: 9999; backdrop-filter: blur(10px);">
            <div
                style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); border-radius: 24px; padding: 40px; max-width: 400px; text-align: center; border: 2px solid var(--border); box-shadow: 0 20px 60px rgba(0,0,0,0.5);">
                <div
                    style="width: 80px; height: 80px; background: rgba(245, 158, 11, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px;">
                    <i data-lucide="calendar-off" style="width: 40px; height: 40px; color: var(--secondary);"></i>
                </div>
                <h2 style="font-size: 24px; font-weight: 700; margin-bottom: 12px; color: white;">Hari Libur</h2>
                <p style="color: var(--text-muted); font-size: 15px; line-height: 1.6; margin-bottom: 24px;">
                    Hari ini adalah <strong style="color: var(--secondary);">{{ $dayName }}</strong>.<br>
                    Tidak dapat melakukan absensi di hari libur.
                </p>
                <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 24px;">
                    Selamat beristirahat! 🎉
                </p>
                <button onclick="document.getElementById('weekendModal').style.display='none'"
                    style="background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%); color: var(--primary-dark); padding: 14px 32px; border-radius: 12px; border: none; font-weight: 700; font-size: 15px; cursor: pointer;">
                    Mengerti
                </button>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="main">
        <div class="qr-container">
            <h2 class="title">Generate QR Code</h2>
            <p class="subtitle">Pilih tipe absensi dan tunjukkan QR ke scanner</p>

            <!-- Type Selector -->
            <div class="type-selector">
                <button class="type-btn {{ $type === 'masuk' ? 'active' : '' }}" onclick="changeType('masuk')"
                    id="btn-masuk">
                    <i data-lucide="log-in"></i>
                    Masuk
                </button>
                <button class="type-btn {{ $type === 'pulang' ? 'active' : '' }}" onclick="changeType('pulang')"
                    id="btn-pulang">
                    <i data-lucide="log-out"></i>
                    Pulang
                </button>
                <a href="{{ route('leave.create') }}" class="type-btn" style="text-decoration: none;">
                    <i data-lucide="file-clock"></i>
                    Izin/Sakit
                </a>
            </div>

            <!-- User Info -->
            <div class="user-info">
                <div class="info-row">
                    <span class="info-label">Nama</span>
                    <span class="info-value">{{ auth()->user()->display_name }}</span>
                </div>
                @if(auth()->user()->isIntern() && auth()->user()->intern)
                    <div class="info-row">
                        <span class="info-label">NIM</span>
                        <span class="info-value">{{ auth()->user()->intern->nim }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Divisi</span>
                        <span class="info-value">{{ auth()->user()->intern->divisi }}</span>
                    </div>
                    @if(auth()->user()->intern->institusi)
                        <div class="info-row">
                            <span class="info-label">Institusi</span>
                            <span class="info-value">{{ auth()->user()->intern->institusi }}</span>
                        </div>
                    @endif
                @endif
            </div>

            <!-- QR Code Display -->
            <div class="qr-box" id="qr-box">
                <div class="qr-code" id="qr-code">
                    {!! $qrImage !!}
                </div>

                <div class="timer" id="timer">
                    <i data-lucide="clock" style="width: 20px; height: 20px;"></i>
                    <span id="timer-text">05:00</span>
                </div>

                <div class="expired-overlay" id="expired-overlay">
                    <div class="expired-icon">
                        <i data-lucide="x"></i>
                    </div>
                    <span class="expired-text">QR Code Expired</span>
                    <button class="btn btn-primary" style="width: auto; padding: 14px 28px;" onclick="refreshQR()">
                        <i data-lucide="refresh-cw" style="width: 18px; height: 18px;"></i>
                        Generate Baru
                    </button>
                </div>
            </div>

            <!-- Refresh Button -->
            <button class="btn btn-primary" id="refresh-btn" onclick="refreshQR()">
                <i data-lucide="refresh-cw" style="width: 20px; height: 20px;"></i>
                Refresh QR Code
            </button>
        </div>
    </main>

    <!-- Bottom Navigation -->
    <nav class="nav-bottom">
        <a href="{{ route('attendance.generate') }}" class="nav-item active">
            <i data-lucide="qr-code"></i>
            Generate
        </a>
        <a href="{{ route('attendance.history') }}" class="nav-item">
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

        let remainingSeconds = {{ $remainingSeconds }};
        let currentType = '{{ $type }}';
        let timerInterval;

        function startTimer() {
            const timerEl = document.getElementById('timer');
            const timerText = document.getElementById('timer-text');
            const expiredOverlay = document.getElementById('expired-overlay');

            timerInterval = setInterval(() => {
                remainingSeconds--;

                if (remainingSeconds <= 0) {
                    clearInterval(timerInterval);
                    expiredOverlay.classList.add('show');
                    timerText.textContent = '00:00';
                    return;
                }

                const minutes = Math.floor(remainingSeconds / 60);
                const seconds = remainingSeconds % 60;
                timerText.textContent =
                    String(minutes).padStart(2, '0') + ':' +
                    String(seconds).padStart(2, '0');

                if (remainingSeconds <= 60) {
                    timerEl.classList.add('warning');
                }
            }, 1000);
        }

        function changeType(type) {
            currentType = type;
            window.location.href = '{{ route('attendance.generate') }}?type=' + type;
        }

        async function refreshQR() {
            const refreshBtn = document.getElementById('refresh-btn');
            const qrCode = document.getElementById('qr-code');
            const expiredOverlay = document.getElementById('expired-overlay');
            const timerEl = document.getElementById('timer');

            refreshBtn.disabled = true;
            refreshBtn.innerHTML = '<span class="loading"><span class="spinner"></span> Generating...</span>';

            try {
                const response = await fetch('{{ route('attendance.qr.refresh') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ type: currentType })
                });

                // Check if response is OK
                if (!response.ok) {
                    const errorText = await response.text();
                    console.error('Server error:', response.status, errorText);
                    alert('Error: ' + response.status + ' - Gagal refresh QR Code');
                    return;
                }

                const data = await response.json();
                console.log('Response data:', data);

                if (data.success && data.qr_image) {
                    qrCode.innerHTML = data.qr_image;
                    remainingSeconds = data.remaining_seconds;
                    expiredOverlay.classList.remove('show');
                    timerEl.classList.remove('warning');

                    clearInterval(timerInterval);
                    startTimer();
                } else {
                    console.error('Invalid response:', data);
                    alert('QR Code tidak dapat di-generate. Silakan refresh halaman.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan. Silakan coba lagi.');
            } finally {
                refreshBtn.disabled = false;
                refreshBtn.innerHTML = '<i data-lucide="refresh-cw" style="width: 20px; height: 20px;"></i> Refresh QR Code';
                lucide.createIcons();
            }
        }

        // Start timer on page load
        document.addEventListener('DOMContentLoaded', function () {
            startTimer();
        });
    </script>
</body>

</html>