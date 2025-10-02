<div class="generic-page">
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="breadcrumb">
                <a href="<?= url('/') ?>"><?= __('common.home') ?></a> /
                <span><?= esc($page['title']) ?></span>
            </div>
            <h1><?= esc($page['title']) ?></h1>
            <?php if (!empty($page['subtitle'])): ?>
                <p class="page-subtitle"><?= esc($page['subtitle']) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Page Content -->
    <section class="page-content-section">
        <div class="container">
            <div class="page-content-wrapper">
                <!-- Main Content -->
                <article class="page-content">
                    <?php if (!empty($page['image'])): ?>
                        <div class="page-featured-image">
                            <img src="<?= asset('uploads/pages/' . $page['image']) ?>" alt="<?= esc($page['title']) ?>" loading="lazy">
                        </div>
                    <?php endif; ?>

                    <div class="page-body">
                        <?= $page['content'] ?>
                    </div>

                    <?php if (!empty($page['meta_data'])): ?>
                        <div class="page-meta">
                            <div class="meta-item">
                                <span class="meta-label"><?= __('page.published') ?>:</span>
                                <span class="meta-value"><?= date('d.m.Y', strtotime($page['created_at'])) ?></span>
                            </div>
                            <?php if ($page['updated_at'] !== $page['created_at']): ?>
                                <div class="meta-item">
                                    <span class="meta-label"><?= __('page.updated') ?>:</span>
                                    <span class="meta-value"><?= date('d.m.Y', strtotime($page['updated_at'])) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </article>

                <!-- Sidebar (optional) -->
                <?php if (!empty($show_sidebar)): ?>
                <aside class="page-sidebar">
                    <!-- Quick Links -->
                    <?php if (!empty($related_pages)): ?>
                        <div class="sidebar-box">
                            <h3><?= __('page.related_pages') ?></h3>
                            <ul class="related-pages-list">
                                <?php foreach ($related_pages as $related): ?>
                                    <li>
                                        <a href="<?= url('/page/' . $related['slug']) ?>">
                                            <?= esc($related['title']) ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Contact Box -->
                    <div class="sidebar-box sidebar-cta">
                        <h3><?= __('page.need_help') ?></h3>
                        <p><?= __('page.need_help_text') ?></p>
                        <a href="<?= url('/contact') ?>" class="btn btn-primary btn-block"><?= __('common.contact') ?></a>
                    </div>

                    <!-- Browse Properties -->
                    <div class="sidebar-box sidebar-cta">
                        <h3><?= __('page.browse_properties') ?></h3>
                        <p><?= __('page.browse_properties_text') ?></p>
                        <a href="<?= url('/properties') ?>" class="btn btn-secondary btn-block"><?= __('common.properties') ?></a>
                    </div>
                </aside>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Additional Sections (if any) -->
    <?php if (!empty($page['sections'])): ?>
        <?php foreach ($page['sections'] as $section): ?>
            <section class="custom-section <?= esc($section['class'] ?? '') ?>">
                <div class="container">
                    <?php if (!empty($section['title'])): ?>
                        <h2 class="section-title"><?= esc($section['title']) ?></h2>
                    <?php endif; ?>
                    <div class="section-content">
                        <?= $section['content'] ?>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- CTA Section -->
    <?php if (!empty($show_cta)): ?>
    <section class="cta-section">
        <div class="container">
            <h2><?= __('page.cta_title') ?></h2>
            <p><?= __('page.cta_text') ?></p>
            <div class="cta-buttons">
                <a href="<?= url('/properties') ?>" class="btn btn-primary btn-lg"><?= __('common.properties') ?></a>
                <a href="<?= url('/agencies') ?>" class="btn btn-outline btn-lg"><?= __('common.agencies') ?></a>
            </div>
        </div>
    </section>
    <?php endif; ?>
</div>

