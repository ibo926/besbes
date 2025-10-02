<!-- Filter Bar -->
<div class="filter-bar">
    <div class="filter-tabs">
        <a href="<?= url('/admin/agencies?status=all') ?>" class="<?= ($filter_status ?? 'all') == 'all' ? 'active' : '' ?>">
            <?= __('common.all') ?> (<?= $counts['all'] ?? 0 ?>)
        </a>
        <a href="<?= url('/admin/agencies?status=active') ?>" class="<?= ($filter_status ?? '') == 'active' ? 'active' : '' ?>">
            <?= __('agency.status_active') ?> (<?= $counts['active'] ?? 0 ?>)
        </a>
        <a href="<?= url('/admin/agencies?status=pending') ?>" class="<?= ($filter_status ?? '') == 'pending' ? 'active' : '' ?>">
            <?= __('agency.status_pending') ?> (<?= $counts['pending'] ?? 0 ?>)
        </a>
        <a href="<?= url('/admin/agencies?status=inactive') ?>" class="<?= ($filter_status ?? '') == 'inactive' ? 'active' : '' ?>">
            <?= __('agency.status_inactive') ?> (<?= $counts['inactive'] ?? 0 ?>)
        </a>
    </div>

    <div class="filter-actions">
        <input type="text" id="searchInput" placeholder="<?= __('admin.search_agencies') ?>..." class="search-input">
        <select id="filterCity" class="filter-select">
            <option value=""><?= __('admin.all_cities') ?></option>
            <?php if (!empty($cities)): ?>
                <?php foreach ($cities as $city): ?>
                    <option value="<?= $city['id'] ?>"><?= esc($city['name']) ?></option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>
</div>

<!-- Statistics Cards -->
<div class="stats-mini-grid">
    <div class="stat-mini-card">
        <div class="stat-mini-icon">🏢</div>
        <div class="stat-mini-content">
            <h4><?= number_format($stats['total_agencies'] ?? 0) ?></h4>
            <p><?= __('admin.total_agencies') ?></p>
        </div>
    </div>
    <div class="stat-mini-card">
        <div class="stat-mini-icon">✅</div>
        <div class="stat-mini-content">
            <h4><?= number_format($stats['active_agencies'] ?? 0) ?></h4>
            <p><?= __('admin.active_agencies') ?></p>
        </div>
    </div>
    <div class="stat-mini-card">
        <div class="stat-mini-icon">🏠</div>
        <div class="stat-mini-content">
            <h4><?= number_format($stats['total_properties'] ?? 0) ?></h4>
            <p><?= __('admin.total_properties') ?></p>
        </div>
    </div>
    <div class="stat-mini-card">
        <div class="stat-mini-icon">⏳</div>
        <div class="stat-mini-content">
            <h4><?= number_format($stats['pending_agencies'] ?? 0) ?></h4>
            <p><?= __('admin.pending_approval') ?></p>
        </div>
    </div>
</div>

