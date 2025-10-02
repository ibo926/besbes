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
            <a href="<?= url('/dashboard') ?>" class="active">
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
                <?php if (isset($unread_leads) && $unread_leads > 0): ?>
                    <span class="badge-count"><?= $unread_leads ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= url('/dashboard/favorites') ?>">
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
            <h1><?= __('dashboard.welcome_back') ?>, <?= esc($user['name']) ?>!</h1>
            <p><?= __('dashboard.dashboard_subtitle') ?></p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card stat-primary">
                <div class="stat-icon">🏠</div>
                <div class="stat-content">
                    <h3><?= $stats['total_properties'] ?? 0 ?></h3>
                    <p><?= __('dashboard.total_properties') ?></p>
                </div>
            </div>

            <div class="stat-card stat-success">
                <div class="stat-icon">✅</div>
                <div class="stat-content">
                    <h3><?= $stats['active_properties'] ?? 0 ?></h3>
                    <p><?= __('dashboard.active_properties') ?></p>
                </div>
            </div>

            <div class="stat-card stat-warning">
                <div class="stat-icon">📧</div>
                <div class="stat-content">
                    <h3><?= $stats['total_leads'] ?? 0 ?></h3>
                    <p><?= __('dashboard.total_leads') ?></p>
                </div>
            </div>

            <div class="stat-card stat-info">
                <div class="stat-icon">👁️</div>
                <div class="stat-content">
                    <h3><?= number_format($stats['total_views'] ?? 0) ?></h3>
                    <p><?= __('dashboard.total_views') ?></p>
                </div>
            </div>

            <div class="stat-card stat-danger">
                <div class="stat-icon">❤️</div>
                <div class="stat-content">
                    <h3><?= $stats['favorite_count'] ?? 0 ?></h3>
                    <p><?= __('dashboard.favorite_properties') ?></p>
                </div>
            </div>

            <div class="stat-card stat-secondary">
                <div class="stat-icon">⭐</div>
                <div class="stat-content">
                    <h3><?= $stats['featured_properties'] ?? 0 ?></h3>
                    <p><?= __('dashboard.featured_properties') ?></p>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2><?= __('dashboard.recent_properties') ?></h2>
                <a href="<?= url('/dashboard/properties') ?>" class="btn btn-secondary btn-sm">
                    <?= __('common.view_all') ?>
                </a>
            </div>

            <?php if (!empty($recent_properties)): ?>
                <div class="table-responsive">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th><?= __('property.title') ?></th>
                                <th><?= __('property.type') ?></th>
                                <th><?= __('property.price') ?></th>
                                <th><?= __('property.status') ?></th>
                                <th><?= __('dashboard.views') ?></th>
                                <th><?= __('common.actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_properties as $property): ?>
                                <tr>
                                    <td>
                                        <strong><?= esc($property['title']) ?></strong>
                                        <br>
                                        <small><?= esc($property['city_name']) ?>, <?= esc($property['district_name']) ?></small>
                                    </td>
                                    <td><?= __('property.' . $property['type']) ?></td>
                                    <td><?= formatPrice($property['price'], $property['currency']) ?></td>
                                    <td>
                                        <span class="status-badge status-<?= $property['status'] ?>">
                                            <?= __('property.status_' . $property['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= number_format($property['views'] ?? 0) ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="<?= url('/property/' . $property['slug']) ?>" class="btn-icon" title="<?= __('common.view') ?>">👁️</a>
                                            <a href="<?= url('/dashboard/edit-property/' . $property['id']) ?>" class="btn-icon" title="<?= __('common.edit') ?>">✏️</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">🏠</div>
                    <h3><?= __('dashboard.no_properties') ?></h3>
                    <p><?= __('dashboard.add_first_property') ?></p>
                    <a href="<?= url('/dashboard/create-property') ?>" class="btn btn-primary">
                        <?= __('dashboard.add_property') ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Recent Leads -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2><?= __('dashboard.recent_leads') ?></h2>
                <a href="<?= url('/dashboard/leads') ?>" class="btn btn-secondary btn-sm">
                    <?= __('common.view_all') ?>
                </a>
            </div>

            <?php if (!empty($recent_leads)): ?>
                <div class="leads-list">
                    <?php foreach ($recent_leads as $lead): ?>
                        <div class="lead-item <?= $lead['is_read'] ? '' : 'unread' ?>">
                            <div class="lead-header">
                                <strong><?= esc($lead['name']) ?></strong>
                                <span class="lead-time"><?= timeAgo($lead['created_at']) ?></span>
                            </div>
                            <div class="lead-property"><?= esc($lead['property_title']) ?></div>
                            <div class="lead-message"><?= truncate(esc($lead['message']), 100) ?></div>
                            <div class="lead-contact">
                                📧 <?= esc($lead['email']) ?>
                                <?php if (!empty($lead['phone'])): ?>
                                    | 📞 <?= esc($lead['phone']) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state-small">
                    <p><?= __('dashboard.no_leads_yet') ?></p>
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
    position: relative;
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

.badge-count {
    margin-left: auto;
    background: #dc3545;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
}

.dashboard-main {
    min-height: 600px;
}

.dashboard-header {
    margin-bottom: 30px;
}

.dashboard-header h1 {
    margin: 0 0 10px;
    font-size: 32px;
}

.dashboard-header p {
    margin: 0;
    color: #666;
    font-size: 16px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 20px;
    transition: transform 0.2s;
}

.stat-card:hover {
    transform: translateY(-4px);
}

.stat-icon {
    font-size: 48px;
    line-height: 1;
}

.stat-content h3 {
    margin: 0 0 5px;
    font-size: 32px;
}

.stat-content p {
    margin: 0;
    color: #666;
    font-size: 14px;
}

.stat-primary { border-left: 4px solid #007bff; }
.stat-success { border-left: 4px solid #28a745; }
.stat-warning { border-left: 4px solid #ffc107; }
.stat-info { border-left: 4px solid #17a2b8; }
.stat-danger { border-left: 4px solid #dc3545; }
.stat-secondary { border-left: 4px solid #6c757d; }

.dashboard-section {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}

.section-header h2 {
    margin: 0;
    font-size: 24px;
}

.table-responsive {
    overflow-x: auto;
}

.dashboard-table {
    width: 100%;
    border-collapse: collapse;
}

.dashboard-table thead {
    background: #f8f9fa;
}

.dashboard-table th,
.dashboard-table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #e9ecef;
}

.dashboard-table th {
    font-weight: 600;
    color: #495057;
}

.dashboard-table tbody tr:hover {
    background: #f8f9fa;
}

.status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}

.status-active { background: #d4edda; color: #155724; }
.status-pending { background: #fff3cd; color: #856404; }
.status-inactive { background: #f8d7da; color: #721c24; }

.action-buttons {
    display: flex;
    gap: 10px;
}

.btn-icon {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 18px;
    padding: 5px;
    text-decoration: none;
    transition: transform 0.2s;
}

.btn-icon:hover {
    transform: scale(1.2);
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-icon {
    font-size: 80px;
    margin-bottom: 20px;
}

.empty-state h3 {
    margin: 0 0 10px;
    font-size: 24px;
}

.empty-state p {
    margin: 0 0 25px;
    color: #666;
}

.empty-state-small {
    text-align: center;
    padding: 30px;
    color: #666;
}

.leads-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.lead-item {
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #007bff;
}

.lead-item.unread {
    background: #e7f3ff;
    border-left-color: #ffc107;
}

.lead-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
}

.lead-time {
    color: #666;
    font-size: 14px;
}

.lead-property {
    color: #007bff;
    margin-bottom: 8px;
    font-weight: 600;
}

.lead-message {
    margin-bottom: 10px;
    color: #333;
}

.lead-contact {
    font-size: 14px;
    color: #666;
}

@media (max-width: 992px) {
    .dashboard-container {
        grid-template-columns: 1fr;
    }

    .dashboard-sidebar {
        position: static;
    }

    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    }
}

@media (max-width: 576px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .dashboard-section {
        padding: 20px;
    }

    .dashboard-table {
        font-size: 14px;
    }

    .dashboard-table th,
    .dashboard-table td {
        padding: 10px;
    }
}
</style>
