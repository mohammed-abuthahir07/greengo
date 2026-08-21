-- GreenLoop seed data
-- Import into the same database you used for schema.sql (no USE statement — Hostinger-safe).

INSERT INTO settings (setting_key, setting_value, value_type, group_name, description) VALUES
('app_name', 'GreenLoop', 'string', 'branding', 'Application display name'),
('currency', 'INR', 'string', 'finance', 'Default currency'),
('billing_day', '1', 'number', 'billing', 'Day of month to generate invoices'),
('dispute_window_hours', '48', 'number', 'ops', 'Hours allowed to raise a dispute'),
('default_language', 'en', 'string', 'i18n', 'Default UI language'),
('theme', 'western', 'string', 'branding', 'UI theme key'),
('wallet_min_withdrawal', '100', 'number', 'finance', 'Minimum withdrawal amount');

INSERT INTO feature_flags (flag_key, is_enabled, description) VALUES
('otp_login', 1, 'Phone OTP login (demo codes accepted)'),
('google_sso', 0, 'Google SSO (expand later)'),
('live_tracking', 1, 'Show live collector tracking UI'),
('offline_collector', 0, 'Offline-first collector sync'),
('pdf_invoices', 1, 'Generate HTML/PDF invoices'),
('tamil_language', 1, 'Tamil language toggle'),
('iot_scales', 0, 'Bluetooth scale integration hook');

INSERT INTO zones (name, city, state, meta_json) VALUES
('Ward 12 - T. Nagar', 'Chennai', 'Tamil Nadu', '{"ward_code":"CHN-12"}'),
('Ward 5 - Anna Nagar', 'Chennai', 'Tamil Nadu', '{"ward_code":"CHN-05"}'),
('Central Zone', 'Coimbatore', 'Tamil Nadu', '{"ward_code":"CBE-01"}');

-- password for all demo users: password123
SET @pwd = '$2y$10$oXjJIT1xzMXwcnvSAZEKROcaZ.ZfYnpPrJXFIRWmn2375kTdHRPBq';

INSERT INTO users (role, full_name, phone, email, password_hash, language, referral_code, wallet_offset_opt_in) VALUES
('SUPER_ADMIN', 'GreenLoop Admin', '9000000001', 'admin@greenloop.local', @pwd, 'en', 'ADMIN01', 0),
('CUSTOMER', 'Priya Raman', '9000000002', 'priya@example.com', @pwd, 'en', 'PRIYA22', 1),
('CUSTOMER', 'Arun Kumar', '9000000003', 'arun@example.com', @pwd, 'ta', 'ARUN33', 0),
('COLLECTOR', 'Suresh Collector', '9000000004', 'suresh@greenloop.local', @pwd, 'en', 'COLL01', 0),
('COLLECTOR', 'Meena Collector', '9000000005', 'meena@greenloop.local', @pwd, 'ta', 'COLL02', 0),
('FLEET_ADMIN', 'Fleet Manager', '9000000006', 'fleet@greenloop.local', @pwd, 'en', 'FLEET1', 0);

INSERT INTO addresses (user_id, house_code, line1, city, state, pincode, zone_id, is_default) VALUES
(2, 'GL-CHN-1001', '14, Usman Road', 'Chennai', 'Tamil Nadu', '600017', 1, 1),
(3, 'GL-CHN-1002', '22, 2nd Avenue', 'Chennai', 'Tamil Nadu', '600040', 2, 1);

INSERT INTO collector_profiles (user_id, zone_id, fleet_admin_id, vehicle_type, vehicle_no, is_on_duty, rating_avg) VALUES
(4, 1, 6, 'Auto', 'TN09AB1234', 1, 4.80),
(5, 2, 6, 'Bike', 'TN09CD5678', 0, 4.90);

INSERT INTO wallets (user_id, balance) VALUES
(2, 245.50),
(3, 80.00);

