-- Seed data for LoteIron platform

-- Insert sample property features
INSERT INTO `property_features` (`name_tr`, `name_en`, `icon`, `category`, `sort_order`) VALUES
('Asansör', 'Elevator', 'elevator', 'building', 1),
('Otopark', 'Parking', 'parking', 'building', 2),
('Güvenlik', 'Security', 'security', 'security', 3),
('Havuz', 'Swimming Pool', 'pool', 'outdoor', 4),
('Spor Salonu', 'Gym', 'fitness', 'indoor', 5),
('Sauna', 'Sauna', 'sauna', 'indoor', 6),
('Kapalı Havuz', 'Indoor Pool', 'pool', 'indoor', 7),
('Çocuk Parkı', 'Playground', 'playground', 'outdoor', 8),
('Bahçe', 'Garden', 'garden', 'outdoor', 9),
('Balkon', 'Balcony', 'balcony', 'outdoor', 10),
('Teras', 'Terrace', 'terrace', 'outdoor', 11),
('Jakuzi', 'Jacuzzi', 'jacuzzi', 'indoor', 12),
('Bulaşık Makinesi', 'Dishwasher', 'dishwasher', 'appliances', 13),
('Çamaşır Makinesi', 'Washing Machine', 'washer', 'appliances', 14),
('Kurutma Makinesi', 'Dryer', 'dryer', 'appliances', 15),
('Buzdolabı', 'Refrigerator', 'fridge', 'appliances', 16),
('Fırın', 'Oven', 'oven', 'appliances', 17),
('Klima', 'Air Conditioning', 'ac', 'comfort', 18),
('Şömine', 'Fireplace', 'fireplace', 'comfort', 19),
('Jeneratör', 'Generator', 'generator', 'building', 20),
('Kamera Sistemi', 'CCTV', 'camera', 'security', 21),
('Alarm', 'Alarm System', 'alarm', 'security', 22),
('Kapıcı', 'Doorman', 'doorman', 'security', 23),
('Çelik Kapı', 'Steel Door', 'door', 'security', 24),
('Interkom', 'Intercom', 'intercom', 'security', 25);

-- Insert Turkey locations (cities)
INSERT INTO `locations` (`parent_id`, `name`, `slug`, `type`, `sort_order`) VALUES
(NULL, 'Türkiye', 'turkiye', 'country', 1);

SET @turkey_id = LAST_INSERT_ID();

INSERT INTO `locations` (`parent_id`, `name`, `slug`, `type`, `latitude`, `longitude`, `sort_order`) VALUES
(@turkey_id, 'İstanbul', 'istanbul', 'city', 41.0082, 28.9784, 1),
(@turkey_id, 'Ankara', 'ankara', 'city', 39.9334, 32.8597, 2),
(@turkey_id, 'İzmir', 'izmir', 'city', 38.4237, 27.1428, 3),
(@turkey_id, 'Antalya', 'antalya', 'city', 36.8969, 30.7133, 4),
(@turkey_id, 'Bursa', 'bursa', 'city', 40.1826, 29.0665, 5),
(@turkey_id, 'Adana', 'adana', 'city', 37.0000, 35.3213, 6),
(@turkey_id, 'Gaziantep', 'gaziantep', 'city', 37.0662, 37.3833, 7),
(@turkey_id, 'Konya', 'konya', 'city', 37.8746, 32.4932, 8),
(@turkey_id, 'Mersin', 'mersin', 'city', 36.8000, 34.6333, 9),
(@turkey_id, 'Kayseri', 'kayseri', 'city', 38.7205, 35.4826, 10);

-- Get city IDs for districts
SET @istanbul_id = (SELECT id FROM locations WHERE slug = 'istanbul' AND type = 'city');
SET @ankara_id = (SELECT id FROM locations WHERE slug = 'ankara' AND type = 'city');
SET @izmir_id = (SELECT id FROM locations WHERE slug = 'izmir' AND type = 'city');

-- Insert Istanbul districts
INSERT INTO `locations` (`parent_id`, `name`, `slug`, `type`, `sort_order`) VALUES
(@istanbul_id, 'Kadıköy', 'kadikoy', 'district', 1),
(@istanbul_id, 'Beşiktaş', 'besiktas', 'district', 2),
(@istanbul_id, 'Şişli', 'sisli', 'district', 3),
(@istanbul_id, 'Üsküdar', 'uskudar', 'district', 4),
(@istanbul_id, 'Beyoğlu', 'beyoglu', 'district', 5),
(@istanbul_id, 'Sarıyer', 'sariyer', 'district', 6),
(@istanbul_id, 'Maltepe', 'maltepe', 'district', 7),
(@istanbul_id, 'Ataşehir', 'atasehir', 'district', 8);

