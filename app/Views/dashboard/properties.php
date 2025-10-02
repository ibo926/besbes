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
            <a href="<?= url('/dashboard/properties') ?>" class="active">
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
            <h1><?= __('dashboard.my_properties') ?></h1>
            <a href="<?= url('/dashboard/create-property') ?>" class="btn btn-primary">
                ➕ <?= __('dashboard.add_property') ?>
            </a>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <a href="<?= url('/dashboard/properties?status=all') ?>" class="<?= ($filter_status ?? 'all') == 'all' ? 'active' : '' ?>">
                <?= __('common.all') ?> (<?= $counts['all'] ?? 0 ?>)
            </a>
            <a href="<?= url('/dashboard/properties?status=active') ?>" class="<?= ($filter_status ?? '') == 'active' ? 'active' : '' ?>">
                <?= __('property.status_active') ?> (<?= $counts['active'] ?? 0 ?>)
            </a>
            <a href="<?= url('/dashboard/properties?status=pending') ?>" class="<?= ($filter_status ?? '') == 'pending' ? 'active' : '' ?>">
                <?= __('property.status_pending') ?> (<?= $counts['pending'] ?? 0 ?>)
            </a>
            <a href="<?= url('/dashboard/properties?status=inactive') ?>" class="<?= ($filter_status ?? '') == 'inactive' ? 'active' : '' ?>">
                <?= __('property.status_inactive') ?> (<?= $counts['inactive'] ?? 0 ?>)
            </a>
        </div>

        <!-- Properties List -->
        <div class="dashboard-section">
            <?php if (!empty($properties)): ?>
                <div class="table-responsive">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th><?= __('property.title') ?></th>
                                <th><?= __('property.type') ?></th>
                                <th><?= __('property.purpose') ?></th>
                                <th><?= __('property.price') ?></th>
                                <th><?= __('property.status') ?></th>
                                <th><?= __('dashboard.views') ?></th>
                                <th><?= __('dashboard.leads') ?></th>
                                <th><?= __('property.created_at') ?></th>
                                <th><?= __('common.actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($properties as $property): ?>
                                <tr>
                                    <td>
                                        <div class="property-title-cell">
                                            <img src="<?= !empty($property['main_image']) ? asset('uploads/properties/' . $property['main_image']) : asset('img/placeholder.jpg') ?>"
                                                 alt="<?= esc($property['title']) ?>"
                                                 class="property-thumb">
                                            <div>
                                                <strong><?= esc($property['title']) ?></strong>
                                                <br>
                                                <small><?= esc($property['city_name']) ?>, <?= esc($property['district_name']) ?></small>
                                                <?php if ($property['is_featured']): ?>
                                                    <span class="featured-badge">⭐ <?= __('property.featured') ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= __('property.' . $property['type']) ?></td>
                                    <td>
                                        <span class="purpose-badge purpose-<?= $property['purpose'] ?>">
                                            <?= __('property.' . $property['purpose']) ?>
                                        </span>
                                    </td>
                                    <td><?= formatPrice($property['price'], $property['currency']) ?></td>
                                    <td>
                                        <span class="status-badge status-<?= $property['status'] ?>">
                                            <?= __('property.status_' . $property['status']) ?>
                                        </span>
                                    </td>
                                    <td>👁️ <?= number_format($property['views'] ?? 0) ?></td>
                                    <td>📧 <?= $property['leads_count'] ?? 0 ?></td>
                                    <td><?= date('d.m.Y', strtotime($property['created_at'])) ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="<?= url('/property/' . $property['slug']) ?>"
                                               class="btn-icon"
                                               title="<?= __('common.view') ?>"
                                               target="_blank">👁️</a>
                                            <a href="<?= url('/dashboard/edit-property/' . $property['id']) ?>"
                                               class="btn-icon"
                                               title="<?= __('common.edit') ?>">✏️</a>
                                            <button onclick="toggleStatus(<?= $property['id'] ?>, '<?= $property['status'] ?>')"
                                                    class="btn-icon"
                                                    title="<?= __('dashboard.toggle_status') ?>">
                                                <?= $property['status'] == 'active' ? '⏸️' : '▶️' ?>
                                            </button>
                                            <button onclick="deleteProperty(<?= $property['id'] ?>)"
                                                    class="btn-icon text-danger"
                                                    title="<?= __('common.delete') ?>">🗑️</button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($total > $per_page): ?>
                    <div class="pagination">
                        <?php
                        $totalPages = ceil($total / $per_page);
                        $currentPage = $page ?? 1;

                        if ($currentPage > 1):
                        ?>
                            <a href="<?= url('/dashboard/properties?page=' . ($currentPage - 1) . ($filter_status ? '&status=' . $filter_status : '')) ?>" class="prev">
                                ← <?= __('common.previous') ?>
                            </a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="<?= url('/dashboard/properties?page=' . $i . ($filter_status ? '&status=' . $filter_status : '')) ?>"
                               class="<?= $i == $currentPage ? 'active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <a href="<?= url('/dashboard/properties?page=' . ($currentPage + 1) . ($filter_status ? '&status=' . $filter_status : '')) ?>" class="next">
                                <?= __('common.next') ?> →
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">🏠</div>
                    <h3><?= __('dashboard.no_properties_found') ?></h3>
                    <p><?= __('dashboard.add_first_property_desc') ?></p>
                    <a href="<?= url('/dashboard/create-property') ?>" class="btn btn-primary">
                        ➕ <?= __('dashboard.add_property') ?>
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
    margin: 0;
    font-size: 32px;
}

