<!-- Filter Bar -->
<div class="filter-bar">
    <div class="filter-tabs">
        <a href="<?= url('/admin/users?status=all') ?>" class="<?= ($filter_status ?? 'all') == 'all' ? 'active' : '' ?>">
            <?= __('common.all') ?> (<?= $counts['all'] ?? 0 ?>)
        </a>
        <a href="<?= url('/admin/users?status=active') ?>" class="<?= ($filter_status ?? '') == 'active' ? 'active' : '' ?>">
            <?= __('user.status_active') ?> (<?= $counts['active'] ?? 0 ?>)
        </a>
        <a href="<?= url('/admin/users?status=inactive') ?>" class="<?= ($filter_status ?? '') == 'inactive' ? 'active' : '' ?>">
            <?= __('user.status_inactive') ?> (<?= $counts['inactive'] ?? 0 ?>)
        </a>
        <a href="<?= url('/admin/users?status=suspended') ?>" class="<?= ($filter_status ?? '') == 'suspended' ? 'active' : '' ?>">
            <?= __('user.status_suspended') ?> (<?= $counts['suspended'] ?? 0 ?>)
        </a>
    </div>

    <div class="filter-actions">
        <input type="text" id="searchInput" placeholder="<?= __('admin.search_users') ?>..." class="search-input">
        <select id="filterRole" class="filter-select">
            <option value=""><?= __('admin.all_roles') ?></option>
            <option value="user"><?= __('user.role_user') ?></option>
            <option value="agent"><?= __('user.role_agent') ?></option>
            <option value="agency"><?= __('user.role_agency') ?></option>
            <option value="admin"><?= __('user.role_admin') ?></option>
        </select>
        <button class="btn btn-primary" onclick="showAddUserModal()">
            ➕ <?= __('admin.add_user') ?>
        </button>
    </div>
</div>

