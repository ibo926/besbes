<div class="dashboard-container">
    <aside class="dashboard-sidebar">
        <div class="user-profile-widget">
            <div class="user-avatar">
                <img src="<?= asset('img/default-avatar.png') ?>" alt="<?= esc($user['name']) ?>">
            </div>
            <h3><?= esc($user['name']) ?></h3>
            <p><?= esc($user['email']) ?></p>
        </div>

        <nav class="dashboard-nav">
            <a href="<?= url('/dashboard') ?>">
                <span class="icon">📊</span>
                <?= __('dashboard.overview') ?>
            </a>
            <a href="<?= url('/dashboard/properties') ?>">
                <span class="icon">🏠</span>
                <?= __('dashboard.my_properties') ?>
            </a>
            <a href="<?= url('/dashboard/create-property') ?>">
                <span class="icon">➕</span>
                <?= __('dashboard.add_property') ?>
            </a>
            <a href="<?= url('/dashboard/leads') ?>">
                <span class="icon">📧</span>
                <?= __('dashboard.leads') ?>
            </a>
            <a href="<?= url('/dashboard/favorites') ?>" class="active">
                <span class="icon">❤️</span>
                <?= __('dashboard.favorites') ?>
            </a>
            <a href="<?= url('/dashboard/profile') ?>">
                <span class="icon">👤</span>
                <?= __('dashboard.profile') ?>
            </a>
            <a href="<?= url('/logout') ?>" class="logout-link">
                <span class="icon">🚪</span>
                <?= __('common.logout') ?>
            </a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="dashboard-header">
            <div>
                <h1><?= __('dashboard.favorites') ?></h1>
                <p><?= __('dashboard.favorites_subtitle') ?></p>
            </div>
            <?php if (!empty($favorites)): ?>
                <div class="header-stats">
                    <span class="stat-badge">
                        ❤️ <?= count($favorites) ?> <?= __('dashboard.saved_properties') ?>
                    </span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Favorites List -->
        <div class="dashboard-section">
            <?php if (!empty($favorites)): ?>
                <div class="property-grid">
                    <?php foreach ($favorites as $favorite): ?>
                        <div class="property-card" data-property-id="<?= $favorite['id'] ?>">
                            <div class="property-image">
                                <img src="<?= !empty($favorite['main_image']) ? asset('uploads/properties/' . $favorite['main_image']) : asset('img/placeholder.jpg') ?>"
                                     alt="<?= esc($favorite['title']) ?>"
                                     loading="lazy">
                                <span class="badge badge-<?= $favorite['purpose'] ?>">
                                    <?= __('property.' . $favorite['purpose']) ?>
                                </span>
                                <?php if ($favorite['is_featured']): ?>
                                    <span class="badge badge-featured">⭐ <?= __('property.featured') ?></span>
                                <?php endif; ?>
                                <button class="favorite-btn active" onclick="removeFavorite(<?= $favorite['id'] ?>)" title="<?= __('dashboard.remove_from_favorites') ?>">
                                    ❤️
                                </button>
                            </div>

                            <div class="property-info">
                                <h3>
                                    <a href="<?= url('/property/' . $favorite['slug']) ?>" target="_blank">
                                        <?= esc($favorite['title']) ?>
                                    </a>
                                </h3>

                                <p class="property-location">
                                    📍 <?= esc($favorite['city_name']) ?>, <?= esc($favorite['district_name']) ?>
                                </p>

                                <p class="property-price">
                                    <?= formatPrice($favorite['price'], $favorite['currency']) ?>
                                </p>

                                <div class="property-details">
                                    <?php if ($favorite['rooms']): ?>
                                        <span>🛏️ <?= $favorite['rooms'] ?></span>
                                    <?php endif; ?>
                                    <?php if ($favorite['bathrooms']): ?>
                                        <span>🛁 <?= $favorite['bathrooms'] ?></span>
                                    <?php endif; ?>
                                    <?php if ($favorite['area_size']): ?>
                                        <span>📐 <?= $favorite['area_size'] ?> m²</span>
                                    <?php endif; ?>
                                </div>

                                <div class="property-meta">
                                    <span class="meta-item">
                                        👁️ <?= number_format($favorite['views'] ?? 0) ?>
                                    </span>
                                    <span class="meta-item">
                                        ❤️ <?= timeAgo($favorite['favorited_at']) ?>
                                    </span>
                                </div>

                                <div class="property-actions">
                                    <a href="<?= url('/property/' . $favorite['slug']) ?>"
                                       class="btn btn-primary btn-sm"
                                       target="_blank">
                                        <?= __('property.details') ?>
                                    </a>
                                    <a href="<?= url('/contact?property_id=' . $favorite['id']) ?>"
                                       class="btn btn-secondary btn-sm">
                                        📧 <?= __('common.contact') ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total > $per_page): ?>
                    <div class="pagination">
                        <?php
                        $totalPages = ceil($total / $per_page);
                        $currentPage = $page ?? 1;

                        if ($currentPage > 1):
                        ?>
                            <a href="<?= url('/dashboard/favorites?page=' . ($currentPage - 1)) ?>" class="prev">
                                ← <?= __('common.previous') ?>
                            </a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="<?= url('/dashboard/favorites?page=' . $i) ?>"
                               class="<?= $i == $currentPage ? 'active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <a href="<?= url('/dashboard/favorites?page=' . ($currentPage + 1)) ?>" class="next">
                                <?= __('common.next') ?> →
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">❤️</div>
                    <h3><?= __('dashboard.no_favorites') ?></h3>
                    <p><?= __('dashboard.no_favorites_desc') ?></p>
                    <a href="<?= url('/properties') ?>" class="btn btn-primary">
                        <?= __('dashboard.browse_properties') ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<style>
