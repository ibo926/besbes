<!DOCTYPE html>
<html lang="<?= currentLocale() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? config('app.name') ?></title>
    <meta name="description" content="<?= $metaDescription ?? config('seo.site_description') ?>">
    <meta name="keywords" content="<?= $metaKeywords ?? config('seo.site_keywords') ?>">

    <!-- Favicon -->
    <link rel="icon" href="<?= asset('img/favicon.ico') ?>">

    <!-- CSS -->
    <link rel="stylesheet" href="<?= asset('css/main.css') ?>">

    <!-- Leaflet CSS for maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <?= $additionalCss ?? '' ?>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="<?= url('/') ?>" class="logo">
                    <h1><?= config('app.name') ?></h1>
                </a>

                <nav class="main-nav">
                    <a href="<?= url('/') ?>"><?= __('common.home') ?></a>
                    <a href="<?= url('/properties') ?>"><?= __('common.properties') ?></a>
                    <a href="<?= url('/agencies') ?>"><?= __('common.agencies') ?></a>
                    <a href="<?= url('/about') ?>"><?= __('common.about') ?></a>
                    <a href="<?= url('/contact') ?>"><?= __('common.contact') ?></a>
                </nav>

                <div class="header-actions">
                    <?php if (isAuth()): ?>
                        <a href="<?= url('/dashboard') ?>" class="btn btn-secondary"><?= __('common.dashboard') ?></a>
                        <a href="<?= url('/logout') ?>" class="btn btn-outline"><?= __('common.logout') ?></a>
                    <?php else: ?>
                        <a href="<?= url('/login') ?>" class="btn btn-secondary"><?= __('common.login') ?></a>
                        <a href="<?= url('/register') ?>" class="btn btn-primary"><?= __('common.register') ?></a>
                    <?php endif; ?>

                    <!-- Language Switcher -->
                    <div class="lang-switcher">
                        <a href="?lang=tr" class="<?= currentLocale() == 'tr' ? 'active' : '' ?>">TR</a>
                        <a href="?lang=en" class="<?= currentLocale() == 'en' ? 'active' : '' ?>">EN</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    <?php if (flash('success')): ?>
        <div class="alert alert-success"><?= esc(flash('success')) ?></div>
    <?php endif; ?>
    <?php if (flash('error')): ?>
        <div class="alert alert-error"><?= esc(flash('error')) ?></div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="main-content">
        <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-column">
                    <h3><?= config('app.name') ?></h3>
                    <p><?= __('footer.about_us') ?></p>
                </div>
                <div class="footer-column">
                    <h4><?= __('common.properties') ?></h4>
                    <ul>
                        <li><a href="<?= url('/properties?purpose=sale') ?>"><?= __('property.for_sale') ?></a></li>
                        <li><a href="<?= url('/properties?purpose=rent') ?>"><?= __('property.for_rent') ?></a></li>
                        <li><a href="<?= url('/properties?purpose=daily') ?>"><?= __('property.daily') ?></a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4><?= __('common.about') ?></h4>
                    <ul>
                        <li><a href="<?= url('/about') ?>"><?= __('footer.about_us') ?></a></li>
                        <li><a href="<?= url('/contact') ?>"><?= __('common.contact') ?></a></li>
                        <li><a href="<?= url('/page/privacy') ?>"><?= __('footer.privacy_policy') ?></a></li>
                        <li><a href="<?= url('/page/terms') ?>"><?= __('footer.terms') ?></a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4><?= __('common.contact') ?></h4>
                    <p>Email: <?= config('contact_email', 'info@loteiron.com.tr') ?></p>
                    <p>Phone: <?= config('contact_phone', '+90 212 555 0000') ?></p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= config('app.name') ?>. <?= __('footer.all_rights_reserved') ?></p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="<?= asset('js/main.js') ?>"></script>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <?= $additionalJs ?? '' ?>
</body>
</html>