<!-- Statistics Cards -->
<div class="stats-mini-grid">
    <div class="stat-mini-card">
        <div class="stat-mini-icon">👥</div>
        <div class="stat-mini-content">
            <h4><?= number_format($stats['total_users'] ?? 0) ?></h4>
            <p><?= __('admin.total_users') ?></p>
        </div>
    </div>
    <div class="stat-mini-card">
        <div class="stat-mini-icon">✅</div>
        <div class="stat-mini-content">
            <h4><?= number_format($stats['active_users'] ?? 0) ?></h4>
            <p><?= __('admin.active_users') ?></p>
        </div>
    </div>
    <div class="stat-mini-card">
        <div class="stat-mini-icon">📅</div>
        <div class="stat-mini-content">
            <h4><?= number_format($stats['new_today'] ?? 0) ?></h4>
            <p><?= __('admin.new_today') ?></p>
        </div>
    </div>
    <div class="stat-mini-card">
        <div class="stat-mini-icon">📈</div>
        <div class="stat-mini-content">
            <h4><?= number_format($stats['new_this_month'] ?? 0) ?></h4>
            <p><?= __('admin.new_this_month') ?></p>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="admin-table-card">
    <?php if (!empty($users)): ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th width="5%">
                            <input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)">
                        </th>
                        <th width="25%"><?= __('user.name') ?></th>
                        <th width="20%"><?= __('user.email') ?></th>
                        <th width="10%"><?= __('user.role') ?></th>
                        <th width="10%"><?= __('user.status') ?></th>
                        <th width="10%"><?= __('user.properties') ?></th>
                        <th width="12%"><?= __('user.registered_at') ?></th>
                        <th width="8%"><?= __('common.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr class="user-row" data-id="<?= $user['id'] ?>">
                            <td>
                                <input type="checkbox" class="user-checkbox" value="<?= $user['id'] ?>">
                            </td>
                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar">
                                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                    </div>
                                    <div class="user-info">
                                        <strong><?= esc($user['name']) ?></strong>
                                        <?php if (!empty($user['phone'])): ?>
                                            <small>📞 <?= esc($user['phone']) ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td><?= esc($user['email']) ?></td>
                            <td>
                                <span class="role-badge role-<?= $user['role'] ?>">
                                    <?= __('user.role_' . $user['role']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge status-<?= $user['status'] ?>">
                                    <?= __('user.status_' . $user['status']) ?>
                                </span>
                            </td>
                            <td class="properties-cell">
                                <strong><?= $user['property_count'] ?? 0 ?></strong> <?= __('common.properties') ?>
                            </td>
                            <td class="date-cell">
                                <?= date('d.m.Y', strtotime($user['created_at'])) ?>
                                <small><?= timeAgo($user['created_at']) ?></small>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button onclick="viewUser(<?= $user['id'] ?>)"
                                            class="btn-action btn-view"
                                            title="<?= __('common.view') ?>">👁️</button>
                                    <button onclick="editUser(<?= $user['id'] ?>)"
                                            class="btn-action btn-edit"
                                            title="<?= __('common.edit') ?>">✏️</button>
                                    <?php if ($user['status'] == 'active'): ?>
                                        <button onclick="deactivateUser(<?= $user['id'] ?>)"
                                                class="btn-action btn-warning"
                                                title="<?= __('admin.deactivate') ?>">⏸️</button>
                                    <?php else: ?>
                                        <button onclick="activateUser(<?= $user['id'] ?>)"
                                                class="btn-action btn-success"
                                                title="<?= __('admin.activate') ?>">✓</button>
                                    <?php endif; ?>
                                    <button onclick="deleteUser(<?= $user['id'] ?>)"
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
            <button onclick="bulkActivate()" class="btn btn-sm btn-success"><?= __('admin.activate_selected') ?></button>
            <button onclick="bulkDeactivate()" class="btn btn-sm btn-warning"><?= __('admin.deactivate_selected') ?></button>
            <button onclick="bulkDelete()" class="btn btn-sm btn-danger"><?= __('admin.delete_selected') ?></button>
        </div>

        <!-- Pagination -->
        <?php if ($total > $per_page): ?>
            <div class="pagination">
                <?php
                $totalPages = ceil($total / $per_page);
                $currentPage = $page ?? 1;

                if ($currentPage > 1):
                ?>
                    <a href="<?= url('/admin/users?page=' . ($currentPage - 1) . ($filter_status ? '&status=' . $filter_status : '')) ?>" class="pagination-btn prev">
                        ← <?= __('common.previous') ?>
                    </a>
                <?php endif; ?>

                <?php
                $start = max(1, $currentPage - 2);
                $end = min($totalPages, $currentPage + 2);

                if ($start > 1):
                ?>
                    <a href="<?= url('/admin/users?page=1' . ($filter_status ? '&status=' . $filter_status : '')) ?>" class="pagination-btn">1</a>
                    <?php if ($start > 2): ?>
                        <span class="pagination-dots">...</span>
                    <?php endif; ?>
                <?php endif; ?>

                <?php for ($i = $start; $i <= $end; $i++): ?>
                    <a href="<?= url('/admin/users?page=' . $i . ($filter_status ? '&status=' . $filter_status : '')) ?>"
                       class="pagination-btn <?= $i == $currentPage ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <?php if ($end < $totalPages): ?>
                    <?php if ($end < $totalPages - 1): ?>
                        <span class="pagination-dots">...</span>
                    <?php endif; ?>
                    <a href="<?= url('/admin/users?page=' . $totalPages . ($filter_status ? '&status=' . $filter_status : '')) ?>" class="pagination-btn"><?= $totalPages ?></a>
                <?php endif; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="<?= url('/admin/users?page=' . ($currentPage + 1) . ($filter_status ? '&status=' . $filter_status : '')) ?>" class="pagination-btn next">
                        <?= __('common.next') ?> →
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">👥</div>
            <h3><?= __('admin.no_users_found') ?></h3>
            <p><?= __('admin.no_users_desc') ?></p>
        </div>
    <?php endif; ?>
</div>

<!-- User Details Modal (Hidden by default) -->
<div id="userModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal()">&times;</span>
        <h2><?= __('admin.user_details') ?></h2>
        <div id="userModalContent"></div>
    </div>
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
    align-items: center;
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
    min-width: 1100px;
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

.user-cell {
    display: flex;
    align-items: center;
    gap: 12px;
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

.user-info {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.user-info strong {
    color: #2c3e50;
    font-size: 14px;
}

.user-info small {
    color: #7f8c8d;
    font-size: 12px;
}

.role-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
    white-space: nowrap;
}

.role-user { background: #d1ecf1; color: #0c5460; }
.role-agent { background: #d4edda; color: #155724; }
.role-agency { background: #fff3cd; color: #856404; }
.role-admin { background: #f8d7da; color: #721c24; }

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
    white-space: nowrap;
}

.status-active { background: #d4edda; color: #155724; }
.status-inactive { background: #f8d7da; color: #721c24; }
.status-suspended { background: #f8d7da; color: #721c24; }

.properties-cell {
    font-size: 13px;
    color: #7f8c8d;
}

.properties-cell strong {
    color: #3498db;
    font-size: 16px;
}

.date-cell {
    font-size: 13px;
    color: #2c3e50;
}

.date-cell small {
    display: block;
    font-size: 11px;
    color: #95a5a6;
    margin-top: 3px;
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
.btn-edit:hover { background: rgba(243, 156, 18, 0.1); }
.btn-success:hover { background: rgba(39, 174, 96, 0.1); }
.btn-warning:hover { background: rgba(243, 156, 18, 0.1); }
.btn-delete:hover { background: rgba(231, 76, 60, 0.1); color: #e74c3c; }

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

.pagination-dots {
    padding: 0 5px;
    color: #95a5a6;
}

/* Modal */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-content {
    background: white;
    padding: 30px;
    border-radius: 12px;
    max-width: 600px;
    width: 90%;
    max-height: 80vh;
    overflow-y: auto;
    position: relative;
}

.modal-close {
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 28px;
    cursor: pointer;
    color: #95a5a6;
    transition: color 0.2s;
}

.modal-close:hover {
    color: #2c3e50;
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
        align-items: stretch;
    }

    .search-input {
        width: 100%;
    }

    .stats-mini-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    }
}
</style>

<script>
// Select All Checkbox
function toggleSelectAll(checkbox) {
    const checkboxes = document.querySelectorAll('.user-checkbox');
    checkboxes.forEach(cb => cb.checked = checkbox.checked);
    updateBulkActions();
}

// Update bulk actions visibility
function updateBulkActions() {
    const checkboxes = document.querySelectorAll('.user-checkbox:checked');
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
    const checkboxes = document.querySelectorAll('.user-checkbox');
    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateBulkActions);
    });
});

// View user details
function viewUser(userId) {
    // Implementation needed - fetch user details and show in modal
    alert('View user details: ' + userId);
}

// Edit user
function editUser(userId) {
    // Implementation needed - show edit form
    alert('Edit user: ' + userId);
}

// Show add user modal
function showAddUserModal() {
    // Implementation needed
    alert('Add new user form');
}

// Activate user
function activateUser(userId) {
    if (!confirm('<?= __('admin.confirm_activate_user') ?>')) {
        return;
    }

    fetch('<?= url('/admin/users/activate') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ user_id: userId })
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

// Deactivate user
function deactivateUser(userId) {
    if (!confirm('<?= __('admin.confirm_deactivate_user') ?>')) {
        return;
    }

    fetch('<?= url('/admin/users/deactivate') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ user_id: userId })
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

// Delete user
function deleteUser(userId) {
    if (!confirm('<?= __('admin.confirm_delete_user') ?>')) {
        return;
    }

    fetch('<?= url('/admin/users/delete') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ user_id: userId })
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
function bulkActivate() {
    const selected = getSelectedIds();
    if (selected.length === 0 || !confirm('<?= __('admin.confirm_bulk_activate') ?>')) {
        return;
    }

    fetch('<?= url('/admin/users/bulk-activate') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ user_ids: selected })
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

function bulkDeactivate() {
    const selected = getSelectedIds();
    if (selected.length === 0 || !confirm('<?= __('admin.confirm_bulk_deactivate') ?>')) {
        return;
    }

    fetch('<?= url('/admin/users/bulk-deactivate') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ user_ids: selected })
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
    if (selected.length === 0 || !confirm('<?= __('admin.confirm_bulk_delete_users') ?>')) {
        return;
    }

    fetch('<?= url('/admin/users/bulk-delete') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({ user_ids: selected })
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
    const checkboxes = document.querySelectorAll('.user-checkbox:checked');
    return Array.from(checkboxes).map(cb => parseInt(cb.value));
}

function closeModal() {
    document.getElementById('userModal').style.display = 'none';
}
</script>
