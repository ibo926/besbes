<div class="hero-section">
    <div class="container">
        <h1><?= __('search.search_properties') ?></h1>

        <form action="<?= url('/properties') ?>" method="GET" class="search-form">
            <div class="form-grid">
                <select name="type">
                    <option value=""><?= __('property.type') ?></option>
                    <option value="apartment"><?= __('property.apartment') ?></option>
                    <option value="villa"><?= __('property.villa') ?></option>
                    <option value="house"><?= __('property.house') ?></option>
                    <option value="land"><?= __('property.land') ?></option>
                    <option value="office"><?= __('property.office') ?></option>
                </select>

                <select name="purpose">
                    <option value=""><?= __('property.purpose') ?></option>
                    <option value="sale"><?= __('property.for_sale') ?></option>
                    <option value="rent"><?= __('property.for_rent') ?></option>
                    <option value="daily"><?= __('property.daily') ?></option>
                </select>

                <select name="city_id">
                    <option value=""><?= __('search.city') ?></option>
                    <?php foreach ($cities as $city): ?>
                        <option value="<?= $city['id'] ?>"><?= esc($city['name']) ?></option>
                    <?php endforeach; ?>
                </select>

                <input type="number" name="min_price" placeholder="<?= __('search.min_price') ?>">
                <input type="number" name="max_price" placeholder="<?= __('search.max_price') ?>">

                <button type="submit" class="btn btn-primary"><?= __('common.search') ?></button>
            </div>
        </form>
    </div>
</div>

<section class="section">
    <div class="container">
        <h2><?= __('property.featured') ?></h2>
        <div class="property-grid">
            <?php foreach ($featured_properties as $property): ?>
                <div class="property-card">
                    <div class="property-image">
                        <img src="<?= asset('img/placeholder.jpg') ?>" alt="<?= esc($property['title']) ?>" loading="lazy">
                        <span class="badge"><?= __('property.' . $property['purpose']) ?></span>
                    </div>
                    <div class="property-info">
                        <h3><?= esc($property['title']) ?></h3>
                        <p class="property-price"><?= formatPrice($property['price'], $property['currency']) ?></p>
                        <p class="property-details">
                            <?= $property['rooms'] ?? 'N/A' ?> •
                            <?= $property['area_size'] ?? 'N/A' ?> m²
                        </p>
                        <a href="<?= url('/property/' . $property['slug']) ?>" class="btn btn-secondary"><?= __('property.details') ?></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center" style="margin-top: 30px;">
            <a href="<?= url('/properties') ?>" class="btn btn-primary"><?= __('common.view_all') ?></a>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2><?= __('common.agencies') ?></h2>
        <div class="agency-grid">
            <?php foreach ($featured_agencies as $agency): ?>
                <div class="agency-card">
                    <h3><?= esc($agency['name']) ?></h3>
                    <p><?= truncate(esc($agency['description'] ?? ''), 100) ?></p>
                    <a href="<?= url('/agency/' . $agency['slug']) ?>" class="btn btn-secondary"><?= __('common.view_all') ?></a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
