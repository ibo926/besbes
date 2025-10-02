<div class="about-page">
    <!-- Hero Section -->
    <div class="page-hero">
        <div class="container">
            <h1><?= __('common.about') ?></h1>
            <p class="subtitle"><?= __('about.subtitle') ?></p>
        </div>
    </div>

    <!-- About Content -->
    <section class="about-section">
        <div class="container">
            <div class="about-grid">
                <div class="about-content">
                    <h2><?= __('about.who_we_are') ?></h2>
                    <p><?= __('about.who_we_are_text') ?></p>
                    <p><?= __('about.mission_text') ?></p>
                </div>
                <div class="about-image">
                    <img src="<?= asset('img/about-us.jpg') ?>" alt="<?= __('common.about') ?>" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title"><?= __('about.why_choose_us') ?></h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🏠</div>
                    <h3><?= __('about.feature_1_title') ?></h3>
                    <p><?= __('about.feature_1_text') ?></p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔍</div>
                    <h3><?= __('about.feature_2_title') ?></h3>
                    <p><?= __('about.feature_2_text') ?></p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3><?= __('about.feature_3_title') ?></h3>
                    <p><?= __('about.feature_3_text') ?></p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💼</div>
                    <h3><?= __('about.feature_4_title') ?></h3>
                    <p><?= __('about.feature_4_text') ?></p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🌍</div>
                    <h3><?= __('about.feature_5_title') ?></h3>
                    <p><?= __('about.feature_5_text') ?></p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3><?= __('about.feature_6_title') ?></h3>
                    <p><?= __('about.feature_6_text') ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">10,000+</div>
                    <div class="stat-label"><?= __('about.stat_properties') ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">500+</div>
                    <div class="stat-label"><?= __('about.stat_agencies') ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">50,000+</div>
                    <div class="stat-label"><?= __('about.stat_users') ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">85+</div>
                    <div class="stat-label"><?= __('about.stat_cities') ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <h2 class="section-title"><?= __('about.our_team') ?></h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-image">
                        <img src="<?= asset('img/team/member-1.jpg') ?>" alt="Team Member" loading="lazy">
                    </div>
                    <h3><?= __('about.team_member_1_name') ?></h3>
                    <p class="member-title"><?= __('about.team_member_1_position') ?></p>
                </div>
                <div class="team-member">
                    <div class="member-image">
                        <img src="<?= asset('img/team/member-2.jpg') ?>" alt="Team Member" loading="lazy">
                    </div>
                    <h3><?= __('about.team_member_2_name') ?></h3>
                    <p class="member-title"><?= __('about.team_member_2_position') ?></p>
                </div>
                <div class="team-member">
                    <div class="member-image">
                        <img src="<?= asset('img/team/member-3.jpg') ?>" alt="Team Member" loading="lazy">
                    </div>
                    <h3><?= __('about.team_member_3_name') ?></h3>
                    <p class="member-title"><?= __('about.team_member_3_position') ?></p>
                </div>
                <div class="team-member">
                    <div class="member-image">
                        <img src="<?= asset('img/team/member-4.jpg') ?>" alt="Team Member" loading="lazy">
                    </div>
                    <h3><?= __('about.team_member_4_name') ?></h3>
                    <p class="member-title"><?= __('about.team_member_4_position') ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2><?= __('about.cta_title') ?></h2>
            <p><?= __('about.cta_text') ?></p>
            <div class="cta-buttons">
                <a href="<?= url('/properties') ?>" class="btn btn-primary btn-lg"><?= __('about.browse_properties') ?></a>
                <a href="<?= url('/contact') ?>" class="btn btn-outline btn-lg"><?= __('common.contact') ?></a>
            </div>
        </div>
    </section>
</div>

<style>
.about-page {
    padding-bottom: 0;
}
.page-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 80px 0;
    text-align: center;
}
.page-hero h1 {
    font-size: 48px;
    margin-bottom: 20px;
}
.page-hero .subtitle {
    font-size: 20px;
    opacity: 0.9;
}
.about-section {
    padding: 80px 0;
}
.about-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}
.about-content h2 {
    font-size: 36px;
    margin-bottom: 25px;
    color: #333;
}
.about-content p {
    font-size: 16px;
    line-height: 1.8;
    color: #666;
    margin-bottom: 20px;
}
.about-image img {
    width: 100%;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}
.features-section {
    background: #f8f9fa;
    padding: 80px 0;
}
.section-title {
    text-align: center;
    font-size: 36px;
    margin-bottom: 50px;
    color: #333;
}
.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}
.feature-card {
    background: white;
    padding: 40px 30px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s;
}
.feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
}
.feature-icon {
    font-size: 48px;
    margin-bottom: 20px;
}
.feature-card h3 {
    font-size: 22px;
    margin-bottom: 15px;
    color: #333;
}
.feature-card p {
    color: #666;
    line-height: 1.7;
}
.stats-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 60px 0;
}
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 40px;
}
.stat-card {
    text-align: center;
}
.stat-number {
    font-size: 48px;
    font-weight: bold;
    margin-bottom: 10px;
}
.stat-label {
    font-size: 16px;
    opacity: 0.9;
}
.team-section {
    padding: 80px 0;
}
.team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
}
.team-member {
    text-align: center;
}
.member-image {
    width: 200px;
    height: 200px;
    margin: 0 auto 20px;
    border-radius: 50%;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.member-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.team-member h3 {
    font-size: 22px;
    margin-bottom: 8px;
    color: #333;
}
.member-title {
    color: #666;
    font-size: 14px;
}
.cta-section {
    background: #f8f9fa;
    padding: 80px 0;
    text-align: center;
}
.cta-section h2 {
    font-size: 36px;
    margin-bottom: 20px;
    color: #333;
}
.cta-section p {
    font-size: 18px;
    color: #666;
    margin-bottom: 30px;
}
.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}
.btn-lg {
    padding: 15px 40px;
    font-size: 16px;
}
@media (max-width: 968px) {
    .page-hero h1 {
        font-size: 36px;
    }
    .about-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    .features-grid {
        grid-template-columns: 1fr;
    }
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }
    .team-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 30px;
    }
}
@media (max-width: 576px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    .cta-buttons {
        flex-direction: column;
    }
    .btn-lg {
        width: 100%;
    }
}
</style>
