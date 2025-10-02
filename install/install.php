<?php
/**
 * LoteIron Installation Wizard
 * 4-step installation process
 */

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if already installed
if (file_exists(__DIR__ . '/../install.lock')) {
    die('Installation is locked. To reinstall, delete the install.lock file from the root directory.');
}

// Determine current step
$step = $_GET['step'] ?? 1;
$step = (int)$step;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($step) {
        case 2:
            handleDatabaseStep();
            break;
        case 3:
            handleSiteConfigStep();
            break;
        case 4:
            handleFinalizationStep();
            break;
    }
}

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LoteIron Kurulum Sihirbazı</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); overflow: hidden; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
        .header h1 { font-size: 32px; margin-bottom: 10px; }
        .steps { display: flex; justify-content: space-around; padding: 20px; background: #f8f9fa; border-bottom: 1px solid #e0e0e0; }
        .step-item { flex: 1; text-align: center; padding: 10px; position: relative; }
        .step-item.active { color: #667eea; font-weight: bold; }
        .step-item.completed { color: #28a745; }
        .step-item:not(:last-child)::after { content: ''; position: absolute; right: -50%; top: 50%; width: 100%; height: 2px; background: #e0e0e0; z-index: -1; }
        .content { padding: 40px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #667eea; }
        .form-group small { display: block; margin-top: 5px; color: #666; font-size: 12px; }
        .btn { padding: 12px 30px; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; transition: all 0.3s; }
        .btn-primary { background: #667eea; color: white; }
        .btn-primary:hover { background: #5568d3; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-actions { display: flex; justify-content: space-between; margin-top: 30px; }
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-warning { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .requirements-table { width: 100%; border-collapse: collapse; }
        .requirements-table td { padding: 12px; border-bottom: 1px solid #e0e0e0; }
        .requirements-table tr:last-child td { border-bottom: none; }
        .check-pass { color: #28a745; font-weight: bold; }
        .check-fail { color: #dc3545; font-weight: bold; }
        .spinner { border: 3px solid #f3f3f3; border-top: 3px solid #667eea; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 20px auto; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .info-box { background: #e7f3ff; padding: 15px; border-left: 4px solid #2196F3; margin: 20px 0; border-radius: 4px; }
        .checkbox-group { display: flex; align-items: center; }
        .checkbox-group input { width: auto; margin-right: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏡 LoteIron</h1>
            <p>Emlak Platformu Kurulum Sihirbazı</p>
        </div>

        <div class="steps">
            <div class="step-item <?= $step >= 1 ? ($step == 1 ? 'active' : 'completed') : '' ?>">
                1. Sistem Kontrolü
            </div>
            <div class="step-item <?= $step >= 2 ? ($step == 2 ? 'active' : 'completed') : '' ?>">
                2. Veritabanı
            </div>
            <div class="step-item <?= $step >= 3 ? ($step == 3 ? 'active' : 'completed') : '' ?>">
                3. Site Ayarları
            </div>
            <div class="step-item <?= $step >= 4 ? ($step == 4 ? 'active' : 'completed') : '' ?>">
                4. Tamamlama
            </div>
        </div>

        <div class="content">
            <?php
            switch ($step) {
                case 1:
                    renderStep1();
                    break;
                case 2:
                    renderStep2();
                    break;
                case 3:
                    renderStep3();
                    break;
                case 4:
                    renderStep4();
                    break;
            }
            ?>
        </div>
    </div>
</body>
</html>

<?php
// Step 1: System Requirements Check
function renderStep1() {
    $requirements = checkRequirements();
    $allPassed = !in_array(false, array_column($requirements, 'status'));
    ?>
    <h2>Sistem Gereksinimleri Kontrolü</h2>
    <p>Sunucunuzun tüm gereksinimleri karşıladığından emin olalım.</p>

    <table class="requirements-table" style="margin-top: 20px;">
        <?php foreach ($requirements as $req): ?>
            <tr>
                <td><?= $req['name'] ?></td>
                <td style="text-align: right;">
                    <span class="<?= $req['status'] ? 'check-pass' : 'check-fail' ?>">
                        <?= $req['status'] ? '✓ Geçti' : '✗ Başarısız' ?>
                    </span>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php if (!$allPassed): ?>
        <div class="alert alert-danger" style="margin-top: 20px;">
            <strong>Uyarı!</strong> Bazı gereksinimler karşılanmadı. Lütfen sunucu yapılandırmanızı kontrol edin.
        </div>
    <?php endif; ?>

    <div class="btn-actions">
        <div></div>
        <a href="?step=2" class="btn btn-primary" <?= !$allPassed ? 'style="opacity:0.5;pointer-events:none;"' : '' ?>>
            Devam Et →
        </a>
    </div>
    <?php
}

// Step 2: Database Configuration
function renderStep2() {
    $error = $_SESSION['install_error'] ?? null;
    unset($_SESSION['install_error']);
    ?>
    <h2>Veritabanı Yapılandırması</h2>
    <p>Veritabanı bağlantı bilgilerinizi girin.</p>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Veritabanı Sunucusu</label>
            <input type="text" name="db_host" value="localhost" required>
            <small>Genellikle "localhost" olarak bırakılır</small>
        </div>

        <div class="form-group">
            <label>Port</label>
            <input type="number" name="db_port" value="3306" required>
        </div>

        <div class="form-group">
            <label>Veritabanı Adı</label>
            <input type="text" name="db_name" required>
            <small>Veritabanı önceden oluşturulmuş olmalıdır</small>
        </div>

        <div class="form-group">
            <label>Kullanıcı Adı</label>
            <input type="text" name="db_user" required>
        </div>

        <div class="form-group">
            <label>Parola</label>
            <input type="password" name="db_pass">
        </div>

        <div class="info-box">
            <strong>💡 İpucu:</strong> Veritabanı kullanıcınızın CREATE, ALTER, DROP, INSERT, UPDATE, DELETE yetkilerine sahip olması gerekir.
        </div>

        <div class="btn-actions">
            <a href="?step=1" class="btn btn-secondary">← Geri</a>
            <button type="submit" class="btn btn-primary">Bağlantıyı Test Et & Devam →</button>
        </div>
    </form>
    <?php
}

// Step 3: Site Configuration
function renderStep3() {
    $error = $_SESSION['install_error'] ?? null;
    unset($_SESSION['install_error']);
    ?>
    <h2>Site ve Yönetici Ayarları</h2>
    <p>Site bilgilerinizi ve yönetici hesabınızı oluşturun.</p>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <h3 style="margin-bottom: 15px;">Site Bilgileri</h3>

        <div class="form-group">
            <label>Site Adı</label>
            <input type="text" name="site_name" value="LoteIron" required>
        </div>

        <div class="form-group">
            <label>Site URL</label>
            <input type="url" name="site_url" value="<?= getCurrentUrl() ?>" required>
            <small>Örnek: https://www.siteadi.com</small>
        </div>

        <div class="form-group">
            <label>Varsayılan Dil</label>
            <select name="default_locale" required>
                <option value="tr">Türkçe</option>
                <option value="en">English</option>
            </select>
        </div>

        <hr style="margin: 30px 0;">
        <h3 style="margin-bottom: 15px;">Yönetici Hesabı</h3>

        <div class="form-group">
            <label>Yönetici Adı</label>
            <input type="text" name="admin_name" required>
        </div>

        <div class="form-group">
            <label>E-posta</label>
            <input type="email" name="admin_email" required>
        </div>

        <div class="form-group">
            <label>Parola</label>
            <input type="password" name="admin_password" required minlength="8">
            <small>En az 8 karakter olmalıdır</small>
        </div>

        <div class="form-group">
            <label>Parola (Tekrar)</label>
            <input type="password" name="admin_password_confirm" required minlength="8">
        </div>

        <hr style="margin: 30px 0;">
        <h3 style="margin-bottom: 15px;">SMTP Ayarları (Opsiyonel)</h3>

        <div class="form-group">
            <label>SMTP Sunucu</label>
            <input type="text" name="smtp_host" placeholder="smtp.gmail.com">
        </div>

        <div class="form-group">
            <label>SMTP Port</label>
            <input type="number" name="smtp_port" value="587">
        </div>

        <div class="form-group">
            <label>SMTP Kullanıcı</label>
            <input type="text" name="smtp_user">
        </div>

        <div class="form-group">
            <label>SMTP Parola</label>
            <input type="password" name="smtp_pass">
        </div>

        <div class="form-group">
            <label>Şifreleme</label>
            <select name="smtp_encryption">
                <option value="">Yok</option>
                <option value="tls" selected>TLS</option>
                <option value="ssl">SSL</option>
            </select>
        </div>

        <div class="btn-actions">
            <a href="?step=2" class="btn btn-secondary">← Geri</a>
            <button type="submit" class="btn btn-primary">Devam Et →</button>
        </div>
    </form>
    <?php
}

// Step 4: Finalization
function renderStep4() {
    if (!isset($_SESSION['install_completed'])) {
        header('Location: ?step=1');
        exit;
    }
    ?>
    <div style="text-align: center;">
        <h2 style="color: #28a745; font-size: 48px; margin-bottom: 20px;">✓</h2>
        <h2>Kurulum Tamamlandı!</h2>
        <p style="margin: 20px 0;">LoteIron başarıyla kuruldu. Şimdi yönetim paneline giriş yapabilirsiniz.</p>

        <div class="alert alert-success" style="text-align: left; margin: 30px 0;">
            <strong>Demo Giriş Bilgileri:</strong><br><br>
            <strong>Admin:</strong><br>
            E-posta: <?= htmlspecialchars($_SESSION['admin_email']) ?><br>
            Parola: ******<br><br>
            <small>Güvenlik için install klasörünü sunucunuzdan silin.</small>
        </div>

        <div class="info-box" style="text-align: left;">
            <strong>📝 Önemli Notlar:</strong>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li>Dosya izinlerini kontrol edin (storage, uploads klasörleri yazılabilir olmalı)</li>
                <li>Cron job'ları yapılandırın (sitemap, temizlik görevleri için)</li>
                <li>SSL sertifikası yükleyin (güvenli bağlantı için)</li>
                <li>SMTP ayarlarınızı test edin</li>
            </ul>
        </div>

        <div style="margin-top: 40px;">
            <a href="../public/" class="btn btn-primary" style="margin-right: 10px;">Ana Sayfaya Git</a>
            <a href="../public/admin" class="btn btn-success">Yönetim Paneli</a>
        </div>
    </div>
    <?php
}

// Helper Functions
function checkRequirements() {
    return [
        ['name' => 'PHP 8.1+', 'status' => version_compare(PHP_VERSION, '8.1.0', '>=')],
        ['name' => 'PDO Extension', 'status' => extension_loaded('pdo')],
        ['name' => 'PDO MySQL Driver', 'status' => extension_loaded('pdo_mysql')],
        ['name' => 'GD Extension', 'status' => extension_loaded('gd')],
        ['name' => 'MBString Extension', 'status' => extension_loaded('mbstring')],
        ['name' => 'JSON Extension', 'status' => extension_loaded('json')],
        ['name' => 'cURL Extension', 'status' => extension_loaded('curl')],
        ['name' => 'OpenSSL Extension', 'status' => extension_loaded('openssl')],
        ['name' => 'FileInfo Extension', 'status' => extension_loaded('fileinfo')],
        ['name' => 'storage/ Writable', 'status' => is_writable(__DIR__ . '/../storage')],
        ['name' => 'config.php Writable', 'status' => is_writable(__DIR__ . '/..')],
    ];
}

function getCurrentUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    $path = dirname(dirname($_SERVER['REQUEST_URI']));
    return rtrim($protocol . $host . $path, '/');
}

function handleDatabaseStep() {
    try {
        $host = $_POST['db_host'];
        $port = $_POST['db_port'];
        $dbname = $_POST['db_name'];
        $user = $_POST['db_user'];
        $pass = $_POST['db_pass'];

        // Test connection
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        // Import schema
        $schema = file_get_contents(__DIR__ . '/schema.sql');
        $pdo->exec($schema);

        // Import seeds
        $seeds = file_get_contents(__DIR__ . '/seeds.sql');
        $pdo->exec($seeds);

        // Store DB config in session
        $_SESSION['db_config'] = [
            'host' => $host,
            'port' => $port,
            'database' => $dbname,
            'username' => $user,
            'password' => $pass,
        ];

        header('Location: ?step=3');
        exit;
    } catch (Exception $e) {
        $_SESSION['install_error'] = 'Veritabanı hatası: ' . $e->getMessage();
        header('Location: ?step=2');
        exit;
    }
}

function handleSiteConfigStep() {
    try {
        // Validate passwords match
        if ($_POST['admin_password'] !== $_POST['admin_password_confirm']) {
            throw new Exception('Parolalar eşleşmiyor');
        }

        // Create config file
        $configContent = generateConfigFile();
        file_put_contents(__DIR__ . '/../config.php', $configContent);

        // Create admin user
        $dsn = "mysql:host={$_SESSION['db_config']['host']};port={$_SESSION['db_config']['port']};dbname={$_SESSION['db_config']['database']};charset=utf8mb4";
        $pdo = new PDO($dsn, $_SESSION['db_config']['username'], $_SESSION['db_config']['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        $hashedPassword = password_hash($_POST['admin_password'], PASSWORD_ARGON2ID);
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE role = 'admin' LIMIT 1");
        $stmt->execute([$_POST['admin_name'], $_POST['admin_email'], $hashedPassword]);

        // Create install.lock
        file_put_contents(__DIR__ . '/../install.lock', date('Y-m-d H:i:s'));

        $_SESSION['install_completed'] = true;
        $_SESSION['admin_email'] = $_POST['admin_email'];

        header('Location: ?step=4');
        exit;
    } catch (Exception $e) {
        $_SESSION['install_error'] = $e->getMessage();
        header('Location: ?step=3');
        exit;
    }
}

function generateConfigFile() {
    $db = $_SESSION['db_config'];
    $siteUrl = $_POST['site_url'];
    $siteName = $_POST['site_name'];
    $locale = $_POST['default_locale'];
    $smtpHost = $_POST['smtp_host'] ?? '';
    $smtpPort = $_POST['smtp_port'] ?? 587;
    $smtpUser = $_POST['smtp_user'] ?? '';
    $smtpPass = $_POST['smtp_pass'] ?? '';
    $smtpEncryption = $_POST['smtp_encryption'] ?? 'tls';

    return <<<PHP
<?php
return [
    'app' => [
        'name' => '{$siteName}',
        'url' => '{$siteUrl}',
        'env' => 'production',
        'debug' => false,
        'timezone' => 'Europe/Istanbul',
        'locale' => '{$locale}',
        'fallback_locale' => 'en',
    ],
    'database' => [
        'host' => '{$db['host']}',
        'port' => {$db['port']},
        'database' => '{$db['database']}',
        'username' => '{$db['username']}',
        'password' => '{$db['password']}',
        'charset' => 'utf8mb4',
    ],
    'mail' => [
        'host' => '{$smtpHost}',
        'port' => {$smtpPort},
        'username' => '{$smtpUser}',
        'password' => '{$smtpPass}',
        'encryption' => '{$smtpEncryption}',
        'from' => 'noreply@loteiron.com.tr',
        'from_name' => '{$siteName}',
    ],
    'cache' => [
        'enabled' => true,
        'driver' => 'file',
        'ttl' => 3600,
    ],
    'session' => [
        'lifetime' => 120,
        'secure' => false,
        'http_only' => true,
    ],
    'upload' => [
        'max_size' => 10485760,
        'allowed_types' => ['image/jpeg', 'image/png', 'image/webp'],
        'path' => __DIR__ . '/public/assets/uploads/',
    ],
    'pagination' => [
        'per_page' => 20,
    ],
    'map' => [
        'default_lat' => 41.0082,
        'default_lng' => 28.9784,
        'default_zoom' => 12,
    ],
    'geocoding' => [
        'provider' => 'nominatim',
        'user_agent' => '{$siteName}/1.0',
        'throttle' => 1,
    ],
    'watermark' => [
        'enabled' => false,
        'text' => '{$siteName}',
        'font_size' => 20,
        'opacity' => 50,
    ],
    'seo' => [
        'site_name' => '{$siteName}',
        'site_description' => 'Türkiye\'nin Emlak Platformu',
        'site_keywords' => 'emlak, gayrimenkul, satılık, kiralık',
        'og_image' => '/assets/img/og-image.jpg',
    ],
    'social' => [
        'facebook' => '',
        'twitter' => '',
        'instagram' => '',
        'linkedin' => '',
    ],
    'payment' => [
        'manual_enabled' => true,
        'bank_accounts' => [
            [
                'bank' => 'Örnek Banka',
                'account_name' => '{$siteName}',
                'iban' => 'TR00 0000 0000 0000 0000 0000 00',
            ],
        ],
    ],
    'security' => [
        'rate_limit_enabled' => true,
        'max_login_attempts' => 5,
        'lockout_duration' => 15,
    ],
];
PHP;
}
