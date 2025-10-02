<div class="agency-detail-page">
    <!-- Agency Header -->
    <div class="agency-header-section">
        <div class="container">
            <div class="breadcrumb">
                <a href="<?= url('/') ?>"><?= __('common.home') ?></a> /
                <a href="<?= url('/agencies') ?>"><?= __('common.agencies') ?></a> /
                <span><?= esc($agency['name']) ?></span>
            </div>

            <div class="agency-profile">
                <?php if ($agency['logo']): ?>
                    <div class="agency-logo">
                        <img src="<?= asset('uploads/agencies/' . $agency['logo']) ?>" alt="<?= esc($agency['name']) ?>">
                    </div>
                <?php endif; ?>

                <div class="agency-info">
                    <h1><?= esc($agency['name']) ?></h1>
                    <?php if ($agency['city_name']): ?>
                        <p class="location">📍 <?= esc($agency['city_name']) ?></p>
                    <?php endif; ?>

                    <div class="agency-stats-bar">
                        <div class="stat-item">
                            <span class="stat-value"><?= $agency['property_count'] ?? 0 ?></span>
                            <span class="stat-label"><?= __('property.properties') ?></span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value"><?= $agency['active_listings'] ?? 0 ?></span>
                            <span class="stat-label"><?= __('property.active_listings') ?></span>
                        </div>
                        <?php if (isset($agency['years_in_business'])): ?>
                        <div class="stat-item">
                            <span class="stat-value"><?= $agency['years_in_business'] ?></span>
                            <span class="stat-label"><?= __('agency.years_experience') ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Agency Content -->
    <div class="container">
        <div class="agency-content-grid">
            <!-- Main Content -->
            <div class="agency-main-content">
                <!-- About Agency -->
                <div class="content-section">
                    <h2><?= __('agency.about_agency') ?></h2>
                    <div class="agency-description">
                        <?= nl2br(esc($agency['description'])) ?>
                    </div>
                </div>

                <!-- Agency Properties -->
                <div class="content-section">
                    <div class="section-header">
                        <h2><?= __('agency.properties') ?></h2>
                        <div class="filter-tabs">
                            <a href="<?= url('/agency/' . $agency['slug']) ?>" class="<?= !isset($_GET['purpose']) ? 'active' : '' ?>"><?= __('common.all') ?></a>
                            <a href="<?= url('/agency/' . $agency['slug'] . '?purpose=sale') ?>" class="<?= ($_GET['purpose'] ?? '') == 'sale' ? 'active' : '' ?>"><?= __('property.for_sale') ?></a>
                            <a href="<?= url('/agency/' . $agency['slug'] . '?purpose=rent') ?>" class="<?= ($_GET['purpose'] ?? '') == 'rent' ? 'active' : '' ?>"><?= __('property.for_rent') ?></a>
                            <a href="<?= url('/agency/' . $agency['slug'] . '?purpose=daily') ?>" class="<?= ($_GET['purpose'] ?? '') == 'daily' ? 'active' : '' ?>"><?= __('property.daily') ?></a>
                        </div>
                    </div>

                    <?php if (empty($properties)): ?>
                        <div class="no-properties">
                            <p><?= __('agency.no_properties') ?></p>
                        </div>
                    <?php else: ?>
                        <div class="property-grid">
                            <?php foreach ($properties as $property): ?>
                                <div class="property-card">
                                    <div class="property-image">
                                        <img src="<?= !empty($property['images']) ? asset('uploads/properties/' . $property['images'][0]['filename']) : asset('img/placeholder.jpg') ?>" alt="<?= esc($property['title']) ?>" loading="lazy">
                                        <span class="badge badge-<?= $property['purpose'] ?>"><?= __('property.' . $property['purpose']) ?></span>
                                        <?php if ($property['is_featured']): ?>
                                            <span class="badge badge-featured"><?= __('property.featured') ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="property-info">
                                        <h3><a href="<?= url('/property/' . $property['slug']) ?>"><?= esc($property['title']) ?></a></h3>
                                        <p class="property-location">
                                            📍 <?= esc($property['city_name'] ?? '') ?>, <?= esc($property['district_name'] ?? '') ?>
                                        </p>
                                        <p class="property-price"><?= formatPrice($property['price'], $property['currency']) ?></p>
                                        <p class="property-details">
                                            🛏️ <?= $property['rooms'] ?> •
                                            🛁 <?= $property['bathrooms'] ?> •
                                            📐 <?= $property['area_size'] ?> m²
                                        </p>
                                        <a href="<?= url('/property/' . $property['slug']) ?>" class="btn btn-secondary btn-sm"><?= __('property.details') ?></a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Pagination -->
                        <?php if ($total_properties > 12): ?>
                            <div class="pagination">
                                <?php
                                $totalPages = ceil($total_properties / 12);
                                $currentPage = $_GET['page'] ?? 1;

                                for ($i = 1; $i <= $totalPages; $i++):
                                ?>
                                    <a href="<?= url('/agency/' . $agency['slug'] . '?page=' . $i) ?>" class="<?= $i == $currentPage ? 'active' : '' ?>"><?= $i ?></a>
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="agency-sidebar">
                <!-- Contact Agency -->
                <div class="contact-box">
                    <h3><?= __('agency.contact_agency') ?></h3>

                    <div class="contact-info">
                        <?php if ($agency['phone']): ?>
                            <div class="contact-item">
                                <span class="icon">📞</span>
                                <a href="tel:<?= esc($agency['phone']) ?>"><?= esc($agency['phone']) ?></a>
                            </div>
                        <?php endif; ?>

                        <?php if ($agency['email']): ?>
                            <div class="contact-item">
                                <span class="icon">✉️</span>
                                <a href="mailto:<?= esc($agency['email']) ?>"><?= esc($agency['email']) ?></a>
                            </div>
                        <?php endif; ?>

                        <?php if ($agency['website']): ?>
                            <div class="contact-item">
                                <span class="icon">🌐</span>
                                <a href="<?= esc($agency['website']) ?>" target="_blank"><?= __('agency.visit_website') ?></a>
                            </div>
                        <?php endif; ?>

                        <?php if ($agency['address']): ?>
                            <div class="contact-item">
                                <span class="icon">📍</span>
                                <span><?= esc($agency['address']) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="contact-form-box">
                    <h3><?= __('agency.send_message') ?></h3>

                    <?php if (flash('contact_success')): ?>
                        <div class="alert alert-success"><?= esc(flash('contact_success')) ?></div>
                    <?php endif; ?>

                    <form action="<?= url('/agency/' . $agency['slug'] . '/contact') ?>" method="POST" class="contact-form">
                        <?= csrf_field() ?>

                        <div class="form-group">
                            <label><?= __('contact.name') ?></label>
                            <input type="text" name="name" required value="<?= old('name') ?>">
                            <?php if (error('name')): ?>
                                <span class="error"><?= esc(error('name')) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label><?= __('contact.email') ?></label>
                            <input type="email" name="email" required value="<?= old('email') ?>">
                            <?php if (error('email')): ?>
                                <span class="error"><?= esc(error('email')) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label><?= __('contact.phone') ?></label>
                            <input type="tel" name="phone" value="<?= old('phone') ?>">
                            <?php if (error('phone')): ?>
                                <span class="error"><?= esc(error('phone')) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label><?= __('contact.message') ?></label>
                            <textarea name="message" rows="4" required><?= old('message') ?></textarea>
                            <?php if (error('message')): ?>
                                <span class="error"><?= esc(error('message')) ?></span>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block"><?= __('contact.send_message') ?></button>
                    </form>
                </div>

                <!-- Office Hours -->
                <?php if (!empty($agency['office_hours'])): ?>
                <div class="office-hours-box">
                    <h3><?= __('agency.office_hours') ?></h3>
                    <div class="office-hours">
                        <?= nl2br(esc($agency['office_hours'])) ?>
                    </div>
                </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</div>

