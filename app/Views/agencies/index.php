<div class="page-header">
    <div class="container">
        <h1><?= __('common.agencies') ?></h1>
        <p><?= __('agency.browse_agencies') ?></p>
    </div>
</div>

<div class="container">
    <div class="content-with-sidebar">
        <!-- Sidebar Filters -->
        <aside class="sidebar">
            <div class="filter-box">
                <h3><?= __('search.filters') ?></h3>
                <form action="<?= url('/agencies') ?>" method="GET">
                    <div class="form-group">
                        <label><?= __('search.city') ?></label>
                        <select name="city_id">
                            <option value=""><?= __('common.all') ?></option>
                            <?php foreach ($cities as $city): ?>
                                <option value="<?= $city['id'] ?>" <?= ($filters['city_id'] ?? '') == $city['id'] ? 'selected' : '' ?>><?= esc($city['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><?= __('search.search') ?></label>
                        <input type="text" name="search" placeholder="<?= __('agency.search_agencies') ?>" value="<?= esc($filters['search'] ?? '') ?>">
                    </div>

                    <button type="submit" class="btn btn-primary btn-block"><?= __('common.search') ?></button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-content-area">
            <div class="results-header">
                <p><?= $total ?> <?= __('agency.agencies_found') ?></p>
                <div class="sort-options">
                    <select name="sort" onchange="window.location.href='<?= url('/agencies') ?>?sort='+this.value">
                        <option value="name"><?= __('search.sort_by_name') ?></option>
                        <option value="properties"><?= __('search.sort_by_properties') ?></option>
                        <option value="created_at"><?= __('search.newest') ?></option>
                    </select>
                </div>
            </div>

            <?php if (empty($agencies)): ?>
                <div class="no-results">
                    <p><?= __('agency.no_agencies_found') ?></p>
                </div>
            <?php else: ?>
                <div class="agencies-list">
                    <?php foreach ($agencies as $agency): ?>
                        <div class="agency-card">
                            <div class="agency-header">
                                <?php if ($agency['logo']): ?>
                                    <div class="agency-logo">
                                        <img src="<?= asset('uploads/agencies/' . $agency['logo']) ?>" alt="<?= esc($agency['name']) ?>">
                                    </div>
                                <?php endif; ?>
                                <div class="agency-title">
                                    <h3><a href="<?= url('/agency/' . $agency['slug']) ?>"><?= esc($agency['name']) ?></a></h3>
                                    <?php if ($agency['city_name']): ?>
                                        <p class="agency-location">📍 <?= esc($agency['city_name']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="agency-body">
                                <?php if ($agency['description']): ?>
                                    <p class="agency-description"><?= truncate(esc($agency['description']), 200) ?></p>
                                <?php endif; ?>

                                <div class="agency-stats">
                                    <div class="stat-item">
                                        <span class="stat-value"><?= $agency['property_count'] ?? 0 ?></span>
                                        <span class="stat-label"><?= __('property.properties') ?></span>
                                    </div>
                                    <?php if (isset($agency['active_listings'])): ?>
                                    <div class="stat-item">
                                        <span class="stat-value"><?= $agency['active_listings'] ?></span>
                                        <span class="stat-label"><?= __('property.active_listings') ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="agency-footer">
                                <div class="agency-contact">
                                    <?php if ($agency['phone']): ?>
                                        <a href="tel:<?= esc($agency['phone']) ?>" class="contact-link">
                                            📞 <?= esc($agency['phone']) ?>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($agency['email']): ?>
                                        <a href="mailto:<?= esc($agency['email']) ?>" class="contact-link">
                                            ✉️ <?= esc($agency['email']) ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                                <a href="<?= url('/agency/' . $agency['slug']) ?>" class="btn btn-secondary"><?= __('agency.view_profile') ?></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total > ($filters['per_page'] ?? 12)): ?>
                    <div class="pagination">
                        <?php
                        $perPage = $filters['per_page'] ?? 12;
                        $totalPages = ceil($total / $perPage);
                        $currentPage = $filters['page'] ?? 1;

                        for ($i = 1; $i <= $totalPages; $i++):
                        ?>
                            <a href="<?= url('/agencies?page=' . $i) ?>" class="<?= $i == $currentPage ? 'active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.page-header {
    background: #f8f9fa;
    padding: 40px 0;
    margin-bottom: 30px;
}
.page-header h1 {
    margin-bottom: 10px;
}
.page-header p {
    color: #666;
    font-size: 16px;
}
.content-with-sidebar {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 30px;
    padding: 30px 0;
}
.sidebar {
    position: sticky;
    top: 20px;
    height: fit-content;
}
.filter-box {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.filter-box h3 {
    margin-bottom: 20px;
}
.form-group {
    margin-bottom: 15px;
}
.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
}
.form-group input,
.form-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
}
.results-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}
.agencies-list {
    display: grid;
    gap: 20px;
}
.agency-card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}
.agency-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.agency-header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e0e0e0;
}
.agency-logo {
    width: 80px;
    height: 80px;
    flex-shrink: 0;
}
.agency-logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    border-radius: 8px;
}
.agency-title h3 {
    margin-bottom: 5px;
    font-size: 22px;
}
.agency-title h3 a {
    color: #333;
    text-decoration: none;
}
.agency-title h3 a:hover {
    color: #007bff;
}
.agency-location {
    color: #666;
    font-size: 14px;
}
.agency-body {
    margin-bottom: 20px;
}
.agency-description {
    color: #666;
    line-height: 1.6;
    margin-bottom: 20px;
}
.agency-stats {
    display: flex;
    gap: 30px;
}
.stat-item {
    text-align: center;
}
.stat-value {
    display: block;
    font-size: 24px;
    font-weight: bold;
    color: #007bff;
    margin-bottom: 5px;
}
.stat-label {
    display: block;
    font-size: 12px;
    color: #666;
    text-transform: uppercase;
}
.agency-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 20px;
    border-top: 1px solid #e0e0e0;
}
.agency-contact {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.contact-link {
    color: #666;
    text-decoration: none;
    font-size: 14px;
}
.contact-link:hover {
    color: #007bff;
}
.no-results {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 8px;
}
.pagination {
    display: flex;
    justify-content: center;
    gap: 5px;
    margin-top: 30px;
}
.pagination a {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    text-decoration: none;
    color: #333;
}
.pagination a.active {
    background: #007bff;
    color: white;
    border-color: #007bff;
}
.btn-block {
    width: 100%;
}
@media (max-width: 768px) {
    .content-with-sidebar {
        grid-template-columns: 1fr;
    }
    .sidebar {
        position: static;
    }
    .agency-header {
        flex-direction: column;
        text-align: center;
    }
    .agency-footer {
        flex-direction: column;
        gap: 15px;
    }
    .agency-contact {
        align-items: center;
    }
}
</style>
