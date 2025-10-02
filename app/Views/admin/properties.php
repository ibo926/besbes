<!-- Filter Bar -->
<div class="filter-bar">
    <div class="filter-tabs">
        <a href="<?= url('/admin/properties?status=all') ?>" class="<?= ($filter_status ?? 'all') == 'all' ? 'active' : '' ?>">
            <?= __('common.all') ?> (<?= $counts['all'] ?? 0 ?>)
        </a>
        <a href="<?= url('/admin/properties?status=active') ?>" class="<?= ($filter_status ?? '') == 'active' ? 'active' : '' ?>">
            <?= __('property.status_active') ?> (<?= $counts['active'] ?? 0 ?>)
        </a>
        <a href="<?= url('/admin/properties?status=pending') ?>" class="<?= ($filter_status ?? '') == 'pending' ? 'active' : '' ?>">
            <?= __('property.status_pending') ?> (<?= $counts['pending'] ?? 0 ?>)
        </a>
        <a href="<?= url('/admin/properties?status=inactive') ?>" class="<?= ($filter_status ?? '') == 'inactive' ? 'active' : '' ?>">
            <?= __('property.status_inactive') ?> (<?= $counts['inactive'] ?? 0 ?>)
        </a>
        <a href="<?= url('/admin/properties?status=rejected') ?>" class="<?= ($filter_status ?? '') == 'rejected' ? 'active' : '' ?>">
            <?= __('property.status_rejected') ?> (<?= $counts['rejected'] ?? 0 ?>)
        </a>
    </div>

    <div class="filter-actions">
        <input type="text" id="searchInput" placeholder="<?= __('admin.search_properties') ?>..." class="search-input">
        <select id="filterPurpose" class="filter-select">
            <option value=""><?= __('admin.all_purposes') ?></option>
            <option value="sale"><?= __('property.sale') ?></option>
            <option value="rent"><?= __('property.rent') ?></option>
            <option value="daily"><?= __('property.daily') ?></option>
        </select>
        <select id="filterType" class="filter-select">
            <option value=""><?= __('admin.all_types') ?></option>
            <option value="apartment"><?= __('property.apartment') ?></option>
            <option value="villa"><?= __('property.villa') ?></option>
            <option value="house"><?= __('property.house') ?></option>
            <option value="land"><?= __('property.land') ?></option>
            <option value="office"><?= __('property.office') ?></option>
            <option value="commercial"><?= __('property.commercial') ?></option>
        </select>
    </div>
</div>