-- Insert Ankara districts
INSERT INTO `locations` (`parent_id`, `name`, `slug`, `type`, `sort_order`) VALUES
(@ankara_id, 'Çankaya', 'cankaya', 'district', 1),
(@ankara_id, 'Keçiören', 'kecioren', 'district', 2),
(@ankara_id, 'Yenimahalle', 'yenimahalle', 'district', 3),
(@ankara_id, 'Etimesgut', 'etimesgut', 'district', 4);

-- Insert İzmir districts
INSERT INTO `locations` (`parent_id`, `name`, `slug`, `type`, `sort_order`) VALUES
(@izmir_id, 'Konak', 'konak', 'district', 1),
(@izmir_id, 'Karşıyaka', 'karsiyaka', 'district', 2),
(@izmir_id, 'Bornova', 'bornova', 'district', 3),
(@izmir_id, 'Buca', 'buca', 'district', 4);

-- Insert sample admin user (password: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `status`, `created_at`) VALUES
('Admin User', 'admin@loteiron.com.tr', '$argon2id$v=19$m=65536,t=4,p=1$TXRoR0V3SWhIMGNPbWF3Zg$IJWVZY1gLm0VJ3kAGTgEJZOYYPKxSvRLvGsxTGQDMXk', 'admin', 'active', NOW());

-- Insert sample agencies
INSERT INTO `users` (`name`, `email`, `password`, `role`, `status`, `created_at`) VALUES
('Premium Emlak', 'premium@example.com', '$argon2id$v=19$m=65536,t=4,p=1$TXRoR0V3SWhIMGNPbWF3Zg$IJWVZY1gLm0VJ3kAGTgEJZOYYPKxSvRLvGsxTGQDMXk', 'agency', 'active', NOW()),
('Golden Properties', 'golden@example.com', '$argon2id$v=19$m=65536,t=4,p=1$TXRoR0V3SWhIMGNPbWF3Zg$IJWVZY1gLm0VJ3kAGTgEJZOYYPKxSvRLvGsxTGQDMXk', 'agency', 'active', NOW());

SET @agency1_user_id = LAST_INSERT_ID() - 1;
SET @agency2_user_id = LAST_INSERT_ID();

-- Insert agency profiles
INSERT INTO `agencies` (`user_id`, `name`, `slug`, `description`, `phone`, `email`, `city_id`, `status`, `is_featured`, `created_at`) VALUES
(@agency1_user_id, 'Premium Emlak', 'premium-emlak', 'İstanbul genelinde hizmet veren köklü emlak firması. 15 yıllık tecrübe ile güvenilir hizmet.', '+90 212 555 0101', 'info@premiumemlak.com', @istanbul_id, 'active', 1, NOW()),
(@agency2_user_id, 'Golden Properties', 'golden-properties', 'Lüks gayrimenkul danışmanlığında uzman. Yatırım fırsatları için doğru adres.', '+90 212 555 0202', 'contact@goldenproperties.com', @istanbul_id, 'active', 0, NOW());

SET @agency1_id = LAST_INSERT_ID() - 1;
SET @agency2_id = LAST_INSERT_ID();

-- Update agency_id in users table
UPDATE `users` SET `agency_id` = @agency1_id WHERE `id` = @agency1_user_id;
UPDATE `users` SET `agency_id` = @agency2_id WHERE `id` = @agency2_user_id;

-- Insert sample agents
INSERT INTO `users` (`name`, `email`, `password`, `phone`, `role`, `agency_id`, `status`, `created_at`) VALUES
('Ahmet Yılmaz', 'ahmet@premiumemlak.com', '$argon2id$v=19$m=65536,t=4,p=1$TXRoR0V3SWhIMGNPbWF3Zg$IJWVZY1gLm0VJ3kAGTgEJZOYYPKxSvRLvGsxTGQDMXk', '+90 532 111 2233', 'agent', @agency1_id, 'active', NOW()),
('Ayşe Demir', 'ayse@premiumemlak.com', '$argon2id$v=19$m=65536,t=4,p=1$TXRoR0V3SWhIMGNPbWF3Zg$IJWVZY1gLm0VJ3kAGTgEJZOYYPKxSvRLvGsxTGQDMXk', '+90 532 222 3344', 'agent', @agency1_id, 'active', NOW()),
('Mehmet Kaya', 'mehmet@goldenproperties.com', '$argon2id$v=19$m=65536,t=4,p=1$TXRoR0V3SWhIMGNPbWF3Zg$IJWVZY1gLm0VJ3kAGTgEJZOYYPKxSvRLvGsxTGQDMXk', '+90 532 333 4455', 'agent', @agency2_id, 'active', NOW());

