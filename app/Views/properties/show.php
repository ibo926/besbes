<div class="property-detail-page">
    <!-- Property Header -->
    <div class="property-header">
        <div class="container">
            <div class="breadcrumb">
                <a href="<?= url('/') ?>"><?= __('common.home') ?></a> /
                <a href="<?= url('/properties') ?>"><?= __('common.properties') ?></a> /
                <span><?= esc($property['title']) ?></span>
            </div>
            <h1><?= esc($property['title']) ?></h1>
            <div class="property-meta">
                <span class="location">📍 <?= esc($property['city_name'] ?? '') ?>, <?= esc($property['district_name'] ?? '') ?></span>
                <span class="property-id"><?= __('property.id') ?>: <?= $property['id'] ?></span>
                <span class="published"><?= __('property.published') ?>: <?= date('d.m.Y', strtotime($property['created_at'])) ?></span>
            </div>
        </div>
    </div>

    <!-- Image Gallery -->
    <div class="property-gallery">
        <div class="container">
            <?php if (!empty($property['images'])): ?>
                <div class="main-image">
                    <img src="<?= asset('uploads/properties/' . $property['images'][0]['filename']) ?>" alt="<?= esc($property['title']) ?>" id="mainImage">
                </div>
                <div class="thumbnail-grid">
                    <?php foreach ($property['images'] as $index => $image): ?>
                        <img src="<?= asset('uploads/properties/' . $image['filename']) ?>"
                             alt="<?= esc($property['title']) ?>"
                             class="thumbnail <?= $index === 0 ? 'active' : '' ?>"
                             onclick="changeMainImage(this.src, this)">
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="main-image">
                    <img src="<?= asset('img/placeholder.jpg') ?>" alt="<?= esc($property['title']) ?>">
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Property Content -->
    <div class="container">
        <div class="property-content-grid">
            <!-- Main Content -->
            <div class="property-main-content">
                <!-- Price & Features -->
                <div class="property-overview">
                    <div class="price-section">
                        <span class="price"><?= formatPrice($property['price'], $property['currency']) ?></span>
                        <span class="badge badge-<?= $property['purpose'] ?>"><?= __('property.' . $property['purpose']) ?></span>
                        <?php if ($property['is_featured']): ?>
                            <span class="badge badge-featured"><?= __('property.featured') ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="features-grid">
                        <div class="feature-item">
                            <span class="icon">🛏️</span>
                            <span class="value"><?= $property['rooms'] ?></span>
                            <span class="label"><?= __('property.rooms') ?></span>
                        </div>
                        <div class="feature-item">
                            <span class="icon">🛁</span>
                            <span class="value"><?= $property['bathrooms'] ?></span>
                            <span class="label"><?= __('property.bathrooms') ?></span>
                        </div>
                        <div class="feature-item">
                            <span class="icon">📐</span>
                            <span class="value"><?= $property['area_size'] ?> m²</span>
                            <span class="label"><?= __('property.area') ?></span>
                        </div>
                        <?php if ($property['floor']): ?>
                        <div class="feature-item">
                            <span class="icon">🏢</span>
                            <span class="value"><?= $property['floor'] ?></span>
                            <span class="label"><?= __('property.floor') ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if ($property['building_age']): ?>
                        <div class="feature-item">
                            <span class="icon">📅</span>
                            <span class="value"><?= $property['building_age'] ?></span>
                            <span class="label"><?= __('property.building_age') ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Description -->
                <div class="property-section">
                    <h2><?= __('property.description') ?></h2>
                    <div class="description">
                        <?= nl2br(esc($property['description'])) ?>
                    </div>
                </div>

                <!-- Property Details -->
                <div class="property-section">
                    <h2><?= __('property.details') ?></h2>
                    <div class="details-grid">
                        <div class="detail-item">
                            <span class="detail-label"><?= __('property.type') ?>:</span>
                            <span class="detail-value"><?= __('property.' . $property['type']) ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label"><?= __('property.purpose') ?>:</span>
                            <span class="detail-value"><?= __('property.' . $property['purpose']) ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label"><?= __('property.status') ?>:</span>
                            <span class="detail-value"><?= __('property.status_' . $property['status']) ?></span>
                        </div>
                        <?php if ($property['heating_type']): ?>
                        <div class="detail-item">
                            <span class="detail-label"><?= __('property.heating_type') ?>:</span>
                            <span class="detail-value"><?= $property['heating_type'] ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if ($property['furnished']): ?>
                        <div class="detail-item">
                            <span class="detail-label"><?= __('property.furnished') ?>:</span>
                            <span class="detail-value"><?= $property['furnished'] ? __('common.yes') : __('common.no') ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Features & Amenities -->
                <?php if (!empty($property['features'])): ?>
                <div class="property-section">
                    <h2><?= __('property.features') ?></h2>
                    <div class="amenities-grid">
                        <?php foreach ($property['features'] as $feature): ?>
                            <div class="amenity-item">✓ <?= esc($feature) ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Location Map -->
                <div class="property-section">
                    <h2><?= __('property.location') ?></h2>
                    <div id="propertyMap" class="property-map"></div>
                    <p class="map-address">📍 <?= esc($property['address'] ?? '') ?></p>
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="property-sidebar">
                <!-- Contact Form -->
                <div class="contact-box">
                    <h3><?= __('property.contact_agent') ?></h3>

                    <?php if (flash('contact_success')): ?>
                        <div class="alert alert-success"><?= esc(flash('contact_success')) ?></div>
                    <?php endif; ?>

                    <form action="<?= url('/property/' . $property['slug'] . '/contact') ?>" method="POST" class="contact-form">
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
                            <input type="tel" name="phone" required value="<?= old('phone') ?>">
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

                <!-- Agency Info -->
                <?php if (!empty($property['agency'])): ?>
                <div class="agency-box">
                    <h3><?= __('common.agency') ?></h3>
                    <div class="agency-info">
                        <h4><?= esc($property['agency']['name']) ?></h4>
                        <?php if ($property['agency']['phone']): ?>
                            <p>📞 <a href="tel:<?= esc($property['agency']['phone']) ?>"><?= esc($property['agency']['phone']) ?></a></p>
                        <?php endif; ?>
                        <?php if ($property['agency']['email']): ?>
                            <p>✉️ <a href="mailto:<?= esc($property['agency']['email']) ?>"><?= esc($property['agency']['email']) ?></a></p>
                        <?php endif; ?>
                        <a href="<?= url('/agency/' . $property['agency']['slug']) ?>" class="btn btn-secondary btn-block"><?= __('agency.view_profile') ?></a>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Share -->
                <div class="share-box">
                    <h3><?= __('property.share') ?></h3>
                    <div class="share-buttons">
                        <button class="btn btn-outline btn-sm" onclick="shareOnFacebook()">Facebook</button>
                        <button class="btn btn-outline btn-sm" onclick="shareOnTwitter()">Twitter</button>
                        <button class="btn btn-outline btn-sm" onclick="shareOnWhatsApp()">WhatsApp</button>
                        <button class="btn btn-outline btn-sm" onclick="copyLink()">📋 <?= __('property.copy_link') ?></button>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