<!-- Properties Table -->
<div class="admin-table-card">
    <?php if (!empty($properties)): ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th width="5%">
                            <input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)">
                        </th>
                        <th width="30%"><?= __('property.title') ?></th>
                        <th width="10%"><?= __('property.type') ?></th>
                        <th width="10%"><?= __('property.purpose') ?></th>
                        <th width="12%"><?= __('property.price') ?></th>
                        <th width="10%"><?= __('property.owner') ?></th>
                        <th width="8%"><?= __('property.status') ?></th>
                        <th width="8%"><?= __('dashboard.views') ?></th>
                        <th width="12%"><?= __('common.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($properties as $property): ?>
                        <tr class="property-row" data-id="<?= $property['id'] ?>">
                            <td>
                                <input type="checkbox" class="property-checkbox" value="<?= $property['id'] ?>">
                            </td>
                            <td>
                                <div class="property-cell">
                                    <img src="<?= !empty($property['main_image']) ? asset('uploads/properties/' . $property['main_image']) : asset('img/placeholder.jpg') ?>"
                                         alt="<?= esc($property['title']) ?>"
                                         class="property-thumb">
                                    <div class="property-info">
                                        <strong><?= esc($property['title']) ?></strong>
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
                            <td class="price-cell"><?= formatPrice($property['price'], $property['currency']) ?></td>
                            <td>
                                <div class="owner-cell">
                                    <strong><?= esc($property['owner_name']) ?></strong>
                                    <small><?= esc($property['owner_email']) ?></small>
                                </div>
                            </td>
                            <td>
                                <span class="status-badge status-<?= $property['status'] ?>">
                                    <?= __('property.status_' . $property['status']) ?>
                                </span>
                            </td>
                            <td class="views-cell">
                                <span>👁️ <?= number_format($property['views'] ?? 0) ?></span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="<?= url('/property/' . $property['slug']) ?>"
                                       class="btn-action btn-view"
                                       title="<?= __('common.view') ?>"
                                       target="_blank">👁️</a>

                                    <?php if ($property['status'] == 'pending'): ?>
                                        <button onclick="approveProperty(<?= $property['id'] ?>)"
                                                class="btn-action btn-success"
                                                title="<?= __('admin.approve') ?>">✓</button>
                                        <button onclick="rejectProperty(<?= $property['id'] ?>)"
                                                class="btn-action btn-danger"
                                                title="<?= __('admin.reject') ?>">✗</button>
                                    <?php else: ?>
                                        <button onclick="toggleStatus(<?= $property['id'] ?>, '<?= $property['status'] ?>')"
                                                class="btn-action btn-warning"
                                                title="<?= __('admin.toggle_status') ?>">
                                            <?= $property['status'] == 'active' ? '⏸️' : '▶️' ?>
                                        </button>
                                    <?php endif; ?>

                                    <button onclick="toggleFeatured(<?= $property['id'] ?>, <?= $property['is_featured'] ? 'true' : 'false' ?>)"
                                            class="btn-action <?= $property['is_featured'] ? 'btn-featured' : '' ?>"
                                            title="<?= __('admin.toggle_featured') ?>">⭐</button>

                                    <button onclick="deleteProperty(<?= $property['id'] ?>)"
                                            class="btn-action btn-delete"
                                            title="<?= __('common.delete') ?>">🗑️</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Bulk Actions -->
        <div class="bulk-actions" id="bulkActions" style="display: none;">
            <span id="selectedCount">0</span> <?= __('admin.items_selected') ?>
            <button onclick="bulkApprove()" class="btn btn-sm btn-success"><?= __('admin.approve_selected') ?></button>
            <button onclick="bulkReject()" class="btn btn-sm btn-danger"><?= __('admin.reject_selected') ?></button>
            <button onclick="bulkDelete()" class="btn btn-sm btn-secondary"><?= __('admin.delete_selected') ?></button>
        </div>

        <!-- Pagination -->
        <?php if ($total > $per_page): ?>
            <div class="pagination">
                <?php
                $totalPages = ceil($total / $per_page);
                $currentPage = $page ?? 1;

                if ($currentPage > 1):
                ?>
                    <a href="<?= url('/admin/properties?page=' . ($currentPage - 1) . ($filter_status ? '&status=' . $filter_status : '')) ?>" class="pagination-btn prev">
                        ← <?= __('common.previous') ?>
                    </a>
                <?php endif; ?>

                <?php
                $start = max(1, $currentPage - 2);
                $end = min($totalPages, $currentPage + 2);

                if ($start > 1):
                ?>
                    <a href="<?= url('/admin/properties?page=1' . ($filter_status ? '&status=' . $filter_status : '')) ?>" class="pagination-btn">1</a>
                    <?php if ($start > 2): ?>
                        <span class="pagination-dots">...</span>
                    <?php endif; ?>
                <?php endif; ?>

                <?php for ($i = $start; $i <= $end; $i++): ?>
                    <a href="<?= url('/admin/properties?page=' . $i . ($filter_status ? '&status=' . $filter_status : '')) ?>"
                       class="pagination-btn <?= $i == $currentPage ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <?php if ($end < $totalPages): ?>
                    <?php if ($end < $totalPages - 1): ?>
                        <span class="pagination-dots">...</span>
                    <?php endif; ?>
                    <a href="<?= url('/admin/properties?page=' . $totalPages . ($filter_status ? '&status=' . $filter_status : '')) ?>" class="pagination-btn"><?= $totalPages ?></a>
                <?php endif; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="<?= url('/admin/properties?page=' . ($currentPage + 1) . ($filter_status ? '&status=' . $filter_status : '')) ?>" class="pagination-btn next">
                        <?= __('common.next') ?> →
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">🏠</div>
            <h3><?= __('admin.no_properties_found') ?></h3>
            <p><?= __('admin.no_properties_desc') ?></p>
        </div>
    <?php endif; ?>
</div>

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

/* Admin Table */
.admin-table-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}

.table-responsive {
    overflow-x: auto;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1200px;
}

