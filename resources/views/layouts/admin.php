<?php $flash = flash(); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ghava Laundry - Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <svg class="washer-logo" viewBox="0 0 48 48" width="48" height="48">
                <rect x="8" y="6" width="32" height="36" rx="4" fill="white" opacity="0.2"/>
                <rect x="12" y="12" width="24" height="18" rx="2" fill="none" stroke="white" stroke-width="2"/>
                <circle cx="24" cy="24" r="6" fill="none" stroke="white" stroke-width="1.5"/>
                <line x1="16" y1="32" x2="32" y2="32" stroke="white" stroke-width="1.5"/>
            </svg>
            <div>
                <h1>GHAVA</h1>
                <p>LAUNDRY</p>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="?page=dashboard" class="active">🏠 Dashboard</a>
            <a href="?page=transaksi">📋 Data Cucian</a>
            <a href="?page=transaksi">🔄 Cucian Aktif</a>
            <a href="?page=transaksi">📝 Riwayat Transaksi</a>
            <a href="?page=pelanggan">👥 Pelanggan</a>
            <a href="?page=paket">📦 Paket Laundry</a>
            <a href="?page=transaksi">📊 Laporan</a>
            <a href="?page=transaksi">⚙️ Pengaturan</a>
            <a href="?page=logout">🚪 Logout</a>
        </nav>

        <div class="sidebar-footer">
            <svg class="washer-illustration" viewBox="0 0 160 140" width="160" height="140">
                <g opacity="0.15">
                    <rect x="35" y="10" width="90" height="80" rx="6" fill="white" stroke="white" stroke-width="2"/>
                    <circle cx="80" cy="50" r="20" fill="none" stroke="white" stroke-width="2"/>
                    <ellipse cx="80" cy="100" rx="50" ry="15" fill="white"/>
                    <path d="M50 110 Q80 120 110 110" stroke="white" stroke-width="2" fill="none"/>
                </g>
            </svg>
            <p>© <?= date('Y') ?> Ghava Laundry</p>
            <small>All rights reserved.</small>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div>
                <p class="eyebrow">Dashboard</p>
                <h2>Selamat datang kembali, <?= e($_SESSION['admin']['nama_admin'] ?? 'Admin') ?></h2>
            </div>
            <div class="admin-topbar-right">
                <?php if ($_GET['page'] ?? '' === 'dashboard'): ?>
                <div class="admin-topbar-actions">
                    <a href="?page=transaksi_form" class="button primary">➕ Tambah Transaksi</a>
                    <a href="?page=transaksi" class="button ghost">🔄 Update Status</a>
                </div>
                <?php endif; ?>
                <div class="notification-bell">
                    <button class="icon-btn">🔔</button>
                    <span class="badge">1</span>
                </div>
                <div class="admin-profile">
                    <button class="profile-btn">👤 <span>Admin</span> ▼</button>
                </div>
            </div>
        </header>

        <main class="container admin-content">
            <?php if ($flash): ?>
                <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>
            <?= $content ?>
        </main>
    </div>
</div>
<script src="js/app.js"></script>
</body>
</html>
