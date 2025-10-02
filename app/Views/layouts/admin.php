<!DOCTYPE html>
<html lang="<?= currentLocale() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? __('admin.admin_panel') . ' - ' . config('app.name') ?></title>
    <meta name="robots" content="noindex, nofollow">

    <!-- Favicon -->
    <link rel="icon" href="<?= asset('img/favicon.ico') ?>">

    <!-- Leaflet CSS for maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <?= $additionalCss ?? '' ?>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f5f6fa;
            color: #2c3e50;
            line-height: 1.6;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Admin Sidebar */
        .admin-sidebar {
            width: 260px;
            background: #1e272e;
            color: #fff;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s;
            z-index: 1000;
        }

        .admin-sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .admin-sidebar::-webkit-scrollbar-track {
            background: #151b21;
        }

        .admin-sidebar::-webkit-scrollbar-thumb {
            background: #3d4c58;
            border-radius: 3px;
        }

        .admin-logo {
            padding: 25px 20px;
            background: #151b21;
            border-bottom: 2px solid #2d3a45;
        }

        .admin-logo h2 {
            font-size: 20px;
            font-weight: 600;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-logo h2::before {
            content: '🛡️';
            font-size: 24px;
        }

        .admin-nav {
            padding: 20px 0;
        }

        .admin-nav-section {
            margin-bottom: 25px;
        }

        .admin-nav-label {
            padding: 0 20px 10px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #7f8c8d;
            font-weight: 600;
        }

        .admin-nav a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #b8c5d0;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
            position: relative;
        }

        .admin-nav a:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            padding-left: 25px;
        }

        .admin-nav a.active {
            background: linear-gradient(90deg, rgba(52, 152, 219, 0.2), transparent);
            color: #fff;
            border-left-color: #3498db;
        }

        .admin-nav a .icon {
            margin-right: 12px;
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        .admin-nav a .badge {
            margin-left: auto;
            background: #e74c3c;
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 600;
        }

        .admin-user-info {
            padding: 20px;
            background: #151b21;
            border-top: 2px solid #2d3a45;
            margin-top: auto;
        }

        .admin-user-info .user-details {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .admin-user-info .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #3498db;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .admin-user-info .user-name {
            flex: 1;
            font-size: 14px;
            font-weight: 600;
        }

        .admin-user-info .user-role {
            font-size: 12px;
            color: #7f8c8d;
        }

        .admin-logout {
            display: block;
            padding: 10px;
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
            text-align: center;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s;
        }

        .admin-logout:hover {
            background: #e74c3c;
            color: white;
        }

        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: 260px;
            min-height: 100vh;
        }

        /* Top Header */
        .admin-header {
            background: #fff;
            padding: 20px 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .admin-header-left h1 {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .admin-breadcrumb {
            font-size: 14px;
            color: #7f8c8d;
        }

        .admin-breadcrumb a {
            color: #3498db;
            text-decoration: none;
        }

        .admin-breadcrumb a:hover {
            text-decoration: underline;
        }

        .admin-header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .admin-header-stats {
            display: flex;
            gap: 20px;
            padding-right: 20px;
            border-right: 1px solid #e0e0e0;
        }

        .admin-header-stat {
            text-align: center;
        }

        .admin-header-stat-value {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
        }

        .admin-header-stat-label {
            font-size: 12px;
            color: #7f8c8d;
        }

        /* Content Area */
        .admin-content {
            padding: 30px;
        }

        /* Flash Messages */
        .alert {
            padding: 15px 20px;
            margin: 20px 30px;
            border-radius: 8px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border-left: 4px solid #ffc107;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border-left: 4px solid #17a2b8;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-warning {
            background: #f39c12;
            color: white;
        }

        .btn-warning:hover {
            background: #e67e22;
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #3498db;
            color: #3498db;
        }

        .btn-outline:hover {
            background: #3498db;
            color: white;
        }

        .btn-sm {
            padding: 6px 14px;
            font-size: 13px;
        }

        /* Language Switcher */
        .lang-switcher {
            display: flex;
            gap: 5px;
            background: #f0f0f0;
            padding: 4px;
            border-radius: 6px;
        }

        .lang-switcher a {
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            color: #666;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .lang-switcher a:hover {
            background: #e0e0e0;
        }

        .lang-switcher a.active {
            background: #3498db;
            color: white;
        }

        /* Mobile Toggle */
        .mobile-toggle {
            display: none;
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 20px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.active {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
            }

            .mobile-toggle {
                display: block;
            }

            .admin-header-stats {
                display: none;
            }

            .admin-content {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .admin-header {
                padding: 15px 20px;
            }

            .admin-header-left h1 {
                font-size: 20px;
            }

            .admin-content {
                padding: 15px;
            }

            .alert {
                margin: 15px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Admin Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="admin-logo">
                <h2><?= __('admin.admin_panel') ?></h2>
            </div>

            <nav class="admin-nav">
                <div class="admin-nav-section">
                    <div class="admin-nav-label"><?= __('admin.dashboard') ?></div>
                    <a href="<?= url('/admin') ?>" class="<?= ($currentPage ?? '') == 'dashboard' ? 'active' : '' ?>">
                        <span class="icon">📊</span>
                        <?= __('admin.overview') ?>
                    </a>
                </div>

                <div class="admin-nav-section">
                    <div class="admin-nav-label"><?= __('admin.management') ?></div>
                    <a href="<?= url('/admin/properties') ?>" class="<?= ($currentPage ?? '') == 'properties' ? 'active' : '' ?>">
                        <span class="icon">🏠</span>
                        <?= __('admin.properties') ?>
                        <?php if (isset($pending_properties) && $pending_properties > 0): ?>
                            <span class="badge"><?= $pending_properties ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= url('/admin/users') ?>" class="<?= ($currentPage ?? '') == 'users' ? 'active' : '' ?>">
                        <span class="icon">👥</span>
                        <?= __('admin.users') ?>
                    </a>
                    <a href="<?= url('/admin/agencies') ?>" class="<?= ($currentPage ?? '') == 'agencies' ? 'active' : '' ?>">
                        <span class="icon">🏢</span>
                        <?= __('admin.agencies') ?>
                    </a>
                </div>

                <div class="admin-nav-section">
                    <div class="admin-nav-label"><?= __('admin.system') ?></div>
                    <a href="<?= url('/admin/settings') ?>" class="<?= ($currentPage ?? '') == 'settings' ? 'active' : '' ?>">
                        <span class="icon">⚙️</span>
                        <?= __('admin.settings') ?>
                    </a>
                    <a href="<?= url('/') ?>" target="_blank">
                        <span class="icon">🌐</span>
                        <?= __('admin.view_site') ?>
                    </a>
                </div>
            </nav>

            <div class="admin-user-info">
                <div class="user-details">
                    <div class="user-avatar">👤</div>
                    <div>
                        <div class="user-name"><?= esc($adminUser['name'] ?? 'Admin') ?></div>
                        <div class="user-role"><?= __('admin.administrator') ?></div>
                    </div>
                </div>
                <a href="<?= url('/logout') ?>" class="admin-logout">
                    🚪 <?= __('common.logout') ?>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="admin-main">
            <!-- Top Header -->
            <header class="admin-header">
                <div class="admin-header-left">
                    <button class="mobile-toggle" onclick="toggleSidebar()">☰</button>
                    <h1><?= $pageTitle ?? __('admin.admin_panel') ?></h1>
                    <?php if (isset($breadcrumb)): ?>
                        <div class="admin-breadcrumb"><?= $breadcrumb ?></div>
                    <?php endif; ?>
                </div>
                <div class="admin-header-right">
                    <?php if (isset($headerStats)): ?>
                        <div class="admin-header-stats">
                            <?php foreach ($headerStats as $stat): ?>
                                <div class="admin-header-stat">
                                    <div class="admin-header-stat-value"><?= $stat['value'] ?></div>
                                    <div class="admin-header-stat-label"><?= $stat['label'] ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Language Switcher -->
                    <div class="lang-switcher">
                        <a href="?lang=tr" class="<?= currentLocale() == 'tr' ? 'active' : '' ?>">TR</a>
                        <a href="?lang=en" class="<?= currentLocale() == 'en' ? 'active' : '' ?>">EN</a>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            <?php if (flash('success')): ?>
                <div class="alert alert-success">✓ <?= esc(flash('success')) ?></div>
            <?php endif; ?>
            <?php if (flash('error')): ?>
                <div class="alert alert-error">✗ <?= esc(flash('error')) ?></div>
            <?php endif; ?>
            <?php if (flash('warning')): ?>
                <div class="alert alert-warning">⚠ <?= esc(flash('warning')) ?></div>
            <?php endif; ?>
            <?php if (flash('info')): ?>
                <div class="alert alert-info">ℹ <?= esc(flash('info')) ?></div>
            <?php endif; ?>

            <!-- Page Content -->
            <main class="admin-content">
                <?= $content ?>
            </main>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        function toggleSidebar() {
            document.getElementById('adminSidebar').classList.toggle('active');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('adminSidebar');
            const toggle = document.querySelector('.mobile-toggle');

            if (window.innerWidth <= 992) {
                if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
    </script>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <?= $additionalJs ?? '' ?>
</body>
</html>