SET @agent1_id = LAST_INSERT_ID() - 2;
SET @agent2_id = LAST_INSERT_ID() - 1;
SET @agent3_id = LAST_INSERT_ID();

-- Get district IDs
SET @kadikoy_id = (SELECT id FROM locations WHERE slug = 'kadikoy' AND type = 'district');
SET @besiktas_id = (SELECT id FROM locations WHERE slug = 'besiktas' AND type = 'district');
SET @sisli_id = (SELECT id FROM locations WHERE slug = 'sisli' AND type = 'district');
SET @uskudar_id = (SELECT id FROM locations WHERE slug = 'uskudar' AND type = 'district');

-- Insert sample properties
INSERT INTO `properties` (`user_id`, `agency_id`, `title`, `slug`, `description`, `type`, `purpose`, `price`, `currency`, `area_size`, `area_size_net`, `rooms`, `bedrooms`, `bathrooms`, `floor`, `total_floors`, `building_age`, `heating_type`, `furnished`, `in_complex`, `dues`, `deed_status`, `suitable_for_loan`, `address`, `city_id`, `district_id`, `latitude`, `longitude`, `status`, `is_featured`, `views`, `published_at`, `created_at`) VALUES
(@agent1_id, @agency1_id, 'Kadıköy Merkez Satılık 3+1 Daire', 'kadikoy-merkez-satilik-3-1-daire', 'Kadıköy merkezde, metrolara ve denize yürüme mesafesinde, lüks rezidansta 3+1 daire. Eşyalı, site içinde havuz ve spor salonu mevcut.', 'apartment', 'sale', 2850000, 'TRY', 145, 130, '3+1', 3, 2, 7, 12, 3, 'Kombi (Doğalgaz)', 1, 1, 1200, 'clear', 1, 'Kadıköy Merkez, İstanbul', @istanbul_id, @kadikoy_id, 40.9897, 29.0269, 'active', 1, 234, NOW(), NOW()),

(@agent1_id, @agency1_id, 'Beşiktaş Deniz Manzaralı Kiralık 2+1', 'besiktas-deniz-manzarali-kiralik-2-1', 'Boğaz manzaralı, yeni binada, modern tasarım 2+1 kiralık daire. Beyaz eşya dahil.', 'apartment', 'rent', 25000, 'TRY', 110, 95, '2+1', 2, 1, 5, 8, 1, 'Kombi (Doğalgaz)', 1, 1, 800, 'clear', 0, 'Beşiktaş, İstanbul', @istanbul_id, @besiktas_id, 41.0426, 29.0087, 'active', 1, 189, NOW(), NOW()),

(@agent2_id, @agency1_id, 'Şişli Plaza Katında Satılık Ofis', 'sisli-plaza-katinda-satilik-ofis', 'Şişli iş merkezinde, plazanın 15. katında, muhteşem şehir manzaralı ofis. Hazır kiracılı.', 'office', 'sale', 4200000, 'TRY', 180, 165, NULL, NULL, 2, 15, 25, 8, 'Merkezi Sistem', 1, 1, 2500, 'clear', 1, 'Şişli Plaza, İstanbul', @istanbul_id, @sisli_id, 41.0606, 28.9869, 'active', 0, 145, NOW(), NOW()),

(@agent3_id, @agency2_id, 'Üsküdar Müstakil Satılık Villa', 'uskudar-mustakil-satilik-villa', 'Çamlıcada, 450m2 arsa içinde, 3 katlı müstakil villa. Özel havuz, bahçe ve otopark.', 'villa', 'sale', 12500000, 'TRY', 380, 350, '5+2', 5, 3, NULL, 3, 5, 'Kombi (Doğalgaz)', 0, 0, NULL, 'clear', 1, 'Çamlıca, Üsküdar, İstanbul', @istanbul_id, @uskudar_id, 41.0214, 29.0620, 'active', 1, 567, NOW(), NOW()),

(@agent3_id, @agency2_id, 'Kadıköy Sahilde Günlük Kiralık Dubleks', 'kadikoy-sahilde-gunluk-kiralik-dubleks', 'Denize sıfır, eşyalı dubleks daire. Günlük kiralık, tatil için ideal.', 'apartment', 'daily', 1500, 'TRY', 140, 125, '3+1', 3, 2, NULL, NULL, 10, 'Klima', 1, 0, NULL, 'clear', 0, 'Caddebostan, Kadıköy, İstanbul', @istanbul_id, @kadikoy_id, 40.9723, 29.0572, 'active', 0, 98, NOW(), NOW()),