<style>
.property-detail-page {
    padding-bottom: 40px;
}
.property-header {
    background: #f8f9fa;
    padding: 30px 0 20px;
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
.property-meta {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    margin-top: 10px;
    font-size: 14px;
    color: #666;
}
.property-gallery {
    background: #000;
    padding: 20px 0;
}
.main-image {
    width: 100%;
    height: 500px;
    margin-bottom: 15px;
}
.main-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.thumbnail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
    gap: 10px;
}
.thumbnail {
    width: 100%;
    height: 80px;
    object-fit: cover;
    cursor: pointer;
    border: 3px solid transparent;
    border-radius: 4px;
    transition: border-color 0.2s;
}
.thumbnail:hover,
.thumbnail.active {
    border-color: #007bff;
}
.property-content-grid {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 30px;
    margin-top: 40px;
}
.property-overview {
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}
.price-section {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e0e0e0;
}
.price {
    font-size: 32px;
    font-weight: bold;
    color: #007bff;
}
.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 20px;
}
.feature-item {
    text-align: center;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
}
.feature-item .icon {
    font-size: 24px;
    display: block;
    margin-bottom: 8px;
}
.feature-item .value {
    font-size: 20px;
    font-weight: bold;
    display: block;
    margin-bottom: 4px;
}
.feature-item .label {
    font-size: 14px;
    color: #666;
    display: block;
}
.property-section {
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}
.property-section h2 {
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #007bff;
}
.description {
    line-height: 1.8;
    color: #333;
}
.details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 15px;
}
.detail-item {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #e0e0e0;
}
.detail-label {
    font-weight: 600;
    color: #666;
}
.detail-value {
    color: #333;
}
.amenities-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 10px;
}
.amenity-item {
    padding: 10px;
    background: #f8f9fa;
    border-radius: 4px;
}
.property-map {
    width: 100%;
    height: 400px;
    border-radius: 8px;
    background: #e0e0e0;
}
.map-address {
    margin-top: 15px;
    color: #666;
}
.property-sidebar {
    position: sticky;
    top: 20px;
    height: fit-content;
}
.contact-box,
.agency-box,
.share-box {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}
.contact-box h3,
.agency-box h3,
.share-box h3 {
    margin-bottom: 20px;
    font-size: 18px;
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
.agency-info h4 {
    margin-bottom: 10px;
}
.agency-info p {
    margin: 8px 0;
    font-size: 14px;
}
.agency-info a {
    color: #007bff;
    text-decoration: none;
}
.share-buttons {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}
.badge {
    padding: 6px 12px;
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
}
.btn-block {
    width: 100%;
    margin-top: 10px;
}
@media (max-width: 968px) {
    .property-content-grid {
        grid-template-columns: 1fr;
    }
    .property-sidebar {
        position: static;
    }
    .main-image {
        height: 300px;
    }
    .features-grid {
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
    }
}
</style>

<script>
// Initialize map
<?php if ($property['latitude'] && $property['longitude']): ?>
document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('propertyMap').setView([<?= $property['latitude'] ?>, <?= $property['longitude'] ?>], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker([<?= $property['latitude'] ?>, <?= $property['longitude'] ?>])
        .addTo(map)
        .bindPopup('<?= esc($property['title']) ?>');
});
<?php endif; ?>

// Image gallery
function changeMainImage(src, element) {
    document.getElementById('mainImage').src = src;
    document.querySelectorAll('.thumbnail').forEach(thumb => thumb.classList.remove('active'));
    element.classList.add('active');
}

// Share functions
function shareOnFacebook() {
    window.open('https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(window.location.href), '_blank');
}

function shareOnTwitter() {
    window.open('https://twitter.com/intent/tweet?url=' + encodeURIComponent(window.location.href) + '&text=' + encodeURIComponent('<?= esc($property['title']) ?>'), '_blank');
}

function shareOnWhatsApp() {
    window.open('https://wa.me/?text=' + encodeURIComponent('<?= esc($property['title']) ?> ' + window.location.href), '_blank');
}

function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        alert('<?= __('property.link_copied') ?>');
    });
}
</script>