.filter-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
    border-bottom: 2px solid #e9ecef;
}

.filter-tabs a {
    padding: 12px 20px;
    text-decoration: none;
    color: #666;
    border-bottom: 3px solid transparent;
    margin-bottom: -2px;
    transition: all 0.2s;
}

.filter-tabs a:hover {
    color: #007bff;
}

.filter-tabs a.active {
    color: #007bff;
    border-bottom-color: #007bff;
    font-weight: 600;
}

.dashboard-section {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.table-responsive {
    overflow-x: auto;
}

.dashboard-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1200px;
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
    font-size: 14px;
}

.dashboard-table tbody tr:hover {
    background: #f8f9fa;
}

.property-title-cell {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 250px;
}

.property-thumb {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    object-fit: cover;
}

.featured-badge {
    display: inline-block;
    font-size: 11px;
    color: #ffc107;
    margin-left: 5px;
}

.status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
    white-space: nowrap;
}

.status-active { background: #d4edda; color: #155724; }
.status-pending { background: #fff3cd; color: #856404; }
.status-inactive { background: #f8d7da; color: #721c24; }

.purpose-badge {
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
    white-space: nowrap;
}

.purpose-sale { background: #d1ecf1; color: #0c5460; }
.purpose-rent { background: #d4edda; color: #155724; }
.purpose-daily { background: #fff3cd; color: #856404; }

.action-buttons {
    display: flex;
    gap: 8px;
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

.text-danger {
    color: #dc3545;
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

.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 5px;
    margin-top: 30px;
}

.pagination a {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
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

    .filter-tabs {
        overflow-x: auto;
    }
}

@media (max-width: 576px) {
    .dashboard-section {
        padding: 20px;
    }

    .filter-tabs a {
        padding: 10px 15px;
        font-size: 14px;
    }
}
</style>

<script>
function toggleStatus(propertyId, currentStatus) {
    if (!confirm('<?= __('dashboard.confirm_toggle_status') ?>')) {
        return;
    }

    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';

    fetch('<?= url('/dashboard/properties/toggle-status') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({
            property_id: propertyId,
            status: newStatus
        })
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

function deleteProperty(propertyId) {
    if (!confirm('<?= __('dashboard.confirm_delete_property') ?>')) {
        return;
    }

    fetch('<?= url('/dashboard/properties/delete') ?>', {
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
