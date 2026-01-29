<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil - InternAbsen</title>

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

        /* Cards */
        .profile-card {
            background: linear-gradient(135deg, var(--card-solid) 0%, var(--primary-dark) 100%);
            border-radius: 20px;
            padding: 28px;
            margin-bottom: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-title i {
            color: var(--secondary);
            width: 22px;
            height: 22px;
        }

        .card-description {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 10px;
        }

        .form-input {
            width: 100%;
            padding: 16px 18px;
            background: var(--primary-dark);
            border: 1px solid var(--border);
            border-radius: 14px;
            color: var(--text);
            font-size: 15px;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(59, 233, 190, 0.1);
        }

        .form-input::placeholder {
            color: var(--text-muted);
        }

        .error-text {
            color: var(--accent-light);
            font-size: 12px;
            margin-top: 6px;
        }

        /* Buttons */
        .btn {
            padding: 16px 28px;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
            color: var(--primary-dark);
            box-shadow: 0 4px 15px rgba(59, 233, 190, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 233, 190, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(198, 34, 41, 0.3);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(198, 34, 41, 0.4);
        }

        .success-message {
            background: rgba(59, 233, 190, 0.15);
            color: var(--secondary);
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* User Info Card */
        .user-avatar {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            font-size: 36px;
            font-weight: 800;
            color: var(--primary-dark);
        }

        .user-role {
            display: inline-block;
            padding: 8px 16px;
            background: rgba(59, 233, 190, 0.15);
            color: var(--secondary);
            border-radius: 24px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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
            <div class="logo-icon">I</div>
            <h1>InternAbsen</h1>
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
        <h2 class="title">Profil Saya</h2>
        <p class="subtitle">Kelola informasi akun Anda</p>

        @if(session('status') === 'profile-updated')
            <div class="success-message">
                <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i>
                Profil berhasil diperbarui!
            </div>
        @endif

        @if(session('status') === 'password-updated')
            <div class="success-message">
                <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i>
                Password berhasil diperbarui!
            </div>
        @endif

        <!-- Profile Info Card -->
        <div class="profile-card" style="text-align: center;">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->display_name, 0, 1)) }}
            </div>
            <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 4px;">{{ auth()->user()->display_name }}</h3>
            <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 12px;">{{ auth()->user()->email }}</p>
            <span class="user-role">{{ auth()->user()->role }}</span>
        </div>

        <!-- Update Profile Form -->
        <div class="profile-card">
            <div class="card-title">
                <i data-lucide="user-cog"></i>
                Informasi Profil
            </div>
            <p class="card-description">Perbarui nama dan email akun Anda</p>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                <div class="form-group">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input" value="{{ old('email', $user->email) }}"
                        required>
                    @error('email')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i data-lucide="save" style="width: 18px; height: 18px;"></i>
                    Simpan Perubahan
                </button>
            </form>
        </div>

        <!-- Update Password Form -->
        <div class="profile-card">
            <div class="card-title">
                <i data-lucide="lock"></i>
                Ubah Password
            </div>
            <p class="card-description">Pastikan menggunakan password yang kuat</p>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('put')

                <div class="form-group">
                    <label class="form-label">Password Saat Ini</label>
                    <input type="password" name="current_password" class="form-input"
                        placeholder="Masukkan password saat ini">
                    @error('current_password', 'updatePassword')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-input" placeholder="Masukkan password baru">
                    @error('password', 'updatePassword')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-input"
                        placeholder="Ulangi password baru">
                    @error('password_confirmation', 'updatePassword')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i data-lucide="key" style="width: 18px; height: 18px;"></i>
                    Ubah Password
                </button>
            </form>
        </div>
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