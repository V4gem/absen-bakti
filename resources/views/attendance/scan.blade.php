<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Scan QR Code - InternAbsen</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>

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

        /* Header */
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
            color: var(--text);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-name {
            font-size: 14px;
            color: var(--text-muted);
            font-weight: 500;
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

        /* Main Content */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px 20px 30px;
        }

        .scanner-container {
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .scanner-title {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 8px;
            background: linear-gradient(135deg, var(--text) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .scanner-subtitle {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 24px;
        }

        /* Scanner Box */
        .scanner-box {
            position: relative;
            width: 100%;
            aspect-ratio: 1;
            max-width: 320px;
            margin: 0 auto 24px;
            border-radius: 24px;
            overflow: hidden;
            background: #000;
            border: 3px solid var(--border);
        }

        #reader {
            width: 100%;
            height: 100%;
        }

        #reader video {
            border-radius: 20px;
        }

        /* Scanner Frame Overlay */
        .scanner-frame {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 10;
        }

        .scanner-frame::before {
            content: '';
            position: absolute;
            inset: 40px;
            border: 2px solid var(--secondary);
            border-radius: 16px;
            animation: pulse 2s ease-in-out infinite;
        }

        .corner {
            position: absolute;
            width: 30px;
            height: 30px;
            border: 4px solid var(--secondary);
        }

        .corner.tl {
            top: 30px;
            left: 30px;
            border-right: none;
            border-bottom: none;
            border-radius: 8px 0 0 0;
        }

        .corner.tr {
            top: 30px;
            right: 30px;
            border-left: none;
            border-bottom: none;
            border-radius: 0 8px 0 0;
        }

        .corner.bl {
            bottom: 30px;
            left: 30px;
            border-right: none;
            border-top: none;
            border-radius: 0 0 0 8px;
        }

        .corner.br {
            bottom: 30px;
            right: 30px;
            border-left: none;
            border-top: none;
            border-radius: 0 0 8px 0;
        }

        .scan-line {
            position: absolute;
            left: 40px;
            right: 40px;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--secondary), transparent);
            animation: scan 2s ease-in-out infinite;
            box-shadow: 0 0 10px var(--secondary);
        }

        @keyframes scan {

            0%,
            100% {
                top: 40px;
                opacity: 1;
            }

            50% {
                top: calc(100% - 43px);
                opacity: 1;
            }
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 0.3;
            }

            50% {
                opacity: 0.6;
            }
        }

        /* Status Message */
        .status {
            padding: 14px 24px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .status.ready {
            background: rgba(59, 233, 190, 0.15);
            color: var(--secondary);
            border: 1px solid var(--border);
        }

        .status.error {
            background: rgba(198, 34, 41, 0.2);
            color: var(--accent-light);
            border: 1px solid rgba(198, 34, 41, 0.3);
        }

        /* Action Buttons */
        .actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 28px;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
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

        .btn-secondary {
            background: var(--card);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: var(--primary-light);
            border-color: var(--primary-light);
        }

        /* Success Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 19, 48, 0.9);
            backdrop-filter: blur(10px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal {
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 24px;
            padding: 40px;
            text-align: center;
            max-width: 400px;
            width: 100%;
            animation: modalPop 0.3s ease;
            border: 1px solid var(--border);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        @keyframes modalPop {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }

        .modal-icon.success {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
            box-shadow: 0 8px 30px rgba(59, 233, 190, 0.4);
        }

        .modal-icon.error {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            box-shadow: 0 8px 30px rgba(198, 34, 41, 0.4);
        }

        .modal-title {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .modal-subtitle {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 24px;
        }

        .modal-info {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 24px;
            text-align: left;
            border: 1px solid var(--border);
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--text-muted);
            font-size: 13px;
        }

        .info-value {
            font-weight: 600;
            font-size: 14px;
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

        /* Camera Permission */
        .camera-permission {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            min-height: 300px;
            color: var(--text-muted);
            text-align: center;
            padding: 20px;
        }

        .camera-permission i {
            width: 60px;
            height: 60px;
            margin-bottom: 16px;
            color: var(--secondary);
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
            <span class="user-name">{{ auth()->user()->display_name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn-sm">
                    <i data-lucide="log-out" style="width: 16px; height: 16px;"></i>
                </button>
            </form>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        <div class="scanner-container">
            <h2 class="scanner-title">Scan QR Code</h2>
            <p class="scanner-subtitle">Arahkan kamera ke QR Code untuk absensi</p>

            <div class="scanner-box">
                <div id="reader"></div>
                <div class="scanner-frame">
                    <div class="corner tl"></div>
                    <div class="corner tr"></div>
                    <div class="corner bl"></div>
                    <div class="corner br"></div>
                    <div class="scan-line"></div>
                </div>
            </div>

            <div class="status ready" id="status">
                <i data-lucide="scan" style="width: 18px; height: 18px;"></i>
                <span id="status-text">Menunggu QR Code...</span>
            </div>

            <div class="actions">
                <a href="{{ route('attendance.generate') }}" class="btn btn-primary">
                    <i data-lucide="qr-code" style="width: 20px; height: 20px;"></i>
                    Generate QR
                </a>
                <a href="{{ route('attendance.history') }}" class="btn btn-secondary">
                    <i data-lucide="history" style="width: 20px; height: 20px;"></i>
                    Riwayat
                </a>
            </div>
        </div>
    </main>

    <!-- Bottom Navigation -->
    <nav class="nav-bottom">
        <a href="{{ route('attendance.scan') }}" class="nav-item active">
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
        <a href="{{ route('profile.edit') }}" class="nav-item">
            <i data-lucide="user"></i>
            Profil
        </a>
    </nav>

    <!-- Success/Error Modal -->
    <div class="modal-overlay" id="modal">
        <div class="modal">
            <div class="modal-icon success" id="modal-icon">
                <i data-lucide="check" style="width: 40px; height: 40px; color: var(--primary-dark);"></i>
            </div>
            <h3 class="modal-title" id="modal-title">Absensi Berhasil!</h3>
            <p class="modal-subtitle" id="modal-subtitle">Data absensi telah tercatat</p>

            <div class="modal-info" id="modal-info">
                <div class="info-row">
                    <span class="info-label">Nama</span>
                    <span class="info-value" id="info-nama">-</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tipe</span>
                    <span class="info-value" id="info-tipe">-</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status</span>
                    <span class="info-value" id="info-status">-</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Waktu</span>
                    <span class="info-value" id="info-waktu">-</span>
                </div>
            </div>

            <button class="btn btn-primary" onclick="closeModal()" style="width: 100%;">
                <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i>
                Kembali ke Scan
            </button>
        </div>
    </div>

    <script>
        lucide.createIcons();

        let html5QrCode;
        let isScanning = false;

        function initScanner() {
            html5QrCode = new Html5Qrcode("reader");

            const config = {
                fps: 10,
                qrbox: { width: 220, height: 220 },
                aspectRatio: 1.0
            };

            html5QrCode.start(
                { facingMode: "environment" },
                config,
                onScanSuccess,
                onScanFailure
            ).then(() => {
                isScanning = true;
                updateStatus('ready', 'Kamera aktif. Arahkan ke QR Code...');
            }).catch(err => {
                console.error('Camera error:', err);
                updateStatus('error', 'Tidak dapat mengakses kamera');
            });
        }

        function updateStatus(type, message) {
            const status = document.getElementById('status');
            const statusText = document.getElementById('status-text');
            status.className = 'status ' + type;
            statusText.textContent = message;
        }

        async function onScanSuccess(decodedText, decodedResult) {
            if (!isScanning) return;

            // Pause scanning
            isScanning = false;
            html5QrCode.pause();

            updateStatus('ready', 'Memproses...');

            try {
                const response = await fetch('{{ route('attendance.process') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ token: decodedText })
                });

                const data = await response.json();

                if (data.success) {
                    showModal(true, data);
                } else {
                    showModal(false, data);
                }
            } catch (error) {
                console.error('Error:', error);
                showModal(false, { message: 'Terjadi kesalahan. Silakan coba lagi.' });
            }
        }

        function onScanFailure(error) {
            // Ignore scan failures (no QR detected)
        }

        function showModal(success, data) {
            const modal = document.getElementById('modal');
            const modalIcon = document.getElementById('modal-icon');
            const modalTitle = document.getElementById('modal-title');
            const modalSubtitle = document.getElementById('modal-subtitle');
            const modalInfo = document.getElementById('modal-info');

            if (success) {
                modalIcon.className = 'modal-icon success';
                modalIcon.innerHTML = '<i data-lucide="check" style="width: 40px; height: 40px; color: var(--primary-dark);"></i>';
                modalTitle.textContent = 'Absensi Berhasil!';
                modalSubtitle.textContent = data.message;
                modalInfo.style.display = 'block';

                document.getElementById('info-nama').textContent = data.data.user.nama;
                document.getElementById('info-tipe').textContent = data.data.type;
                document.getElementById('info-status').textContent = data.data.status;
                document.getElementById('info-waktu').textContent = data.data.time + ' - ' + data.data.date;
            } else {
                modalIcon.className = 'modal-icon error';
                modalIcon.innerHTML = '<i data-lucide="x" style="width: 40px; height: 40px; color: white;"></i>';
                modalTitle.textContent = 'Absensi Gagal';
                modalSubtitle.textContent = data.message;
                modalInfo.style.display = 'none';
            }

            lucide.createIcons();
            modal.classList.add('show');
        }

        function closeModal() {
            const modal = document.getElementById('modal');
            modal.classList.remove('show');

            // Resume scanning
            setTimeout(() => {
                html5QrCode.resume();
                isScanning = true;
                updateStatus('ready', 'Kamera aktif. Arahkan ke QR Code...');
            }, 500);
        }

        // Initialize scanner when page loads
        document.addEventListener('DOMContentLoaded', function () {
            initScanner();
        });
    </script>
</body>

</html>
