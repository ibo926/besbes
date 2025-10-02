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
            <a href="<?= url('/dashboard/favorites') ?>">
                <span class="icon">❤️</span>
                <?= __('dashboard.favorites') ?>
            </a>
            <a href="<?= url('/dashboard/profile') ?>" class="active">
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
                <h1><?= __('dashboard.profile') ?></h1>
                <p><?= __('dashboard.profile_subtitle') ?></p>
            </div>
        </div>

        <!-- Profile Information -->
        <div class="dashboard-section">
            <div class="section-title">
                <h3>👤 <?= __('dashboard.personal_info') ?></h3>
            </div>

            <form action="<?= url('/dashboard/profile/update') ?>" method="POST" enctype="multipart/form-data" class="profile-form">
                <?= csrf_field() ?>

                <div class="avatar-upload-section">
                    <div class="avatar-preview">
                        <img src="<?= !empty($user['avatar']) ? asset('uploads/avatars/' . $user['avatar']) : asset('img/default-avatar.png') ?>"
                             alt="<?= esc($user['name']) ?>"
                             id="avatar_preview">
                    </div>
                    <div class="avatar-upload-info">
                        <label for="avatar" class="btn btn-secondary">
                            📷 <?= __('dashboard.change_avatar') ?>
                        </label>
                        <input type="file" name="avatar" id="avatar" accept="image/*" style="display: none;">
                        <small><?= __('dashboard.avatar_help_text') ?></small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label><?= __('auth.name') ?> <span class="required">*</span></label>
                        <input type="text" name="name" required value="<?= old('name', $user['name']) ?>">
                        <?php if (error('name')): ?>
                            <span class="error"><?= esc(error('name')) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label><?= __('auth.email') ?> <span class="required">*</span></label>
                        <input type="email" name="email" required value="<?= old('email', $user['email']) ?>">
                        <?php if (error('email')): ?>
                            <span class="error"><?= esc(error('email')) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label><?= __('auth.phone') ?></label>
                        <input type="tel" name="phone" value="<?= old('phone', $user['phone'] ?? '') ?>" placeholder="+90 555 000 0000">
                        <?php if (error('phone')): ?>
                            <span class="error"><?= esc(error('phone')) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label><?= __('auth.user_type') ?></label>
                        <select name="user_type">
                            <option value="individual" <?= old('user_type', $user['user_type'] ?? 'individual') == 'individual' ? 'selected' : '' ?>><?= __('auth.individual') ?></option>
                            <option value="agent" <?= old('user_type', $user['user_type'] ?? '') == 'agent' ? 'selected' : '' ?>><?= __('auth.agent') ?></option>
                            <option value="agency" <?= old('user_type', $user['user_type'] ?? '') == 'agency' ? 'selected' : '' ?>><?= __('auth.agency') ?></option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group full-width">
                        <label><?= __('auth.bio') ?></label>
                        <textarea name="bio" rows="4" placeholder="<?= __('dashboard.bio_placeholder') ?>"><?= old('bio', $user['bio'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        ✅ <?= __('dashboard.save_changes') ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- Change Password -->
        <div class="dashboard-section">
            <div class="section-title">
                <h3>🔒 <?= __('dashboard.change_password') ?></h3>
            </div>

            <form action="<?= url('/dashboard/profile/change-password') ?>" method="POST" class="password-form">
                <?= csrf_field() ?>

                <div class="form-row">
                    <div class="form-group">
                        <label><?= __('auth.current_password') ?> <span class="required">*</span></label>
                        <input type="password" name="current_password" required>
                        <?php if (error('current_password')): ?>
                            <span class="error"><?= esc(error('current_password')) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label><?= __('auth.new_password') ?> <span class="required">*</span></label>
                        <input type="password" name="new_password" required>
                        <?php if (error('new_password')): ?>
                            <span class="error"><?= esc(error('new_password')) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label><?= __('auth.confirm_password') ?> <span class="required">*</span></label>
                        <input type="password" name="confirm_password" required>
                        <?php if (error('confirm_password')): ?>
                            <span class="error"><?= esc(error('confirm_password')) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        🔑 <?= __('dashboard.update_password') ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- Account Settings -->
        <div class="dashboard-section">
            <div class="section-title">
                <h3>⚙️ <?= __('dashboard.account_settings') ?></h3>
            </div>

            <div class="settings-list">
                <div class="setting-item">
                    <div class="setting-info">
                        <h4><?= __('dashboard.email_notifications') ?></h4>
                        <p><?= __('dashboard.email_notifications_desc') ?></p>
                    </div>
                    <div class="setting-control">
                        <label class="toggle-switch">
                            <input type="checkbox" id="email_notifications" <?= ($user['email_notifications'] ?? true) ? 'checked' : '' ?>>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <div class="setting-item">
                    <div class="setting-info">
                        <h4><?= __('dashboard.lead_notifications') ?></h4>
                        <p><?= __('dashboard.lead_notifications_desc') ?></p>
                    </div>
                    <div class="setting-control">
                        <label class="toggle-switch">
                            <input type="checkbox" id="lead_notifications" <?= ($user['lead_notifications'] ?? true) ? 'checked' : '' ?>>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <div class="setting-item">
                    <div class="setting-info">
                        <h4><?= __('dashboard.profile_visibility') ?></h4>
                        <p><?= __('dashboard.profile_visibility_desc') ?></p>
                    </div>
                    <div class="setting-control">
                        <label class="toggle-switch">
                            <input type="checkbox" id="profile_visibility" <?= ($user['profile_visibility'] ?? true) ? 'checked' : '' ?>>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Statistics -->
        <div class="dashboard-section">
            <div class="section-title">
                <h3>📊 <?= __('dashboard.account_statistics') ?></h3>
            </div>

            <div class="stats-grid-small">
                <div class="stat-item">
                    <div class="stat-label"><?= __('dashboard.member_since') ?></div>
                    <div class="stat-value"><?= date('d.m.Y', strtotime($user['created_at'])) ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-label"><?= __('dashboard.last_login') ?></div>
                    <div class="stat-value"><?= isset($user['last_login_at']) ? timeAgo($user['last_login_at']) : __('dashboard.never') ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-label"><?= __('dashboard.total_properties') ?></div>
                    <div class="stat-value"><?= $stats['total_properties'] ?? 0 ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-label"><?= __('dashboard.total_leads') ?></div>
                    <div class="stat-value"><?= $stats['total_leads'] ?? 0 ?></div>
                </div>
            </div>
        </div>

        <!-- Danger Zone -->
        <div class="dashboard-section danger-zone">
            <div class="section-title">
                <h3>⚠️ <?= __('dashboard.danger_zone') ?></h3>
            </div>

            <div class="danger-content">
                <div class="danger-info">
                    <h4><?= __('dashboard.delete_account') ?></h4>
                    <p><?= __('dashboard.delete_account_desc') ?></p>
                </div>
                <button onclick="confirmDeleteAccount()" class="btn btn-danger">
                    🗑️ <?= __('dashboard.delete_account') ?>
                </button>
            </div>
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

.dashboard-section {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 25px;
}

.section-title {
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}

.section-title h3 {
    margin: 0;
    font-size: 20px;
    color: #333;
}

.avatar-upload-section {
    display: flex;
    align-items: center;
    gap: 25px;
    margin-bottom: 30px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
}

.avatar-preview {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid #007bff;
}

.avatar-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-upload-info {
    flex: 1;
}

.avatar-upload-info small {
    display: block;
    margin-top: 10px;
    color: #666;
}

.profile-form,
.password-form {
    max-width: 700px;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

.required {
    color: #dc3545;
}

.form-group input,
.form-group select,
.form-group textarea {
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
    transition: border-color 0.2s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #007bff;
}

.form-group textarea {
    resize: vertical;
    font-family: inherit;
}

.error {
    color: #dc3545;
    font-size: 13px;
    margin-top: 5px;
}

.form-actions {
    margin-top: 25px;
}

.settings-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.setting-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
}

.setting-info h4 {
    margin: 0 0 5px;
    font-size: 16px;
    color: #333;
}

.setting-info p {
    margin: 0;
    font-size: 14px;
    color: #666;
}

.toggle-switch {
    position: relative;
    display: inline-block;
    width: 54px;
    height: 28px;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    transition: 0.4s;
    border-radius: 28px;
}

.toggle-slider:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 4px;
    bottom: 4px;
    background-color: white;
    transition: 0.4s;
    border-radius: 50%;
}

.toggle-switch input:checked + .toggle-slider {
    background-color: #007bff;
}

.toggle-switch input:checked + .toggle-slider:before {
    transform: translateX(26px);
}

.stats-grid-small {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.stat-item {
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
    text-align: center;
}

.stat-label {
    font-size: 14px;
    color: #666;
    margin-bottom: 8px;
}

.stat-value {
    font-size: 24px;
    font-weight: bold;
    color: #333;
}

.danger-zone {
    border: 2px solid #dc3545;
}

.danger-zone .section-title {
    border-bottom-color: #dc3545;
}

.danger-zone .section-title h3 {
    color: #dc3545;
}

.danger-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

.danger-info h4 {
    margin: 0 0 5px;
    font-size: 18px;
    color: #333;
}

.danger-info p {
    margin: 0;
    color: #666;
}

.btn-danger {
    background: #dc3545;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.2s;
}

.btn-danger:hover {
    background: #c82333;
}

@media (max-width: 992px) {
    .dashboard-container {
        grid-template-columns: 1fr;
    }

    .dashboard-sidebar {
        position: static;
    }

    .form-row {
        grid-template-columns: 1fr;
    }

    .danger-content {
        flex-direction: column;
        align-items: stretch;
    }

    .danger-content .btn {
        width: 100%;
    }
}

@media (max-width: 576px) {
    .dashboard-section {
        padding: 20px;
    }

    .avatar-upload-section {
        flex-direction: column;
        text-align: center;
    }

    .setting-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

    .stats-grid-small {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Avatar preview
document.getElementById('avatar').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatar_preview').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

// Toggle settings
document.querySelectorAll('.toggle-switch input').forEach(toggle => {
    toggle.addEventListener('change', function() {
        const setting = this.id;
        const value = this.checked;

        fetch('<?= url('/dashboard/profile/update-settings') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?= csrf_token() ?>'
            },
            body: JSON.stringify({
                setting: setting,
                value: value
            })
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                this.checked = !value; // Revert on error
                alert(data.message || '<?= __('common.error_occurred') ?>');
            }
        })
        .catch(error => {
            this.checked = !value; // Revert on error
            alert('<?= __('common.error_occurred') ?>');
        });
    });
});

// Delete account confirmation
function confirmDeleteAccount() {
    if (confirm('<?= __('dashboard.confirm_delete_account') ?>')) {
        if (confirm('<?= __('dashboard.confirm_delete_account_final') ?>')) {
            // Proceed with account deletion
            fetch('<?= url('/dashboard/profile/delete-account') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?= csrf_token() ?>'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = '<?= url('/') ?>';
                } else {
                    alert(data.message || '<?= __('common.error_occurred') ?>');
                }
            })
            .catch(error => {
                alert('<?= __('common.error_occurred') ?>');
            });
        }
    }
}
</script>