<!-- Agencies Grid -->
<div class="agencies-grid">
    <?php if (!empty($agencies)): ?>
        <?php foreach ($agencies as $agency): ?>
            <div class="agency-card" data-id="<?= $agency['id'] ?>">
                <div class="agency-header">
                    <div class="agency-logo">
                        <?php if (!empty($agency['logo'])): ?>
                            <img src="<?= asset('uploads/agencies/' . $agency['logo']) ?>" alt="<?= esc($agency['name']) ?>">
                        <?php else: ?>
                            <div class="agency-logo-placeholder">
                                <?= strtoupper(substr($agency['name'], 0, 2)) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="agency-status-badge">
                        <span class="status-badge status-<?= $agency['status'] ?>">
                            <?= __('agency.status_' . $agency['status']) ?>
                        </span>
                    </div>
                </div>

                <div class="agency-body">
                    <h3><?= esc($agency['name']) ?></h3>

                    <div class="agency-info">
                        <div class="info-item">
                            <span class="info-icon">📍</span>
                            <span><?= esc($agency['city_name']) ?>, <?= esc($agency['district_name']) ?></span>
                        </div>

                        <?php if (!empty($agency['phone'])): ?>
                            <div class="info-item">
                                <span class="info-icon">📞</span>
                                <span><?= esc($agency['phone']) ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($agency['email'])): ?>
                            <div class="info-item">
                                <span class="info-icon">✉️</span>
                                <span><?= esc($agency['email']) ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($agency['website'])): ?>
                            <div class="info-item">
                                <span class="info-icon">🌐</span>
                                <a href="<?= esc($agency['website']) ?>" target="_blank"><?= __('agency.website') ?></a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="agency-stats">
                        <div class="stat-item">
                            <strong><?= $agency['property_count'] ?? 0 ?></strong>
                            <span><?= __('common.properties') ?></span>
                        </div>
                        <div class="stat-item">
                            <strong><?= $agency['agent_count'] ?? 0 ?></strong>
                            <span><?= __('agency.agents') ?></span>
                        </div>
                        <div class="stat-item">
                            <strong><?= number_format($agency['total_views'] ?? 0) ?></strong>
                            <span><?= __('dashboard.views') ?></span>
                        </div>
                    </div>

                    <?php if (!empty($agency['description'])): ?>
                        <div class="agency-description">
                            <?= truncate(esc($agency['description']), 120) ?>
                        </div>
                    <?php endif; ?>

                    <div class="agency-meta">
                        <small><?= __('agency.member_since') ?>: <?= date('d.m.Y', strtotime($agency['created_at'])) ?></small>
                    </div>
                </div>

                <div class="agency-footer">
                    <a href="<?= url('/agency/' . $agency['slug']) ?>"
                       class="btn btn-sm btn-outline"
                       target="_blank">
                        👁️ <?= __('common.view') ?>
                    </a>

                    <?php if ($agency['status'] == 'pending'): ?>
                        <button onclick="approveAgency(<?= $agency['id'] ?>)"
                                class="btn btn-sm btn-success">
                            ✓ <?= __('admin.approve') ?>
                        </button>
                        <button onclick="rejectAgency(<?= $agency['id'] ?>)"
                                class="btn btn-sm btn-danger">
                            ✗ <?= __('admin.reject') ?>
                        </button>
                    <?php else: ?>
                        <button onclick="toggleAgencyStatus(<?= $agency['id'] ?>, '<?= $agency['status'] ?>')"
                                class="btn btn-sm btn-warning">
                            <?= $agency['status'] == 'active' ? '⏸️ ' . __('admin.deactivate') : '▶️ ' . __('admin.activate') ?>
                        </button>
                    <?php endif; ?>

                    <button onclick="deleteAgency(<?= $agency['id'] ?>)"
                            class="btn btn-sm btn-secondary">
                        🗑️ <?= __('common.delete') ?>
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state-full">
            <div class="empty-icon">🏢</div>
            <h3><?= __('admin.no_agencies_found') ?></h3>
            <p><?= __('admin.no_agencies_desc') ?></p>
        </div>
    <?php endif; ?>
</div>

<!-- Pagination -->
<?php if (!empty($agencies) && $total > $per_page): ?>
    <div class="pagination">
        <?php
        $totalPages = ceil($total / $per_page);
        $currentPage = $page ?? 1;

        if ($currentPage > 1):
        ?>
            <a href="<?= url('/admin/agencies?page=' . ($currentPage - 1) . ($filter_status ? '&status=' . $filter_status : '')) ?>" class="pagination-btn prev">
                ← <?= __('common.previous') ?>
            </a>
        <?php endif; ?>

        <?php
        $start = max(1, $currentPage - 2);
        $end = min($totalPages, $currentPage + 2);

        if ($start > 1):
        ?>
            <a href="<?= url('/admin/agencies?page=1' . ($filter_status ? '&status=' . $filter_status : '')) ?>" class="pagination-btn">1</a>
            <?php if ($start > 2): ?>
                <span class="pagination-dots">...</span>
            <?php endif; ?>
        <?php endif; ?>

        <?php for ($i = $start; $i <= $end; $i++): ?>
            <a href="<?= url('/admin/agencies?page=' . $i . ($filter_status ? '&status=' . $filter_status : '')) ?>"
               class="pagination-btn <?= $i == $currentPage ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if ($end < $totalPages): ?>
            <?php if ($end < $totalPages - 1): ?>
                <span class="pagination-dots">...</span>
            <?php endif; ?>
            <a href="<?= url('/admin/agencies?page=' . $totalPages . ($filter_status ? '&status=' . $filter_status : '')) ?>" class="pagination-btn"><?= $totalPages ?></a>
        <?php endif; ?>

        <?php if ($currentPage < $totalPages): ?>
            <a href="<?= url('/admin/agencies?page=' . ($currentPage + 1) . ($filter_status ? '&status=' . $filter_status : '')) ?>" class="pagination-btn next">
                <?= __('common.next') ?> →
            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<style>
/* Filter Bar */
.filter-bar {
    background: white;
    padding: 20px 25px;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    margin-bottom: 20px;
}

.filter-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e9ecef;
    flex-wrap: wrap;
}

.filter-tabs a {
    padding: 10px 18px;
    text-decoration: none;
    color: #666;
    border-radius: 6px;
    transition: all 0.2s;
    font-weight: 500;
    border: 2px solid transparent;
}

.filter-tabs a:hover {
    background: #f8f9fa;
    color: #2c3e50;
}

.filter-tabs a.active {
    background: #3498db;
    color: white;
    border-color: #3498db;
}

.filter-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.search-input {
    flex: 1;
    min-width: 250px;
    padding: 10px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 6px;
    font-size: 14px;
    outline: none;
    transition: all 0.2s;
}

.search-input:focus {
    border-color: #3498db;
}

