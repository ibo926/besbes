<!-- Statistics Grid -->
<div class="stats-grid">
    <div class="stat-card stat-primary">
        <div class="stat-icon">🏠</div>
        <div class="stat-content">
            <h3><?= number_format($stats['total_properties'] ?? 0) ?></h3>
            <p><?= __('admin.total_properties') ?></p>
            <div class="stat-trend">
                <span class="trend-up">↗ +<?= $stats['new_properties_today'] ?? 0 ?> <?= __('admin.today') ?></span>
            </div>
        </div>
    </div>

    <div class="stat-card stat-warning">
        <div class="stat-icon">⏳</div>
        <div class="stat-content">
            <h3><?= number_format($stats['pending_properties'] ?? 0) ?></h3>
            <p><?= __('admin.pending_approval') ?></p>
            <?php if (($stats['pending_properties'] ?? 0) > 0): ?>
                <div class="stat-trend">
                    <a href="<?= url('/admin/properties?status=pending') ?>" class="trend-link">
                        <?= __('admin.review_now') ?> →
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="stat-card stat-success">
        <div class="stat-icon">👥</div>
        <div class="stat-content">
            <h3><?= number_format($stats['total_users'] ?? 0) ?></h3>
            <p><?= __('admin.total_users') ?></p>
            <div class="stat-trend">
                <span class="trend-up">↗ +<?= $stats['new_users_month'] ?? 0 ?> <?= __('admin.this_month') ?></span>
            </div>
        </div>
    </div>

    <div class="stat-card stat-info">
        <div class="stat-icon">🏢</div>
        <div class="stat-content">
            <h3><?= number_format($stats['total_agencies'] ?? 0) ?></h3>
            <p><?= __('admin.total_agencies') ?></p>
            <div class="stat-trend">
                <span>✓ <?= $stats['active_agencies'] ?? 0 ?> <?= __('admin.active') ?></span>
            </div>
        </div>
    </div>

    <div class="stat-card stat-secondary">
        <div class="stat-icon">👁️</div>
        <div class="stat-content">
            <h3><?= number_format($stats['total_views'] ?? 0) ?></h3>
            <p><?= __('admin.total_views') ?></p>
            <div class="stat-trend">
                <span><?= number_format($stats['views_today'] ?? 0) ?> <?= __('admin.today') ?></span>
            </div>
        </div>
    </div>

    <div class="stat-card stat-danger">
        <div class="stat-icon">📧</div>
        <div class="stat-content">
            <h3><?= number_format($stats['total_leads'] ?? 0) ?></h3>
            <p><?= __('admin.total_leads') ?></p>
            <div class="stat-trend">
                <span class="trend-up">↗ +<?= $stats['leads_today'] ?? 0 ?> <?= __('admin.today') ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Chart Section -->
<div class="chart-row">
    <div class="chart-card">
        <div class="card-header">
            <h3><?= __('admin.properties_overview') ?></h3>
            <select id="propertyChartPeriod" class="chart-period-select">
                <option value="7"><?= __('admin.last_7_days') ?></option>
                <option value="30" selected><?= __('admin.last_30_days') ?></option>
                <option value="90"><?= __('admin.last_90_days') ?></option>
            </select>
        </div>
        <div class="chart-body">
            <canvas id="propertiesChart"></canvas>
        </div>
    </div>

    <div class="chart-card">
        <div class="card-header">
            <h3><?= __('admin.user_registrations') ?></h3>
            <select id="userChartPeriod" class="chart-period-select">
                <option value="7"><?= __('admin.last_7_days') ?></option>
                <option value="30" selected><?= __('admin.last_30_days') ?></option>
                <option value="90"><?= __('admin.last_90_days') ?></option>
            </select>
        </div>
        <div class="chart-body">
            <canvas id="usersChart"></canvas>
        </div>
    </div>
</div>