(@agent1_id, @agency1_id, 'Şişli Yeni Bina Lüks 4+1 Daire', 'sisli-yeni-bina-luks-4-1-daire', 'Sıfır binada, akıllı ev sistemli, geniş teraslı 4+1 daire. Site içinde her türlü sosyal tesis.', 'apartment', 'sale', 5600000, 'TRY', 210, 195, '4+1', 4, 3, 10, 15, 0, 'Merkezi Sistem', 0, 1, 1800, 'clear', 1, 'Şişli Merkez, İstanbul', @istanbul_id, @sisli_id, 41.0542, 28.9864, 'active', 0, 276, NOW(), NOW());

-- Get property IDs
SET @prop1_id = LAST_INSERT_ID() - 5;
SET @prop2_id = LAST_INSERT_ID() - 4;
SET @prop3_id = LAST_INSERT_ID() - 3;
SET @prop4_id = LAST_INSERT_ID() - 2;
SET @prop5_id = LAST_INSERT_ID() - 1;
SET @prop6_id = LAST_INSERT_ID();

-- Insert property features mapping
INSERT INTO `property_feature_map` (`property_id`, `feature_id`) VALUES
(@prop1_id, 1), (@prop1_id, 2), (@prop1_id, 3), (@prop1_id, 4), (@prop1_id, 5), (@prop1_id, 18),
(@prop2_id, 1), (@prop2_id, 2), (@prop2_id, 18), (@prop2_id, 9),
(@prop3_id, 1), (@prop3_id, 2), (@prop3_id, 3), (@prop3_id, 18), (@prop3_id, 20),
(@prop4_id, 2), (@prop4_id, 4), (@prop4_id, 8), (@prop4_id, 9), (@prop4_id, 10), (@prop4_id, 19),
(@prop5_id, 9), (@prop5_id, 10), (@prop5_id, 18),
(@prop6_id, 1), (@prop6_id, 2), (@prop6_id, 3), (@prop6_id, 4), (@prop6_id, 5), (@prop6_id, 6), (@prop6_id, 7), (@prop6_id, 18);

-- Insert packages
INSERT INTO `packages` (`name_tr`, `name_en`, `description_tr`, `description_en`, `price`, `currency`, `duration_days`, `listings_limit`, `featured_limit`, `is_active`, `sort_order`) VALUES
('Başlangıç', 'Starter', '10 ilan hakkı, 30 gün süre', '10 listings, 30 days', 299, 'TRY', 30, 10, 0, 1, 1),
('Profesyonel', 'Professional', '50 ilan + 5 vitrin hakkı, 30 gün', '50 listings + 5 featured, 30 days', 899, 'TRY', 30, 50, 5, 1, 2),
('İşletme', 'Business', '200 ilan + 20 vitrin hakkı, 90 gün', '200 listings + 20 featured, 90 days', 2499, 'TRY', 90, 200, 20, 1, 3),
('Kurumsal', 'Enterprise', 'Sınırsız ilan + 50 vitrin hakkı, 365 gün', 'Unlimited listings + 50 featured, 365 days', 9999, 'TRY', 365, 999999, 50, 1, 4);

-- Insert static pages
INSERT INTO `pages` (`title_tr`, `title_en`, `slug`, `content_tr`, `content_en`, `status`, `sort_order`) VALUES
('Hakkımızda', 'About Us', 'about', '<p>LoteIron, Türkiye\'nin önde gelen emlak platformlarından biridir.</p>', '<p>LoteIron is one of Turkey\'s leading real estate platforms.</p>', 'published', 1),
('İletişim', 'Contact', 'contact', '<p>Bizimle iletişime geçin.</p>', '<p>Contact us.</p>', 'published', 2),
('KVKK', 'Privacy Policy', 'privacy', '<p>Kişisel verilerin korunması...</p>', '<p>Personal data protection...</p>', 'published', 3),
('Kullanım Şartları', 'Terms of Use', 'terms', '<p>Kullanım şartları...</p>', '<p>Terms of use...</p>', 'published', 4);

-- Insert settings
INSERT INTO `settings` (`key`, `value`, `type`) VALUES
('site_name', 'LoteIron', 'string'),
('site_description', 'Türkiye\'nin Emlak Platformu', 'string'),
('site_keywords', 'emlak, gayrimenkul, satılık, kiralık, daire, villa', 'string'),
('contact_email', 'info@loteiron.com.tr', 'string'),
('contact_phone', '+90 212 555 0000', 'string'),
('contact_address', 'İstanbul, Türkiye', 'string'),
('default_currency', 'TRY', 'string'),
('default_locale', 'tr', 'string'),
('listings_per_page', '20', 'number'),
('enable_registration', '1', 'boolean'),
('enable_watermark', '0', 'boolean'),
('map_default_zoom', '12', 'number'),
('cache_enabled', '1', 'boolean'),
('cache_ttl', '3600', 'number');