.filter-select {
    padding: 10px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 6px;
    font-size: 14px;
    outline: none;
    cursor: pointer;
    background: white;
    transition: all 0.2s;
}

.filter-select:focus {
    border-color: #3498db;
}

/* Mini Stats */
.stats-mini-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.stat-mini-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    display: flex;
    align-items: center;
    gap: 15px;
}

.stat-mini-icon {
    font-size: 36px;
}

.stat-mini-content h4 {
    margin: 0 0 5px;
    font-size: 24px;
    font-weight: 700;
    color: #2c3e50;
}

.stat-mini-content p {
    margin: 0;
    font-size: 13px;
    color: #7f8c8d;
}

/* Agencies Grid */
.agencies-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.agency-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    transition: all 0.3s;
    display: flex;
    flex-direction: column;
}

.agency-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
}

.agency-header {
    padding: 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.agency-logo {
    width: 80px;
    height: 80px;
    border-radius: 12px;
    overflow: hidden;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.agency-logo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.agency-logo-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: 700;
    color: #667eea;
}

.agency-status-badge {
    margin-top: 5px;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
    white-space: nowrap;
}

.status-active { background: #d4edda; color: #155724; }
.status-pending { background: #fff3cd; color: #856404; }
.status-inactive { background: #f8d7da; color: #721c24; }

.agency-body {
    padding: 20px;
    flex: 1;
}

.agency-body h3 {
    margin: 0 0 15px;
    font-size: 20px;
    color: #2c3e50;
}

.agency-info {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 15px;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    color: #7f8c8d;
}

.info-icon {
    font-size: 16px;
    width: 20px;
}

.info-item a {
    color: #3498db;
    text-decoration: none;
}

.info-item a:hover {
    text-decoration: underline;
}

.agency-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    margin-bottom: 15px;
}

.stat-item {
    text-align: center;
}

.stat-item strong {
    display: block;
    font-size: 20px;
    color: #3498db;
    margin-bottom: 5px;
}

.stat-item span {
    display: block;
    font-size: 11px;
    color: #7f8c8d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.agency-description {
    font-size: 14px;
    color: #555;
    line-height: 1.6;
    margin-bottom: 15px;
}

.agency-meta {
    padding-top: 15px;
    border-top: 1px solid #e9ecef;
}

.agency-meta small {
    color: #95a5a6;
    font-size: 12px;
}

.agency-footer {
    padding: 15px 20px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.agency-footer .btn {
    flex: 1;
    min-width: fit-content;
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    padding: 25px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
}

.pagination-btn {
    padding: 8px 14px;
    border: 2px solid #e0e0e0;
    border-radius: 6px;
    text-decoration: none;
    color: #2c3e50;
    font-weight: 500;
    transition: all 0.2s;
    background: white;
}

.pagination-btn:hover {
    background: #3498db;
    color: white;
    border-color: #3498db;
}

.pagination-btn.active {
    background: #3498db;
    color: white;
    border-color: #3498db;
}

.pagination-dots {
    padding: 0 5px;
    color: #95a5a6;
}

/* Empty State */
.empty-state-full {
    grid-column: 1 / -1;
    text-align: center;
    padding: 80px 20px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
}

.empty-icon {
    font-size: 100px;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-state-full h3 {
    margin: 0 0 10px;
    font-size: 24px;
    color: #2c3e50;
}

.empty-state-full p {
    margin: 0;
    color: #7f8c8d;
}

/* Responsive */
@media (max-width: 768px) {
    .agencies-grid {
        grid-template-columns: 1fr;
    }

    .filter-bar {
        padding: 15px;
    }

    .filter-actions {
        flex-direction: column;
    }

    .search-input {
        width: 100%;
    }

    .stats-mini-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    }

    .agency-stats {
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .stat-item strong {
        font-size: 16px;
    }

    .agency-footer {
        flex-direction: column;
    }

    .agency-footer .btn {
        width: 100%;
    }
}
</style>

<script>
// Approve agency
function approveAgency(agencyId) {
    if (!confirm('<?= __('admin.confirm_approve_agency') ?>')) {
        return;
    }

    fetch('<?= url('/admin/agencies/approve') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ agency_id: agencyId })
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

// Reject agency
function rejectAgency(agencyId) {
    if (!confirm('<?= __('admin.confirm_reject_agency') ?>')) {
        return;
    }

    fetch('<?= url('/admin/agencies/reject') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ agency_id: agencyId })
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

// Toggle agency status
function toggleAgencyStatus(agencyId, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';

    if (!confirm('<?= __('admin.confirm_toggle_status') ?>')) {
        return;
    }

    fetch('<?= url('/admin/agencies/toggle-status') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ agency_id: agencyId, status: newStatus })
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

// Delete agency
function deleteAgency(agencyId) {
    if (!confirm('<?= __('admin.confirm_delete_agency') ?>')) {
        return;
    }

    fetch('<?= url('/admin/agencies/delete') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ agency_id: agencyId })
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
</script>
