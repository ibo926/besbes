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
            <a href="<?= url('/dashboard/leads') ?>" class="active">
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
            <div>
                <h1><?= __('dashboard.leads') ?></h1>
                <p><?= __('dashboard.leads_subtitle') ?></p>
            </div>
            <?php if (!empty($leads)): ?>
                <button onclick="markAllAsRead()" class="btn btn-secondary">
                    ✅ <?= __('dashboard.mark_all_read') ?>
                </button>
            <?php endif; ?>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <a href="<?= url('/dashboard/leads?filter=all') ?>" class="<?= ($filter ?? 'all') == 'all' ? 'active' : '' ?>">
                <?= __('common.all') ?> (<?= $counts['all'] ?? 0 ?>)
            </a>
            <a href="<?= url('/dashboard/leads?filter=unread') ?>" class="<?= ($filter ?? '') == 'unread' ? 'active' : '' ?>">
                <?= __('dashboard.unread') ?> (<?= $counts['unread'] ?? 0 ?>)
            </a>
            <a href="<?= url('/dashboard/leads?filter=read') ?>" class="<?= ($filter ?? '') == 'read' ? 'active' : '' ?>">
                <?= __('dashboard.read') ?> (<?= $counts['read'] ?? 0 ?>)
            </a>
        </div>

        <!-- Leads List -->
        <div class="dashboard-section">
            <?php if (!empty($leads)): ?>
                <div class="leads-container">
                    <?php foreach ($leads as $lead): ?>
                        <div class="lead-card <?= $lead['is_read'] ? '' : 'unread' ?>" data-lead-id="<?= $lead['id'] ?>">
                            <div class="lead-header">
                                <div class="lead-from">
                                    <strong><?= esc($lead['name']) ?></strong>
                                    <?php if (!$lead['is_read']): ?>
                                        <span class="unread-badge"><?= __('dashboard.new') ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="lead-time">
                                    <?= timeAgo($lead['created_at']) ?>
                                </div>
                            </div>

                            <div class="lead-property">
                                <a href="<?= url('/property/' . ($lead['property_slug'] ?? '')) ?>" target="_blank">
                                    🏠 <?= esc($lead['property_title'] ?? __('dashboard.deleted_property')) ?>
                                </a>
                            </div>

                            <div class="lead-message">
                                <?= nl2br(esc($lead['message'])) ?>
                            </div>

                            <div class="lead-contact">
                                <div class="contact-item">
                                    <span class="icon">📧</span>
                                    <a href="mailto:<?= esc($lead['email']) ?>"><?= esc($lead['email']) ?></a>
                                </div>
                                <?php if (!empty($lead['phone'])): ?>
                                    <div class="contact-item">
                                        <span class="icon">📞</span>
                                        <a href="tel:<?= esc($lead['phone']) ?>"><?= esc($lead['phone']) ?></a>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="lead-actions">
                                <?php if (!$lead['is_read']): ?>
                                    <button onclick="markAsRead(<?= $lead['id'] ?>)" class="btn btn-sm btn-secondary">
                                        ✅ <?= __('dashboard.mark_read') ?>
                                    </button>
                                <?php endif; ?>
                                <a href="mailto:<?= esc($lead['email']) ?>" class="btn btn-sm btn-primary">
                                    📧 <?= __('dashboard.reply') ?>
                                </a>
                                <button onclick="deleteLead(<?= $lead['id'] ?>)" class="btn btn-sm btn-outline text-danger">
                                    🗑️ <?= __('common.delete') ?>
                                </button>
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
                            <a href="<?= url('/dashboard/leads?page=' . ($currentPage - 1) . ($filter ? '&filter=' . $filter : '')) ?>" class="prev">
                                ← <?= __('common.previous') ?>
                            </a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="<?= url('/dashboard/leads?page=' . $i . ($filter ? '&filter=' . $filter : '')) ?>"
                               class="<?= $i == $currentPage ? 'active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <a href="<?= url('/dashboard/leads?page=' . ($currentPage + 1) . ($filter ? '&filter=' . $filter : '')) ?>" class="next">
                                <?= __('common.next') ?> →
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">📧</div>
                    <h3><?= __('dashboard.no_leads') ?></h3>
                    <p><?= __('dashboard.no_leads_desc') ?></p>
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

.leads-container {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.lead-card {
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 25px;
    transition: all 0.2s;
}

.lead-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.lead-card.unread {
    background: #fff9e6;
    border-color: #ffc107;
    border-left-width: 5px;
}

.lead-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.lead-from {
    display: flex;
    align-items: center;
    gap: 10px;
}

.lead-from strong {
    font-size: 18px;
    color: #333;
}

.unread-badge {
    background: #ffc107;
    color: #856404;
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.lead-time {
    color: #666;
    font-size: 14px;
}

.lead-property {
    margin-bottom: 15px;
    padding: 10px;
    background: white;
    border-radius: 6px;
}

.lead-property a {
    color: #007bff;
    text-decoration: none;
    font-weight: 600;
}

.lead-property a:hover {
    text-decoration: underline;
}

.lead-message {
    margin-bottom: 15px;
    padding: 15px;
    background: white;
    border-radius: 6px;
    color: #333;
    line-height: 1.6;
}

.lead-contact {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 15px;
    padding: 15px;
    background: white;
    border-radius: 6px;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.contact-item .icon {
    font-size: 16px;
}

.contact-item a {
    color: #333;
    text-decoration: none;
}

.contact-item a:hover {
    color: #007bff;
    text-decoration: underline;
}

.lead-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.btn-sm {
    padding: 8px 16px;
    font-size: 14px;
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
    margin: 0;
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
}

@media (max-width: 576px) {
    .dashboard-section {
        padding: 20px;
    }

    .lead-card {
        padding: 20px;
    }

    .lead-actions {
        flex-direction: column;
    }

    .lead-actions .btn {
        width: 100%;
    }

    .filter-tabs {
        overflow-x: auto;
    }
}
</style>

<script>
function markAsRead(leadId) {
    fetch('<?= url('/dashboard/leads/mark-read') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({
            lead_id: leadId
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

function markAllAsRead() {
    if (!confirm('<?= __('dashboard.confirm_mark_all_read') ?>')) {
        return;
    }

    fetch('<?= url('/dashboard/leads/mark-all-read') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        }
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

function deleteLead(leadId) {
    if (!confirm('<?= __('dashboard.confirm_delete_lead') ?>')) {
        return;
    }

    fetch('<?= url('/dashboard/leads/delete') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({
            lead_id: leadId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelector(`[data-lead-id="${leadId}"]`).remove();
        } else {
            alert(data.message || '<?= __('common.error_occurred') ?>');
        }
    })
    .catch(error => {
        alert('<?= __('common.error_occurred') ?>');
    });
}
</script>