<!-- Content Grid -->
<div class="content-grid">
    <!-- Recent Properties -->
    <div class="content-card">
        <div class="card-header">
            <h3><?= __('admin.recent_properties') ?></h3>
            <a href="<?= url('/admin/properties') ?>" class="btn btn-sm btn-secondary">
                <?= __('common.view_all') ?> →
            </a>
        </div>
        <div class="card-body">
            <?php if (!empty($recent_properties)): ?>
                <div class="property-list">
                    <?php foreach ($recent_properties as $property): ?>
                        <div class="property-item">
                            <img src="<?= !empty($property['main_image']) ? asset('uploads/properties/' . $property['main_image']) : asset('img/placeholder.jpg') ?>"
                                 alt="<?= esc($property['title']) ?>"
                                 class="property-image">
                            <div class="property-details">
                                <h4><?= esc($property['title']) ?></h4>
                                <p class="property-location">📍 <?= esc($property['city_name']) ?>, <?= esc($property['district_name']) ?></p>
                                <p class="property-price"><?= formatPrice($property['price'], $property['currency']) ?></p>
                            </div>
                            <div class="property-status">
                                <span class="status-badge status-<?= $property['status'] ?>">
                                    <?= __('property.status_' . $property['status']) ?>
                                </span>
                                <span class="property-time"><?= timeAgo($property['created_at']) ?></span>
                            </div>
                            <div class="property-actions">
                                <a href="<?= url('/property/' . $property['slug']) ?>" class="btn-icon" title="<?= __('common.view') ?>" target="_blank">👁️</a>
                                <?php if ($property['status'] == 'pending'): ?>
                                    <button onclick="approveProperty(<?= $property['id'] ?>)" class="btn-icon" title="<?= __('admin.approve') ?>">✓</button>
                                    <button onclick="rejectProperty(<?= $property['id'] ?>)" class="btn-icon text-danger" title="<?= __('admin.reject') ?>">✗</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state-small">
                    <p><?= __('admin.no_recent_properties') ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Users -->
    <div class="content-card">
        <div class="card-header">
            <h3><?= __('admin.recent_users') ?></h3>
            <a href="<?= url('/admin/users') ?>" class="btn btn-sm btn-secondary">
                <?= __('common.view_all') ?> →
            </a>
        </div>
        <div class="card-body">
            <?php if (!empty($recent_users)): ?>
                <div class="user-list">
                    <?php foreach ($recent_users as $user): ?>
                        <div class="user-item">
                            <div class="user-avatar">
                                <?= strtoupper(substr($user['name'], 0, 1)) ?>
                            </div>
                            <div class="user-details">
                                <h4><?= esc($user['name']) ?></h4>
                                <p><?= esc($user['email']) ?></p>
                                <p class="user-meta">
                                    <span><?= __('user.role_' . $user['role']) ?></span>
                                    <span class="separator">•</span>
                                    <span><?= timeAgo($user['created_at']) ?></span>
                                </p>
                            </div>
                            <div class="user-status">
                                <span class="status-badge status-<?= $user['status'] ?>">
                                    <?= __('user.status_' . $user['status']) ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state-small">
                    <p><?= __('admin.no_recent_users') ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- System Information -->
<div class="system-info-grid">
    <div class="info-card">
        <div class="info-icon">💾</div>
        <div class="info-content">
            <h4><?= __('admin.database') ?></h4>
            <p><?= $system_info['db_size'] ?? 'N/A' ?></p>
        </div>
    </div>

    <div class="info-card">
        <div class="info-icon">📁</div>
        <div class="info-content">
            <h4><?= __('admin.storage_used') ?></h4>
            <p><?= $system_info['storage_used'] ?? 'N/A' ?></p>
        </div>
    </div>

    <div class="info-card">
        <div class="info-icon">🖼️</div>
        <div class="info-content">
            <h4><?= __('admin.total_images') ?></h4>
            <p><?= number_format($system_info['total_images'] ?? 0) ?></p>
        </div>
    </div>

    <div class="info-card">
        <div class="info-icon">⚡</div>
        <div class="info-content">
            <h4><?= __('admin.system_status') ?></h4>
            <p class="text-success"><?= __('admin.operational') ?></p>
        </div>
    </div>
</div>

<style>
/* Statistics Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    display: flex;
    align-items: flex-start;
    gap: 20px;
    transition: all 0.3s;
    border-left: 4px solid;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.stat-icon {
    font-size: 48px;
    line-height: 1;
}

.stat-content {
    flex: 1;
}

.stat-content h3 {
    margin: 0 0 5px;
    font-size: 36px;
    font-weight: 700;
    color: #2c3e50;
}

.stat-content p {
    margin: 0 0 10px;
    color: #7f8c8d;
    font-size: 14px;
    font-weight: 500;
}

.stat-trend {
    font-size: 13px;
}

.trend-up {
    color: #27ae60;
    font-weight: 600;
}

.trend-down {
    color: #e74c3c;
    font-weight: 600;
}

.trend-link {
    color: #3498db;
    text-decoration: none;
    font-weight: 600;
}

.trend-link:hover {
    text-decoration: underline;
}

.stat-primary { border-left-color: #3498db; }
.stat-success { border-left-color: #27ae60; }
.stat-warning { border-left-color: #f39c12; }
.stat-info { border-left-color: #16a085; }
.stat-danger { border-left-color: #e74c3c; }
.stat-secondary { border-left-color: #95a5a6; }

/* Chart Section */
.chart-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.chart-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}