<style>
.agency-detail-page {
    padding-bottom: 40px;
}
.agency-header-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 40px 0;
    color: white;
}
.breadcrumb {
    margin-bottom: 20px;
    font-size: 14px;
}
.breadcrumb a {
    color: rgba(255,255,255,0.8);
    text-decoration: none;
}
.breadcrumb a:hover {
    color: white;
}
.agency-profile {
    display: flex;
    align-items: center;
    gap: 30px;
}
.agency-logo {
    width: 120px;
    height: 120px;
    background: white;
    border-radius: 12px;
    padding: 15px;
    flex-shrink: 0;
}
.agency-logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.agency-info h1 {
    margin-bottom: 10px;
}
.location {
    margin-bottom: 20px;
    opacity: 0.9;
}
.agency-stats-bar {
    display: flex;
    gap: 40px;
    margin-top: 20px;
}
.stat-item {
    text-align: center;
}
.stat-value {
    display: block;
    font-size: 32px;
    font-weight: bold;
    margin-bottom: 5px;
}
.stat-label {
    display: block;
    font-size: 12px;
    opacity: 0.9;
    text-transform: uppercase;
}
.agency-content-grid {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 30px;
    margin-top: 40px;
}
.content-section {
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}
.content-section h2 {
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #007bff;
}
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}
.section-header h2 {
    margin: 0;
    padding: 0;
    border: none;
}
.filter-tabs {
    display: flex;
    gap: 10px;
}
.filter-tabs a {
    padding: 8px 16px;
    border: 1px solid #ddd;
    border-radius: 4px;
    text-decoration: none;
    color: #666;
    font-size: 14px;
    transition: all 0.2s;
}
.filter-tabs a:hover,
.filter-tabs a.active {
    background: #007bff;
    color: white;
    border-color: #007bff;
}
.agency-description {
    line-height: 1.8;
    color: #333;
}
.property-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}
.property-card {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}
.property-card:hover {
    transform: translateY(-4px);
}
.property-image {
    position: relative;
    height: 200px;
}
.property-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.badge {
    position: absolute;
    top: 10px;
    right: 10px;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}