INSERT INTO waste_categories (name, slug, type, unit, is_recyclable, icon, sort_order) VALUES
('Newspaper', 'newspaper', 'DRY_RECYCLABLE', 'kg', 1, 'newspaper', 1),
('Cardboard', 'cardboard', 'DRY_RECYCLABLE', 'kg', 1, 'box', 2),
('Plastic', 'plastic', 'DRY_RECYCLABLE', 'kg', 1, 'bottle', 3),
('Glass', 'glass', 'DRY_RECYCLABLE', 'kg', 1, 'glass', 4),
('Copper', 'copper', 'DRY_RECYCLABLE', 'kg', 1, 'metal', 5),
('E-Waste', 'e-waste', 'E_WASTE', 'kg', 1, 'chip', 6),
('Wet / Non-recyclable', 'wet-non-recyclable', 'WET_NON_RECYCLABLE', 'kg', 0, 'bin', 7);

INSERT INTO rate_cards (waste_category_id, zone_id, rate_per_unit, effective_from, notes) VALUES
(1, NULL, 12.00, '2026-01-01', 'Default newspaper rate'),
(2, NULL, 8.00, '2026-01-01', 'Default cardboard rate'),
(3, NULL, 15.00, '2026-01-01', 'Default plastic rate'),
(4, NULL, 6.00, '2026-01-01', 'Default glass rate'),
(5, NULL, 420.00, '2026-01-01', 'Default copper rate'),
(6, NULL, 35.00, '2026-01-01', 'Default e-waste rate'),
(7, NULL, 5.00, '2026-01-01', 'Non-recyclable service fee per kg'),
(1, 1, 13.00, '2026-01-01', 'T. Nagar newspaper premium');

INSERT INTO promotions (title, description, type, value, starts_at, ends_at, is_active) VALUES
('Monsoon Segregation Bonus', 'Get 10% extra wallet credit on recyclables this month.', 'WALLET_BONUS_PERCENT', 10.00, '2026-08-01 00:00:00', '2026-08-31 23:59:59', 1),
('Referral Welcome', '₹50 bonus when your friend completes first pickup.', 'REFERRAL', 50.00, '2026-01-01 00:00:00', '2026-12-31 23:59:59', 1),
('Zero Miss Loyalty', '5% off monthly bill after 3 clean months.', 'BILL_DISCOUNT_PERCENT', 5.00, '2026-01-01 00:00:00', '2026-12-31 23:59:59', 1);

INSERT INTO wallet_transactions (wallet_id, type, amount, balance_after, reference, description) VALUES
(1, 'CREDIT_RECYCLABLE', 180.00, 180.00, 'SEED-1', 'Newspaper & plastic pickup'),
(1, 'PROMO_BONUS', 65.50, 245.50, 'SEED-PROMO', 'Monsoon bonus'),
(2, 'CREDIT_RECYCLABLE', 80.00, 80.00, 'SEED-2', 'Cardboard pickup');

INSERT INTO pickup_requests (customer_id, address_id, request_type, scheduled_for, status, collector_id, collected_at) VALUES
(2, 1, 'INSTANT', NOW(), 'COLLECTED', 1, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 1, 'NEXT_DAY', DATE_ADD(NOW(), INTERVAL 1 DAY), 'ASSIGNED', 1, NULL),
(3, 2, 'INSTANT', NOW(), 'REQUESTED', NULL, NULL);

INSERT INTO collection_items (pickup_request_id, waste_category_id, weight_kg, rate_per_unit_used, amount, is_recyclable) VALUES
(1, 1, 10.000, 13.00, 130.00, 1),
(1, 3, 3.000, 15.00, 45.00, 1),
(1, 7, 8.500, 5.00, 42.50, 0);

INSERT INTO notifications (user_id, title, body, channel) VALUES
(2, 'Wallet credited', '₹175.00 added for your recyclable pickup.', 'in-app'),
(2, 'Pickup assigned', 'Suresh is assigned for your next-day pickup.', 'in-app'),
(4, 'New job nearby', 'Instant pickup requested in Ward 12.', 'in-app');