.card-header {
    padding: 20px 25px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h3 {
    margin: 0;
    font-size: 18px;
    color: #2c3e50;
}

.chart-period-select {
    padding: 6px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 13px;
    outline: none;
    cursor: pointer;
}

.chart-body {
    padding: 25px;
    min-height: 300px;
}

/* Content Grid */
.content-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.content-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}

.card-body {
    padding: 0;
}

/* Property List */
.property-list {
    display: flex;
    flex-direction: column;
}

.property-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px 20px;
    border-bottom: 1px solid #f0f0f0;
    transition: background 0.2s;
}

.property-item:last-child {
    border-bottom: none;
}

.property-item:hover {
    background: #f8f9fa;
}

.property-image {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
}

.property-details {
    flex: 1;
}

.property-details h4 {
    margin: 0 0 5px;
    font-size: 15px;
    color: #2c3e50;
}

.property-location {
    margin: 0 0 5px;
    font-size: 13px;
    color: #7f8c8d;
}

.property-price {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #3498db;
}

.property-status {
    display: flex;
    flex-direction: column;
    gap: 5px;
    align-items: flex-end;
}

.property-time {
    font-size: 12px;
    color: #95a5a6;
}

.property-actions {
    display: flex;
    gap: 8px;
}

.status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
    white-space: nowrap;
}

.status-active { background: #d4edda; color: #155724; }
.status-pending { background: #fff3cd; color: #856404; }
.status-inactive { background: #f8d7da; color: #721c24; }
.status-rejected { background: #f8d7da; color: #721c24; }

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

.text-danger {
    color: #e74c3c;
}

.text-success {
    color: #27ae60;
}

/* User List */
.user-list {
    display: flex;
    flex-direction: column;
}

.user-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px 20px;
    border-bottom: 1px solid #f0f0f0;
    transition: background 0.2s;
}

.user-item:last-child {
    border-bottom: none;
}

.user-item:hover {
    background: #f8f9fa;
}

.user-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: 700;
}

.user-details {
    flex: 1;
}

.user-details h4 {
    margin: 0 0 3px;
    font-size: 15px;
    color: #2c3e50;
}

.user-details p {
    margin: 0 0 3px;
    font-size: 13px;
    color: #7f8c8d;
}

.user-meta {
    font-size: 12px;
    color: #95a5a6;
}

.separator {
    margin: 0 5px;
}

/* System Info */
.system-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.info-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    display: flex;
    align-items: center;
    gap: 15px;
}

.info-icon {
    font-size: 36px;
}

.info-content h4 {
    margin: 0 0 5px;
    font-size: 13px;
    color: #7f8c8d;
}

.info-content p {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: #2c3e50;
}

.empty-state-small {
    text-align: center;
    padding: 40px 20px;
    color: #95a5a6;
}

/* Responsive */
@media (max-width: 992px) {
    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    }

    .chart-row,
    .content-grid {
        grid-template-columns: 1fr;
    }

    .system-info-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    }
}

@media (max-width: 576px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .stat-card {
        padding: 20px;
    }

    .stat-icon {
        font-size: 36px;
    }

    .stat-content h3 {
        font-size: 28px;
    }

    .property-item {
        flex-wrap: wrap;
    }

    .property-image {
        width: 60px;
        height: 60px;
    }

    .property-status {
        width: 100%;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
    }

    .property-actions {
        width: 100%;
        justify-content: flex-end;
    }
}
</style>

<script>
function approveProperty(propertyId) {
    if (!confirm('<?= __('admin.confirm_approve_property') ?>')) {
        return;
    }

    fetch('<?= url('/admin/properties/approve') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ property_id: propertyId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || '<?= __('common.error_occurred') ?>');
        }
    })
    .catch(error => {
        alert('<?= __('common.error_occurred') ?>');
    });
}

function rejectProperty(propertyId) {
    if (!confirm('<?= __('admin.confirm_reject_property') ?>')) {
        return;
    }

    fetch('<?= url('/admin/properties/reject') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ property_id: propertyId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || '<?= __('common.error_occurred') ?>');
        }
    })
    .catch(error => {
        alert('<?= __('common.error_occurred') ?>');
    });
}

// Simple chart placeholders (you can integrate Chart.js later)
document.addEventListener('DOMContentLoaded', function() {
    // Initialize charts here if needed
    console.log('Admin dashboard loaded');
});
</script>