.badge-sale {
    background: #28a745;
    color: white;
}
.badge-rent {
    background: #007bff;
    color: white;
}
.badge-daily {
    background: #ffc107;
    color: #333;
}
.badge-featured {
    background: #ff6b6b;
    color: white;
    top: 45px;
}
.property-info {
    padding: 15px;
}
.property-info h3 {
    font-size: 16px;
    margin-bottom: 8px;
}
.property-info h3 a {
    color: #333;
    text-decoration: none;
}
.property-info h3 a:hover {
    color: #007bff;
}
.property-location {
    font-size: 13px;
    color: #666;
    margin-bottom: 8px;
}
.property-price {
    font-size: 18px;
    font-weight: bold;
    color: #007bff;
    margin: 10px 0;
}
.property-details {
    font-size: 13px;
    color: #666;
    margin-bottom: 10px;
}
.btn-sm {
    padding: 8px 16px;
    font-size: 14px;
}
.no-properties {
    text-align: center;
    padding: 60px 20px;
}
.agency-sidebar {
    position: sticky;
    top: 20px;
    height: fit-content;
}
.contact-box,
.contact-form-box,
.office-hours-box {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}
.contact-box h3,
.contact-form-box h3,
.office-hours-box h3 {
    margin-bottom: 20px;
    font-size: 18px;
}
.contact-info {
    display: flex;
    flex-direction: column;
    gap: 15px;
}
.contact-item {
    display: flex;
    align-items: center;
    gap: 10px;
}
.contact-item .icon {
    font-size: 18px;
}
.contact-item a {
    color: #007bff;
    text-decoration: none;
}
.contact-item a:hover {
    text-decoration: underline;
}
.contact-form .form-group {
    margin-bottom: 15px;
}
.contact-form label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
}
.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
}
.contact-form .error {
    color: #dc3545;
    font-size: 12px;
    display: block;
    margin-top: 5px;
}
.office-hours {
    line-height: 1.8;
    color: #666;
}
.btn-block {
    width: 100%;
}
.pagination {
    display: flex;
    justify-content: center;
    gap: 5px;
    margin-top: 30px;
}
.pagination a {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    text-decoration: none;
    color: #333;
}
.pagination a.active {
    background: #007bff;
    color: white;
    border-color: #007bff;
}
@media (max-width: 968px) {
    .agency-profile {
        flex-direction: column;
        text-align: center;
    }
    .agency-content-grid {
        grid-template-columns: 1fr;
    }
    .agency-sidebar {
        position: static;
    }
    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    .property-grid {
        grid-template-columns: 1fr;
    }
}
</style>
