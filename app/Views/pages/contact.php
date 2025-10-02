<div class="contact-page">
    <!-- Hero Section -->
    <div class="page-hero">
        <div class="container">
            <h1><?= __('common.contact') ?></h1>
            <p class="subtitle"><?= __('contact.subtitle') ?></p>
        </div>
    </div>

    <!-- Contact Content -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Form -->
                <div class="contact-form-container">
                    <h2><?= __('contact.send_us_message') ?></h2>
                    <p class="form-description"><?= __('contact.form_description') ?></p>

                    <?php if (flash('success')): ?>
                        <div class="alert alert-success"><?= esc(flash('success')) ?></div>
                    <?php endif; ?>

                    <?php if (flash('error')): ?>
                        <div class="alert alert-error"><?= esc(flash('error')) ?></div>
                    <?php endif; ?>

                    <form action="<?= url('/contact') ?>" method="POST" class="contact-form">
                        <?= csrf_field() ?>

                        <div class="form-row">
                            <div class="form-group">
                                <label><?= __('contact.name') ?> <span class="required">*</span></label>
                                <input type="text" name="name" required value="<?= old('name') ?>" placeholder="<?= __('contact.name_placeholder') ?>">
                                <?php if (error('name')): ?>
                                    <span class="error"><?= esc(error('name')) ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label><?= __('contact.email') ?> <span class="required">*</span></label>
                                <input type="email" name="email" required value="<?= old('email') ?>" placeholder="<?= __('contact.email_placeholder') ?>">
                                <?php if (error('email')): ?>
                                    <span class="error"><?= esc(error('email')) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label><?= __('contact.phone') ?></label>
                                <input type="tel" name="phone" value="<?= old('phone') ?>" placeholder="<?= __('contact.phone_placeholder') ?>">
                                <?php if (error('phone')): ?>
                                    <span class="error"><?= esc(error('phone')) ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label><?= __('contact.subject') ?> <span class="required">*</span></label>
                                <select name="subject" required>
                                    <option value=""><?= __('contact.select_subject') ?></option>
                                    <option value="general" <?= old('subject') == 'general' ? 'selected' : '' ?>><?= __('contact.subject_general') ?></option>
                                    <option value="property" <?= old('subject') == 'property' ? 'selected' : '' ?>><?= __('contact.subject_property') ?></option>
                                    <option value="support" <?= old('subject') == 'support' ? 'selected' : '' ?>><?= __('contact.subject_support') ?></option>
                                    <option value="partnership" <?= old('subject') == 'partnership' ? 'selected' : '' ?>><?= __('contact.subject_partnership') ?></option>
                                </select>
                                <?php if (error('subject')): ?>
                                    <span class="error"><?= esc(error('subject')) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label><?= __('contact.message') ?> <span class="required">*</span></label>
                            <textarea name="message" rows="6" required placeholder="<?= __('contact.message_placeholder') ?>"><?= old('message') ?></textarea>
                            <?php if (error('message')): ?>
                                <span class="error"><?= esc(error('message')) ?></span>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg"><?= __('contact.send_message') ?></button>
                    </form>
                </div>

                <!-- Contact Information -->
                <div class="contact-info-container">
                    <h2><?= __('contact.get_in_touch') ?></h2>

                    <div class="contact-info-box">
                        <div class="info-item">
                            <div class="info-icon">📍</div>
                            <div class="info-content">
                                <h3><?= __('contact.address') ?></h3>
                                <p><?= config('contact_address', 'İstanbul, Türkiye') ?></p>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon">📞</div>
                            <div class="info-content">
                                <h3><?= __('contact.phone') ?></h3>
                                <p><a href="tel:<?= config('contact_phone', '+90 212 555 0000') ?>"><?= config('contact_phone', '+90 212 555 0000') ?></a></p>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon">✉️</div>
                            <div class="info-content">
                                <h3><?= __('contact.email') ?></h3>
                                <p><a href="mailto:<?= config('contact_email', 'info@loteiron.com.tr') ?>"><?= config('contact_email', 'info@loteiron.com.tr') ?></a></p>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon">🕐</div>
                            <div class="info-content">
                                <h3><?= __('contact.working_hours') ?></h3>
                                <p><?= __('contact.working_hours_text') ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="social-media">
                        <h3><?= __('contact.follow_us') ?></h3>
                        <div class="social-links">
                            <a href="#" class="social-link" target="_blank" title="Facebook">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </a>
                            <a href="#" class="social-link" target="_blank" title="Twitter">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                </svg>
                            </a>
                            <a href="#" class="social-link" target="_blank" title="Instagram">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/>
                                </svg>
                            </a>
                            <a href="#" class="social-link" target="_blank" title="LinkedIn">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div id="contactMap" class="contact-map"></div>
    </section>