.admin-table thead {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.admin-table thead th {
    padding: 15px;
    text-align: left;
    font-weight: 600;
    color: white;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.admin-table tbody tr {
    border-bottom: 1px solid #e9ecef;
    transition: background 0.2s;
}

.admin-table tbody tr:hover {
    background: #f8f9fa;
}

.admin-table tbody td {
    padding: 15px;
    vertical-align: middle;
}

.property-cell {
    display: flex;
    align-items: center;
    gap: 12px;
}

.property-thumb {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #e0e0e0;
}

.property-info {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.property-info strong {
    color: #2c3e50;
    font-size: 14px;
}

.property-info small {
    color: #7f8c8d;
    font-size: 12px;
}

.featured-badge {
    display: inline-block;
    font-size: 11px;
    color: #f39c12;
    font-weight: 600;
}

.purpose-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
    white-space: nowrap;
}

.purpose-sale { background: #d1ecf1; color: #0c5460; }
.purpose-rent { background: #d4edda; color: #155724; }
.purpose-daily { background: #fff3cd; color: #856404; }

.price-cell {
    font-weight: 700;
    color: #3498db;
    font-size: 15px;
}

.owner-cell {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.owner-cell strong {
    font-size: 13px;
    color: #2c3e50;
}

.owner-cell small {
    font-size: 11px;
    color: #7f8c8d;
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
.status-rejected { background: #f8d7da; color: #721c24; }

.views-cell {
    font-size: 13px;
    color: #7f8c8d;
}

.action-buttons {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}

.btn-action {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 16px;
    padding: 6px 10px;
    text-decoration: none;
    transition: all 0.2s;
    border-radius: 4px;
}

.btn-action:hover {
    transform: scale(1.15);
}

.btn-view:hover { background: rgba(52, 152, 219, 0.1); }
.btn-success:hover { background: rgba(39, 174, 96, 0.1); }
.btn-danger:hover { background: rgba(231, 76, 60, 0.1); }
.btn-warning:hover { background: rgba(243, 156, 18, 0.1); }
.btn-delete:hover { background: rgba(231, 76, 60, 0.1); color: #e74c3c; }

.btn-featured {
    filter: grayscale(0);
}

/* Bulk Actions */
.bulk-actions {
    padding: 15px 25px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
    display: flex;
    align-items: center;
    gap: 15px;
}

#selectedCount {
    font-weight: 700;
    color: #3498db;
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    padding: 25px;
    border-top: 1px solid #e9ecef;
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

.pagination-btn.prev,
.pagination-btn.next {
    font-weight: 600;
}

.pagination-dots {
    padding: 0 5px;
    color: #95a5a6;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 80px 20px;
}

.empty-icon {
    font-size: 100px;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-state h3 {
    margin: 0 0 10px;
    font-size: 24px;
    color: #2c3e50;
}

.empty-state p {
    margin: 0;
    color: #7f8c8d;
}

/* Responsive */
@media (max-width: 768px) {
    .filter-bar {
        padding: 15px;
    }

    .filter-actions {
        flex-direction: column;
    }

    .search-input {
        width: 100%;
    }

    .pagination {
        flex-wrap: wrap;
    }

    .pagination-btn {
        padding: 6px 10px;
        font-size: 13px;
    }

    .bulk-actions {
        flex-wrap: wrap;
    }
}
</style>

<script>
// Select All Checkbox
function toggleSelectAll(checkbox) {
    const checkboxes = document.querySelectorAll('.property-checkbox');
    checkboxes.forEach(cb => cb.checked = checkbox.checked);
    updateBulkActions();
}

// Update bulk actions visibility
function updateBulkActions() {
    const checkboxes = document.querySelectorAll('.property-checkbox:checked');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCount = document.getElementById('selectedCount');

    if (checkboxes.length > 0) {
        bulkActions.style.display = 'flex';
        selectedCount.textContent = checkboxes.length;
    } else {
        bulkActions.style.display = 'none';
    }
}

// Add event listeners to checkboxes
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.property-checkbox');
    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateBulkActions);
    });
});

// Approve property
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

// Reject property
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

// Toggle status
function toggleStatus(propertyId, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';

    if (!confirm('<?= __('admin.confirm_toggle_status') ?>')) {
        return;
    }

    fetch('<?= url('/admin/properties/toggle-status') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ property_id: propertyId, status: newStatus })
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

// Toggle featured
function toggleFeatured(propertyId, isFeatured) {
    fetch('<?= url('/admin/properties/toggle-featured') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ property_id: propertyId, is_featured: !isFeatured })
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

// Delete property
function deleteProperty(propertyId) {
    if (!confirm('<?= __('admin.confirm_delete_property') ?>')) {
        return;
    }

    fetch('<?= url('/admin/properties/delete') ?>', {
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

// Bulk operations
function bulkApprove() {
    const selected = getSelectedIds();
    if (selected.length === 0 || !confirm('<?= __('admin.confirm_bulk_approve') ?>')) {
        return;
    }

    fetch('<?= url('/admin/properties/bulk-approve') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ property_ids: selected })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || '<?= __('common.error_occurred') ?>');
        }
    });
}

function bulkReject() {
    const selected = getSelectedIds();
    if (selected.length === 0 || !confirm('<?= __('admin.confirm_bulk_reject') ?>')) {
        return;
    }

    fetch('<?= url('/admin/properties/bulk-reject') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ property_ids: selected })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || '<?= __('common.error_occurred') ?>');
        }
    });
}

function bulkDelete() {
    const selected = getSelectedIds();
    if (selected.length === 0 || !confirm('<?= __('admin.confirm_bulk_delete') ?>')) {
        return;
    }

    fetch('<?= url('/admin/properties/bulk-delete') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ property_ids: selected })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || '<?= __('common.error_occurred') ?>');
        }
    });
}

function getSelectedIds() {
    const checkboxes = document.querySelectorAll('.property-checkbox:checked');
    return Array.from(checkboxes).map(cb => parseInt(cb.value));
}
</script>