.dashboard-container {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 30px;
    padding: 30px 0;
    max-width: 1400px;
    margin: 0 auto;
}

.dashboard-sidebar {
    position: sticky;
    top: 20px;
    height: fit-content;
}

.user-profile-widget {
    background: white;
    padding: 30px 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    text-align: center;
    margin-bottom: 20px;
}

.user-avatar {
    width: 80px;
    height: 80px;
    margin: 0 auto 15px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid #007bff;
}

.user-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.user-profile-widget h3 {
    margin: 0 0 5px;
    font-size: 18px;
}

.user-profile-widget p {
    margin: 0;
    color: #666;
    font-size: 14px;
}

.dashboard-nav {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    overflow: hidden;
}

.dashboard-nav a {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    color: #333;
    text-decoration: none;
    border-bottom: 1px solid #f0f0f0;
    transition: all 0.2s;
}

.dashboard-nav a:last-child {
    border-bottom: none;
}

.dashboard-nav a:hover {
    background: #f8f9fa;
    padding-left: 25px;
}

.dashboard-nav a.active {
    background: #007bff;
    color: white;
}

.dashboard-nav a .icon {
    margin-right: 12px;
    font-size: 18px;
}

.dashboard-nav a.logout-link {
    color: #dc3545;
}

.dashboard-nav a.logout-link:hover {
    background: #fff5f5;
}

.dashboard-main {
    min-height: 600px;
}

.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.dashboard-header h1 {
    margin: 0 0 5px;
    font-size: 32px;
}

.dashboard-header p {
    margin: 0;
    color: #666;
}

.header-stats {
    display: flex;
    gap: 15px;
}

.stat-badge {
    background: #fff3e6;
    color: #dc3545;
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 16px;
}

.dashboard-section {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.property-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
}

.property-card {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s;
}

.property-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.property-image {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.property-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.property-card:hover .property-image img {
    transform: scale(1.05);
}

.badge {
    position: absolute;
    top: 12px;
    right: 12px;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    color: white;
    z-index: 2;
}

.badge-sale { background: #007bff; }
.badge-rent { background: #28a745; }
.badge-daily { background: #ffc107; }
.badge-featured {
    top: 12px;
    left: 12px;
    right: auto;
    background: #ff6b6b;
}

.favorite-btn {
    position: absolute;
    bottom: 12px;
    right: 12px;
    background: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    font-size: 20px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    transition: all 0.2s;
    z-index: 2;
}

.favorite-btn:hover {
    transform: scale(1.1);
}

.favorite-btn.active {
    color: #dc3545;
}

.property-info {
    padding: 20px;
}

.property-info h3 {
    margin: 0 0 10px;
    font-size: 18px;
}

.property-info h3 a {
    color: #333;
    text-decoration: none;
    transition: color 0.2s;
}

.property-info h3 a:hover {
    color: #007bff;
}

.property-location {
    color: #666;
    font-size: 14px;
    margin: 0 0 12px;
}

.property-price {
    font-size: 24px;
    font-weight: bold;
    color: #007bff;
    margin: 0 0 15px;
}

.property-details {
    display: flex;
    gap: 15px;
    margin: 0 0 15px;
    padding: 12px 0;
    border-top: 1px solid #e9ecef;
    border-bottom: 1px solid #e9ecef;
}

.property-details span {
    font-size: 14px;
    color: #666;
}

.property-meta {
    display: flex;
    gap: 15px;
    margin: 0 0 15px;
    font-size: 13px;
    color: #999;
}

.property-actions {
    display: flex;
    gap: 10px;
}

.btn-sm {
    padding: 10px 16px;
    font-size: 14px;
    flex: 1;
    text-align: center;
}

.empty-state {
    text-align: center;
    padding: 80px 20px;
}

.empty-icon {
    font-size: 100px;
    margin-bottom: 25px;
    opacity: 0.5;
}

.empty-state h3 {
    margin: 0 0 15px;
    font-size: 28px;
    color: #333;
}

.empty-state p {
    margin: 0 0 30px;
    color: #666;
    font-size: 16px;
}

.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 5px;
    margin-top: 30px;
}

.pagination a {
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    text-decoration: none;
    color: #333;
    transition: all 0.2s;
}

.pagination a:hover {
    background: #f8f9fa;
}

.pagination a.active {
    background: #007bff;
    color: white;
    border-color: #007bff;
}

.pagination a.prev,
.pagination a.next {
    font-weight: 600;
}

@media (max-width: 992px) {
    .dashboard-container {
        grid-template-columns: 1fr;
    }

    .dashboard-sidebar {
        position: static;
    }

    .dashboard-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

    .property-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    }
}

@media (max-width: 576px) {
    .dashboard-section {
        padding: 20px;
    }

    .property-grid {
        grid-template-columns: 1fr;
    }

    .property-actions {
        flex-direction: column;
    }
}
</style>

<script>
function removeFavorite(propertyId) {
    if (!confirm('<?= __('dashboard.confirm_remove_favorite') ?>')) {
        return;
    }

    fetch('<?= url('/api/favorites/remove') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({
            property_id: propertyId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const card = document.querySelector(`[data-property-id="${propertyId}"]`);
            card.style.transition = 'opacity 0.3s, transform 0.3s';
            card.style.opacity = '0';
            card.style.transform = 'scale(0.9)';
            setTimeout(() => {
                card.remove();
                // Check if there are no more favorites
                const grid = document.querySelector('.property-grid');
                if (grid && grid.children.length === 0) {
                    location.reload();
                }
            }, 300);
        } else {
            alert(data.message || '<?= __('common.error_occurred') ?>');
        }
    })
    .catch(error => {
        alert('<?= __('common.error_occurred') ?>');
    });
}
</script>
