<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil Saya - Bakti Komdigi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary: #2a3584;
            --primary-dark: #1e2760;
            --primary-light: #4a5cb8;
            --secondary: #f59e0b;
            --secondary-dark: #d97706;
            --accent: #c62229;
            --accent-light: #e84a50;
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
            max-width: 540px;
            margin: 0 auto;
            width: 100%;
        }

        .title {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 10px;
            background: linear-gradient(135deg, var(--text) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-align: center;
        }

        .subtitle {
            color: var(--text-muted);
            font-size: 15px;
            margin-bottom: 28px;
            text-align: center;
        }

        /* Profile Header Card */
        .profile-header {
            background: linear-gradient(135deg, var(--card-solid) 0%, var(--primary-dark) 100%);
            border-radius: 24px;
            padding: 32px;
            margin-bottom: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .user-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 42px;
            font-weight: 800;
            color: var(--primary-dark);
            box-shadow: 0 8px 30px rgba(59, 233, 190, 0.3);
        }

        .user-name {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .user-email {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 16px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            border-radius: 24px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-aktif {
            background: rgba(59, 233, 190, 0.15);
            color: var(--secondary);
        }

        .status-nonaktif {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
        }

        .status-selesai {
            background: rgba(96, 165, 250, 0.15);
            color: #60a5fa;
        }

        /* Info Card */
        .info-card {
            background: linear-gradient(135deg, var(--card-solid) 0%, var(--primary-dark) 100%);
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--secondary);
        }

        .card-title i {
            width: 20px;
            height: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 14px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .info-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .info-row:first-of-type {
            padding-top: 0;
        }

        .info-label {
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 500;
        }

        .info-value {
            font-weight: 600;
            font-size: 15px;
            color: var(--text);
            text-align: right;
            max-width: 60%;
        }

        .info-value.highlight {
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

        .user-dropdown-trigger .user-name-header {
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
                <span class="user-name-header">{{ auth()->user()->display_name }}</span>
                <i data-lucide="chevron-down" class="chevron"></i>
            </div>
            <div class="user-dropdown" id="userDropdown">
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
        <h2 class="title">Profil Saya</h2>
        <p class="subtitle">Informasi data diri Anda</p>

        <!-- Profile Header Card -->
        <div class="profile-header">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->display_name, 0, 1)) }}
            </div>
            <h3 class="user-name">{{ auth()->user()->display_name }}</h3>
            <p class="user-email">{{ auth()->user()->email }}</p>
            @if(auth()->user()->isIntern() && auth()->user()->intern)
                <span class="status-badge status-{{ auth()->user()->intern->status }}">
                    <i data-lucide="{{ auth()->user()->intern->status === 'aktif' ? 'check-circle' : (auth()->user()->intern->status === 'selesai' ? 'award' : 'x-circle') }}"
                        style="width: 14px; height: 14px;"></i>
                    {{ auth()->user()->intern->status_label }}
                </span>
            @endif
        </div>

        @if(auth()->user()->isIntern() && auth()->user()->intern)
            @php $intern = auth()->user()->intern; @endphp

            <!-- Personal Information -->
            <div class="info-card">
                <div class="card-title">
                    <i data-lucide="user"></i>
                    Informasi Pribadi
                </div>
                <div class="info-row">
                    <span class="info-label">Nama Lengkap</span>
                    <span class="info-value">{{ $intern->nama }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">NIM</span>
                    <span class="info-value highlight">{{ $intern->nim }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Jenis Kelamin</span>
                    <span class="info-value">{{ $intern->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                </div>
                @if($intern->telepon)
                    <div class="info-row">
                        <span class="info-label">No. Telepon</span>
                        <span class="info-value">{{ $intern->telepon }}</span>
                    </div>
                @endif
                @if($intern->alamat)
                    <div class="info-row">
                        <span class="info-label">Alamat</span>
                        <span class="info-value">{{ $intern->alamat }}</span>
                    </div>
                @endif
            </div>

            <!-- Internship Information -->
            <div class="info-card">
                <div class="card-title">
                    <i data-lucide="briefcase"></i>
                    Informasi Magang
                </div>
                <div class="info-row">
                    <span class="info-label">Divisi</span>
                    <span class="info-value highlight">{{ $intern->divisi }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Institusi</span>
                    <span class="info-value">{{ $intern->institusi ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Periode Magang</span>
                    <span class="info-value">{{ $intern->periode_label }}</span>
                </div>
                @if($intern->pembimbing)
                    <div class="info-row">
                        <span class="info-label">Pembimbing</span>
                        <span class="info-value">{{ $intern->pembimbing }}</span>
                    </div>
                @endif
            </div>

            <!-- Account Information -->
            <div class="info-card">
                <div class="card-title">
                    <i data-lucide="shield"></i>
                    Informasi Akun
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ auth()->user()->email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Role</span>
                    <span class="info-value highlight">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Bergabung Sejak</span>
                    <span class="info-value">{{ auth()->user()->created_at->format('d M Y') }}</span>
                </div>
            </div>
        @else
            <!-- Non-Intern User -->
            <div class="info-card">
                <div class="card-title">
                    <i data-lucide="shield"></i>
                    Informasi Akun
                </div>
                <div class="info-row">
                    <span class="info-label">Nama</span>
                    <span class="info-value">{{ auth()->user()->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ auth()->user()->email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Role</span>
                    <span class="info-value highlight">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Bergabung Sejak</span>
                    <span class="info-value">{{ auth()->user()->created_at->format('d M Y') }}</span>
                </div>
            </div>
        @endif
    </main>

    <!-- Bottom Navigation -->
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