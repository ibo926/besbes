<div class="page-header">
    <div class="container">
        <h1><?= __('common.properties') ?></h1>
    </div>
</div>

<div class="container">
    <div class="content-with-sidebar">
        <!-- Sidebar Filters -->
        <aside class="sidebar">
            <div class="filter-box">
                <h3><?= __('search.filters') ?></h3>
                <form action="<?= url('/properties') ?>" method="GET">
                    <div class="form-group">
                        <label><?= __('property.type') ?></label>
                        <select name="type">
                            <option value=""><?= __('common.all') ?></option>
                            <option value="apartment" <?= $filters['type'] == 'apartment' ? 'selected' : '' ?>><?= __('property.apartment') ?></option>
                            <option value="villa" <?= $filters['type'] == 'villa' ? 'selected' : '' ?>><?= __('property.villa') ?></option>
                            <option value="house" <?= $filters['type'] == 'house' ? 'selected' : '' ?>><?= __('property.house') ?></option>
                            <option value="land" <?= $filters['type'] == 'land' ? 'selected' : '' ?>><?= __('property.land') ?></option>
                            <option value="office" <?= $filters['type'] == 'office' ? 'selected' : '' ?>><?= __('property.office') ?></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><?= __('property.purpose') ?></label>
                        <select name="purpose">
                            <option value=""><?= __('common.all') ?></option>
                            <option value="sale" <?= $filters['purpose'] == 'sale' ? 'selected' : '' ?>><?= __('property.for_sale') ?></option>
                            <option value="rent" <?= $filters['purpose'] == 'rent' ? 'selected' : '' ?>><?= __('property.for_rent') ?></option>
                            <option value="daily" <?= $filters['purpose'] == 'daily' ? 'selected' : '' ?>><?= __('property.daily') ?></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><?= __('search.city') ?></label>
                        <select name="city_id" id="city_id">
                            <option value=""><?= __('common.all') ?></option>
                            <?php foreach ($cities as $city): ?>
                                <option value="<?= $city['id'] ?>" <?= $filters['city_id'] == $city['id'] ? 'selected' : '' ?>><?= esc($city['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php if (!empty($districts)): ?>
                    <div class="form-group">
                        <label><?= __('search.district') ?></label>
                        <select name="district_id">
                            <option value=""><?= __('common.all') ?></option>
                            <?php foreach ($districts as $district): ?>
                                <option value="<?= $district['id'] ?>" <?= $filters['district_id'] == $district['id'] ? 'selected' : '' ?>><?= esc($district['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label><?= __('search.price_range') ?></label>
                        <div class="price-range">
                            <input type="number" name="min_price" placeholder="<?= __('search.min_price') ?>" value="<?= $filters['min_price'] ?? '' ?>">
                            <span>-</span>
                            <input type="number" name="max_price" placeholder="<?= __('search.max_price') ?>" value="<?= $filters['max_price'] ?? '' ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label><?= __('search.rooms') ?></label>
                        <select name="rooms">
                            <option value=""><?= __('common.all') ?></option>
                            <option value="1" <?= $filters['rooms'] == '1' ? 'selected' : '' ?>>1+</option>
                            <option value="2" <?= $filters['rooms'] == '2' ? 'selected' : '' ?>>2+</option>
                            <option value="3" <?= $filters['rooms'] == '3' ? 'selected' : '' ?>>3+</option>
                            <option value="4" <?= $filters['rooms'] == '4' ? 'selected' : '' ?>>4+</option>
                            <option value="5" <?= $filters['rooms'] == '5' ? 'selected' : '' ?>>5+</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><?= __('search.area_range') ?> (m²)</label>
                        <div class="price-range">
                            <input type="number" name="min_area" placeholder="<?= __('search.min') ?>" value="<?= $filters['min_area'] ?? '' ?>">
                            <span>-</span>
                            <input type="number" name="max_area" placeholder="<?= __('search.max') ?>" value="<?= $filters['max_area'] ?? '' ?>">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block"><?= __('common.search') ?></button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-content-area">
            <div class="results-header">
                <p><?= $total ?> <?= __('search.properties_found') ?></p>
                <div class="sort-options">
                    <select name="sort" onchange="window.location.href='<?= url('/properties') ?>?sort='+this.value">
                        <option value="created_at"><?= __('search.newest') ?></option>
                        <option value="price_asc"><?= __('search.price_low_high') ?></option>
                        <option value="price_desc"><?= __('search.price_high_low') ?></option>
                        <option value="area_asc"><?= __('search.area_small_large') ?></option>
                        <option value="area_desc"><?= __('search.area_large_small') ?></option>
                    </select>
                </div>
            </div>

            <?php if (empty($properties)): ?>
                <div class="no-results">
                    <p><?= __('search.no_properties_found') ?></p>
                </div>
            <?php else: ?>
                <div class="property-grid">
                    <?php foreach ($properties as $property): ?>
                        <div class="property-card">
                            <div class="property-image">
                                <img src="<?= asset('img/placeholder.jpg') ?>" alt="<?= esc($property['title']) ?>" loading="lazy">
                                <span class="badge badge-<?= $property['purpose'] ?>"><?= __('property.' . $property['purpose']) ?></span>
                                <?php if ($property['is_featured']): ?>
                                    <span class="badge badge-featured"><?= __('property.featured') ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="property-info">
                                <h3><a href="<?= url('/property/' . $property['slug']) ?>"><?= esc($property['title']) ?></a></h3>
                                <p class="property-location">
                                    📍 <?= esc($property['city_name'] ?? '') ?>, <?= esc($property['district_name'] ?? '') ?>
                                </p>
                                <p class="property-price"><?= formatPrice($property['price'], $property['currency']) ?></p>
                                <p class="property-details">
                                    🛏️ <?= $property['rooms'] ?> •
                                    🛁 <?= $property['bathrooms'] ?> •
                                    📐 <?= $property['area_size'] ?> m²
                                </p>
                                <div class="property-actions">
                                    <a href="<?= url('/property/' . $property['slug']) ?>" class="btn btn-secondary btn-sm"><?= __('property.details') ?></a>
                                    <button class="btn btn-outline btn-sm favorite-btn" data-property-id="<?= $property['id'] ?>">
                                        ❤️ <?= __('common.favorite') ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total > $filters['per_page']): ?>
                    <div class="pagination">
                        <?php
                        $totalPages = ceil($total / $filters['per_page']);
                        $currentPage = $filters['page'];

                        for ($i = 1; $i <= $totalPages; $i++):
                        ?>
                            <a href="<?= url('/properties?page=' . $i) ?>" class="<?= $i == $currentPage ? 'active' : '' ?>"><?= $i ?></a>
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
.price-range {
    display: flex;
    align-items: center;
    gap: 10px;
}
.price-range input {
    flex: 1;
}
.results-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}
.property-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}
.property-card {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}
.property-card:hover {
    transform: translateY(-4px);
}
.property-image {
    position: relative;
    height: 200px;
}
.property-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #007bff;
    color: white;
    padding: 5px 12px;
    border-radius: 4px;
    font-size: 12px;
}
.property-info {
    padding: 20px;
}
.property-info h3 {
    margin-bottom: 10px;
    font-size: 18px;
}
.property-info h3 a {
    color: #333;
    text-decoration: none;
}
.property-info h3 a:hover {
    color: #007bff;
}
.property-price {
    font-size: 20px;
    font-weight: bold;
    color: #007bff;
    margin: 10px 0;
}
.property-details {
    color: #666;
    margin: 10px 0;
}
.property-actions {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}
.btn-sm {
    padding: 8px 16px;
    font-size: 14px;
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
@media (max-width: 768px) {
    .content-with-sidebar {
        grid-template-columns: 1fr;
    }
    .sidebar {
        position: static;
    }
}
</style>