</div>

<style>
.contact-page {
    padding-bottom: 0;
}
.page-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 80px 0;
    text-align: center;
}
.page-hero h1 {
    font-size: 48px;
    margin-bottom: 20px;
}
.page-hero .subtitle {
    font-size: 20px;
    opacity: 0.9;
}
.contact-section {
    padding: 80px 0;
}
.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
}
.contact-form-container h2,
.contact-info-container h2 {
    font-size: 32px;
    margin-bottom: 15px;
    color: #333;
}
.form-description {
    color: #666;
    margin-bottom: 30px;
    line-height: 1.7;
}
.contact-form .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}
.contact-form .form-group {
    margin-bottom: 20px;
}
.contact-form label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}
.required {
    color: #dc3545;
}
.contact-form input,
.contact-form select,
.contact-form textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 15px;
    transition: border-color 0.2s;
}
.contact-form input:focus,
.contact-form select:focus,
.contact-form textarea:focus {
    outline: none;
    border-color: #007bff;
}
.contact-form .error {
    color: #dc3545;
    font-size: 13px;
    display: block;
    margin-top: 5px;
}
.alert {
    padding: 15px 20px;
    border-radius: 6px;
    margin-bottom: 25px;
}
.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}
.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
.contact-info-box {
    background: #f8f9fa;
    padding: 30px;
    border-radius: 12px;
    margin-top: 30px;
}
.info-item {
    display: flex;
    gap: 20px;
    padding: 20px 0;
    border-bottom: 1px solid #e0e0e0;
}
.info-item:last-child {
    border-bottom: none;
}
.info-icon {
    font-size: 32px;
    flex-shrink: 0;
}
.info-content h3 {
    font-size: 18px;
    margin-bottom: 8px;
    color: #333;
}
.info-content p {
    color: #666;
    line-height: 1.6;
}
.info-content a {
    color: #007bff;
    text-decoration: none;
}
.info-content a:hover {
    text-decoration: underline;
}
.social-media {
    margin-top: 40px;
}
.social-media h3 {
    font-size: 20px;
    margin-bottom: 20px;
    color: #333;
}
.social-links {
    display: flex;
    gap: 15px;
}
.social-link {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
    border-radius: 50%;
    color: #333;
    transition: all 0.3s;
}
.social-link:hover {
    background: #007bff;
    color: white;
    transform: translateY(-3px);
}
.map-section {
    margin-top: 0;
}
.contact-map {
    width: 100%;
    height: 450px;
    background: #e0e0e0;
}
.btn-lg {
    padding: 15px 40px;
    font-size: 16px;
}
@media (max-width: 968px) {
    .page-hero h1 {
        font-size: 36px;
    }
    .contact-grid {
        grid-template-columns: 1fr;
        gap: 50px;
    }
    .contact-form .form-row {
        grid-template-columns: 1fr;
    }
    .social-links {
        justify-content: center;
    }
}
</style>

<script>
// Initialize map
document.addEventListener('DOMContentLoaded', function() {
    // Default coordinates for Istanbul
    const lat = 41.0082;
    const lng = 28.9784;

    const map = L.map('contactMap').setView([lat, lng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker([lat, lng])
        .addTo(map)
        .bindPopup('<?= config('app.name') ?>');
});
</script>
