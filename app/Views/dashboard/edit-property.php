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
            <div>
                <h1><?= __('dashboard.edit_property') ?></h1>
                <p><?= __('dashboard.edit_property_subtitle') ?></p>
            </div>
            <a href="<?= url('/dashboard/properties') ?>" class="btn btn-secondary">
                ← <?= __('common.back') ?>
            </a>
        </div>

        <div class="dashboard-section">
            <form action="<?= url('/dashboard/edit-property/' . $property['id']) ?>" method="POST" enctype="multipart/form-data" class="property-form">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">

                <!-- Basic Information -->
                <div class="form-section">
                    <h3 class="form-section-title">📝 <?= __('property.basic_info') ?></h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label><?= __('property.title') ?> <span class="required">*</span></label>
                            <input type="text" name="title" required value="<?= old('title', $property['title']) ?>" placeholder="<?= __('property.title_placeholder') ?>">
                            <?php if (error('title')): ?>
                                <span class="error"><?= esc(error('title')) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><?= __('property.type') ?> <span class="required">*</span></label>
                            <select name="type" required>
                                <option value=""><?= __('common.select') ?></option>
                                <option value="apartment" <?= old('type', $property['type']) == 'apartment' ? 'selected' : '' ?>><?= __('property.apartment') ?></option>
                                <option value="villa" <?= old('type', $property['type']) == 'villa' ? 'selected' : '' ?>><?= __('property.villa') ?></option>
                                <option value="house" <?= old('type', $property['type']) == 'house' ? 'selected' : '' ?>><?= __('property.house') ?></option>
                                <option value="land" <?= old('type', $property['type']) == 'land' ? 'selected' : '' ?>><?= __('property.land') ?></option>
                                <option value="office" <?= old('type', $property['type']) == 'office' ? 'selected' : '' ?>><?= __('property.office') ?></option>
                                <option value="commercial" <?= old('type', $property['type']) == 'commercial' ? 'selected' : '' ?>><?= __('property.commercial') ?></option>
                            </select>
                            <?php if (error('type')): ?>
                                <span class="error"><?= esc(error('type')) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label><?= __('property.purpose') ?> <span class="required">*</span></label>
                            <select name="purpose" required>
                                <option value=""><?= __('common.select') ?></option>
                                <option value="sale" <?= old('purpose', $property['purpose']) == 'sale' ? 'selected' : '' ?>><?= __('property.for_sale') ?></option>
                                <option value="rent" <?= old('purpose', $property['purpose']) == 'rent' ? 'selected' : '' ?>><?= __('property.for_rent') ?></option>
                                <option value="daily" <?= old('purpose', $property['purpose']) == 'daily' ? 'selected' : '' ?>><?= __('property.daily') ?></option>
                            </select>
                            <?php if (error('purpose')): ?>
                                <span class="error"><?= esc(error('purpose')) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><?= __('property.price') ?> <span class="required">*</span></label>
                            <input type="number" name="price" required value="<?= old('price', $property['price']) ?>" placeholder="0" step="0.01">
                            <?php if (error('price')): ?>
                                <span class="error"><?= esc(error('price')) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label><?= __('property.currency') ?> <span class="required">*</span></label>
                            <select name="currency" required>
                                <option value="TRY" <?= old('currency', $property['currency']) == 'TRY' ? 'selected' : '' ?>>TRY (₺)</option>
                                <option value="USD" <?= old('currency', $property['currency']) == 'USD' ? 'selected' : '' ?>>USD ($)</option>
                                <option value="EUR" <?= old('currency', $property['currency']) == 'EUR' ? 'selected' : '' ?>>EUR (€)</option>
                                <option value="GBP" <?= old('currency', $property['currency']) == 'GBP' ? 'selected' : '' ?>>GBP (£)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label><?= __('property.status') ?> <span class="required">*</span></label>
                            <select name="status" required>
                                <option value="active" <?= old('status', $property['status']) == 'active' ? 'selected' : '' ?>><?= __('property.status_active') ?></option>
                                <option value="pending" <?= old('status', $property['status']) == 'pending' ? 'selected' : '' ?>><?= __('property.status_pending') ?></option>
                                <option value="inactive" <?= old('status', $property['status']) == 'inactive' ? 'selected' : '' ?>><?= __('property.status_inactive') ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group full-width">
                            <label><?= __('property.description') ?> <span class="required">*</span></label>
                            <textarea name="description" rows="6" required placeholder="<?= __('property.description_placeholder') ?>"><?= old('description', $property['description']) ?></textarea>
                            <?php if (error('description')): ?>
                                <span class="error"><?= esc(error('description')) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Property Details -->
                <div class="form-section">
                    <h3 class="form-section-title">🏠 <?= __('property.details') ?></h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label><?= __('property.rooms') ?></label>
                            <input type="number" name="rooms" value="<?= old('rooms', $property['rooms']) ?>" placeholder="0" min="0">
                        </div>

                        <div class="form-group">
                            <label><?= __('property.bathrooms') ?></label>
                            <input type="number" name="bathrooms" value="<?= old('bathrooms', $property['bathrooms']) ?>" placeholder="0" min="0">
                        </div>

                        <div class="form-group">
                            <label><?= __('property.bedrooms') ?></label>
                            <input type="number" name="bedrooms" value="<?= old('bedrooms', $property['bedrooms']) ?>" placeholder="0" min="0">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><?= __('property.area_size') ?> (m²) <span class="required">*</span></label>
                            <input type="number" name="area_size" required value="<?= old('area_size', $property['area_size']) ?>" placeholder="0" step="0.01">
                            <?php if (error('area_size')): ?>
                                <span class="error"><?= esc(error('area_size')) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label><?= __('property.floor') ?></label>
                            <input type="number" name="floor" value="<?= old('floor', $property['floor']) ?>" placeholder="0">
                        </div>

                        <div class="form-group">
                            <label><?= __('property.total_floors') ?></label>
                            <input type="number" name="total_floors" value="<?= old('total_floors', $property['total_floors']) ?>" placeholder="0">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><?= __('property.building_age') ?></label>
                            <input type="number" name="building_age" value="<?= old('building_age', $property['building_age']) ?>" placeholder="0" min="0">
                        </div>

                        <div class="form-group">
                            <label><?= __('property.heating_type') ?></label>
                            <select name="heating_type">
                                <option value=""><?= __('common.select') ?></option>
                                <option value="natural_gas" <?= old('heating_type', $property['heating_type']) == 'natural_gas' ? 'selected' : '' ?>><?= __('property.natural_gas') ?></option>
                                <option value="electric" <?= old('heating_type', $property['heating_type']) == 'electric' ? 'selected' : '' ?>><?= __('property.electric') ?></option>
                                <option value="central" <?= old('heating_type', $property['heating_type']) == 'central' ? 'selected' : '' ?>><?= __('property.central_heating') ?></option>
                                <option value="stove" <?= old('heating_type', $property['heating_type']) == 'stove' ? 'selected' : '' ?>><?= __('property.stove') ?></option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Location -->
                <div class="form-section">
                    <h3 class="form-section-title">📍 <?= __('property.location') ?></h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label><?= __('search.city') ?> <span class="required">*</span></label>
                            <select name="city_id" id="city_id" required>
                                <option value=""><?= __('common.select') ?></option>
                                <?php foreach ($cities as $city): ?>
                                    <option value="<?= $city['id'] ?>" <?= old('city_id', $property['city_id']) == $city['id'] ? 'selected' : '' ?>><?= esc($city['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (error('city_id')): ?>
                                <span class="error"><?= esc(error('city_id')) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label><?= __('search.district') ?> <span class="required">*</span></label>
                            <select name="district_id" id="district_id" required>
                                <option value=""><?= __('property.select_city_first') ?></option>
                                <?php if (!empty($districts)): ?>
                                    <?php foreach ($districts as $district): ?>
                                        <option value="<?= $district['id'] ?>" <?= old('district_id', $property['district_id']) == $district['id'] ? 'selected' : '' ?>><?= esc($district['name']) ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <?php if (error('district_id')): ?>
                                <span class="error"><?= esc(error('district_id')) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group full-width">
                            <label><?= __('property.address') ?> <span class="required">*</span></label>
                            <textarea name="address" rows="3" required placeholder="<?= __('property.address_placeholder') ?>"><?= old('address', $property['address']) ?></textarea>
                            <?php if (error('address')): ?>
                                <span class="error"><?= esc(error('address')) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><?= __('property.latitude') ?></label>
                            <input type="text" name="latitude" value="<?= old('latitude', $property['latitude']) ?>" placeholder="41.0082">
                        </div>

                        <div class="form-group">
                            <label><?= __('property.longitude') ?></label>
                            <input type="text" name="longitude" value="<?= old('longitude', $property['longitude']) ?>" placeholder="28.9784">
                        </div>
                    </div>
                </div>

                <!-- Features -->
                <div class="form-section">
                    <h3 class="form-section-title">✨ <?= __('property.features') ?></h3>

                    <?php
                    $selectedFeatures = old('features', !empty($property['features']) ? json_decode($property['features'], true) : []);
                    ?>

                    <div class="features-grid">
                        <label class="checkbox-label">
                            <input type="checkbox" name="features[]" value="parking" <?= in_array('parking', $selectedFeatures) ? 'checked' : '' ?>>
                            <span><?= __('property.parking') ?></span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="features[]" value="balcony" <?= in_array('balcony', $selectedFeatures) ? 'checked' : '' ?>>
                            <span><?= __('property.balcony') ?></span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="features[]" value="elevator" <?= in_array('elevator', $selectedFeatures) ? 'checked' : '' ?>>
                            <span><?= __('property.elevator') ?></span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="features[]" value="garden" <?= in_array('garden', $selectedFeatures) ? 'checked' : '' ?>>
                            <span><?= __('property.garden') ?></span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="features[]" value="pool" <?= in_array('pool', $selectedFeatures) ? 'checked' : '' ?>>
                            <span><?= __('property.pool') ?></span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="features[]" value="security" <?= in_array('security', $selectedFeatures) ? 'checked' : '' ?>>
                            <span><?= __('property.security') ?></span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="features[]" value="gym" <?= in_array('gym', $selectedFeatures) ? 'checked' : '' ?>>
                            <span><?= __('property.gym') ?></span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="features[]" value="furnished" <?= in_array('furnished', $selectedFeatures) ? 'checked' : '' ?>>
                            <span><?= __('property.furnished') ?></span>
                        </label>
                    </div>
                </div>

                <!-- Images -->
                <div class="form-section">
                    <h3 class="form-section-title">📷 <?= __('property.images') ?></h3>

                    <?php if (!empty($property['images'])): ?>
                        <div class="current-images">
                            <h4><?= __('property.current_images') ?></h4>
                            <div class="image-preview-grid">
                                <?php foreach ($property['images'] as $image): ?>
                                    <div class="image-preview-item" data-image-id="<?= $image['id'] ?>">
                                        <img src="<?= asset('uploads/properties/' . $image['image_path']) ?>" alt="Property Image">
                                        <button type="button" class="delete-image-btn" onclick="deleteImage(<?= $image['id'] ?>)">
                                            🗑️
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="form-group" style="margin-top: 20px;">
                        <label><?= __('property.add_new_images') ?></label>
                        <input type="file" name="images[]" multiple accept="image/*" id="property_images">
                        <small class="form-text"><?= __('property.images_help_text') ?></small>
                    </div>

                    <div id="image_preview" class="image-preview-grid"></div>
                </div>

                <!-- Submit -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-lg">
                        ✅ <?= __('property.update_property') ?>
                    </button>
                    <a href="<?= url('/dashboard/properties') ?>" class="btn btn-secondary btn-lg">
                        <?= __('common.cancel') ?>
                    </a>
                </div>
            </form>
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

.dashboard-section {
    background: white;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.property-form {
    max-width: 900px;
}

.form-section {
    margin-bottom: 40px;
    padding-bottom: 40px;
    border-bottom: 2px solid #f0f0f0;
}

.form-section:last-of-type {
    border-bottom: none;
}

.form-section-title {
    margin: 0 0 25px;
    font-size: 22px;
    color: #333;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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

.form-text {
    display: block;
    margin-top: 5px;
    font-size: 13px;
    color: #666;
}

.error {
    color: #dc3545;
    font-size: 13px;
    margin-top: 5px;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 15px;
}

.checkbox-label {
    display: flex;
    align-items: center;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
}

.checkbox-label:hover {
    background: #e9ecef;
}

.checkbox-label input[type="checkbox"] {
    margin-right: 10px;
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.checkbox-label span {
    font-size: 15px;
}

.current-images h4 {
    margin: 0 0 15px;
    font-size: 16px;
}

.image-preview-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 15px;
    margin-top: 20px;
}

.image-preview-item {
    position: relative;
    padding-top: 100%;
    border-radius: 8px;
    overflow: hidden;
    background: #f8f9fa;
}

.image-preview-item img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.delete-image-btn {
    position: absolute;
    top: 5px;
    right: 5px;
    background: rgba(220, 53, 69, 0.9);
    border: none;
    border-radius: 4px;
    padding: 5px 8px;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.2s;
}

.delete-image-btn:hover {
    background: #dc3545;
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
}

.btn-lg {
    padding: 15px 40px;
    font-size: 16px;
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

    .form-row {
        grid-template-columns: 1fr;
    }

    .form-actions {
        flex-direction: column;
    }

    .form-actions .btn {
        width: 100%;
    }
}
</style>

<script>
// District loading based on city selection
document.getElementById('city_id').addEventListener('change', function() {
    const cityId = this.value;
    const districtSelect = document.getElementById('district_id');

    if (!cityId) {
        districtSelect.innerHTML = '<option value=""><?= __('property.select_city_first') ?></option>';
        return;
    }

    fetch('<?= url('/api/districts') ?>?city_id=' + cityId)
        .then(response => response.json())
        .then(data => {
            districtSelect.innerHTML = '<option value=""><?= __('common.select') ?></option>';
            data.forEach(district => {
                districtSelect.innerHTML += `<option value="${district.id}">${district.name}</option>`;
            });
        });
});

// Image preview for new uploads
document.getElementById('property_images').addEventListener('change', function(e) {
    const previewContainer = document.getElementById('image_preview');
    previewContainer.innerHTML = '';

    const files = Array.from(e.target.files);
    files.forEach(file => {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'image-preview-item';
                div.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                previewContainer.appendChild(div);
            };
            reader.readAsDataURL(file);
        }
    });
});

// Delete existing image
function deleteImage(imageId) {
    if (!confirm('<?= __('dashboard.confirm_delete_image') ?>')) {
        return;
    }

    fetch('<?= url('/dashboard/properties/delete-image') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({
            image_id: imageId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelector(`[data-image-id="${imageId}"]`).remove();
        } else {
            alert(data.message || '<?= __('common.error_occurred') ?>');
        }
    })
    .catch(error => {
        alert('<?= __('common.error_occurred') ?>');
    });
}
</script>