<style>
.generic-page {
    padding-bottom: 0;
}
.page-header {
    background: #f8f9fa;
    padding: 40px 0 30px;
    margin-bottom: 40px;
}
.breadcrumb {
    font-size: 14px;
    color: #666;
    margin-bottom: 15px;
}
.breadcrumb a {
    color: #007bff;
    text-decoration: none;
}
.breadcrumb a:hover {
    text-decoration: underline;
}
.page-header h1 {
    font-size: 42px;
    margin-bottom: 10px;
    color: #333;
}
.page-subtitle {
    font-size: 18px;
    color: #666;
    line-height: 1.6;
}
.page-content-section {
    padding: 40px 0 80px;
}
.page-content-wrapper {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 40px;
}
.page-content-wrapper:not(:has(.page-sidebar)) {
    grid-template-columns: 1fr;
    max-width: 900px;
    margin: 0 auto;
}
.page-content {
    background: white;
    padding: 40px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.page-featured-image {
    margin: -40px -40px 30px;
    border-radius: 8px 8px 0 0;
    overflow: hidden;
}
.page-featured-image img {
    width: 100%;
    height: auto;
    max-height: 400px;
    object-fit: cover;
}
.page-body {
    font-size: 16px;
    line-height: 1.8;
    color: #333;
}
.page-body h2 {
    font-size: 28px;
    margin: 30px 0 15px;
    color: #333;
}
.page-body h3 {
    font-size: 22px;
    margin: 25px 0 12px;
    color: #333;
}
.page-body h4 {
    font-size: 18px;
    margin: 20px 0 10px;
    color: #333;
}
.page-body p {
    margin-bottom: 15px;
}
.page-body ul,
.page-body ol {
    margin: 15px 0;
    padding-left: 30px;
}
.page-body li {
    margin-bottom: 8px;
}
.page-body a {
    color: #007bff;
    text-decoration: none;
}
.page-body a:hover {
    text-decoration: underline;
}
.page-body img {
    max-width: 100%;
    height: auto;
    border-radius: 6px;
    margin: 20px 0;
}
.page-body blockquote {
    border-left: 4px solid #007bff;
    padding-left: 20px;
    margin: 20px 0;
    font-style: italic;
    color: #666;
}
.page-body table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
}
.page-body table th,
.page-body table td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: left;
}
.page-body table th {
    background: #f8f9fa;
    font-weight: 600;
}
.page-meta {
    display: flex;
    gap: 30px;
    padding-top: 30px;
    margin-top: 30px;
    border-top: 1px solid #e0e0e0;
}
.meta-item {
    display: flex;
    gap: 8px;
}
.meta-label {
    font-weight: 600;
    color: #666;
}
.meta-value {
    color: #333;
}
.page-sidebar {
    position: sticky;
    top: 20px;
    height: fit-content;
}
.sidebar-box {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}
.sidebar-box h3 {
    font-size: 18px;
    margin-bottom: 15px;
    color: #333;
}
.related-pages-list {
    list-style: none;
    padding: 0;
}
.related-pages-list li {
    margin-bottom: 10px;
}
.related-pages-list a {
    color: #333;
    text-decoration: none;
    display: block;
    padding: 8px 12px;
    border-radius: 4px;
    transition: background 0.2s;
}
.related-pages-list a:hover {
    background: #f8f9fa;
    color: #007bff;
}
.sidebar-cta {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}
.sidebar-cta h3 {
    color: white;
}
.sidebar-cta p {
    margin-bottom: 15px;
    line-height: 1.6;
}
.sidebar-cta .btn {
    background: white;
    color: #667eea;
}
.sidebar-cta .btn:hover {
    background: #f8f9fa;
}
.custom-section {
    padding: 60px 0;
}
.custom-section:nth-child(even) {
    background: #f8f9fa;
}
.section-title {
    text-align: center;
    font-size: 32px;
    margin-bottom: 40px;
    color: #333;
}
.section-content {
    max-width: 900px;
    margin: 0 auto;
    font-size: 16px;
    line-height: 1.8;
    color: #333;
}
.cta-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 80px 0;
    text-align: center;
}
.cta-section h2 {
    font-size: 36px;
    margin-bottom: 20px;
}
.cta-section p {
    font-size: 18px;
    margin-bottom: 30px;
    opacity: 0.9;
}
.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}
.btn-lg {
    padding: 15px 40px;
    font-size: 16px;
}
.btn-block {
    width: 100%;
}
@media (max-width: 968px) {
    .page-header h1 {
        font-size: 32px;
    }
    .page-content-wrapper {
        grid-template-columns: 1fr;
    }
    .page-content {
        padding: 30px 20px;
    }
    .page-featured-image {
        margin: -30px -20px 20px;
    }
    .page-sidebar {
        position: static;
    }
    .page-meta {
        flex-direction: column;
        gap: 10px;
    }
}
@media (max-width: 576px) {
    .cta-buttons {
        flex-direction: column;
    }
    .btn-lg {
        width: 100%;
    }
}
</style>
