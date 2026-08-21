-- GreenLoop Waste Management Platform
-- MySQL / MariaDB schema (expandable design)
-- Charset: utf8mb4

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Import into an existing database (Hostinger: select your DB in phpMyAdmin first).
-- Do not use CREATE DATABASE / USE here — shared hosts block those.

-- ---------------------------------------------------------------------------
-- Platform settings & feature flags (expand without schema changes)
-- ---------------------------------------------------------------------------
CREATE TABLE settings (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  setting_key   VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT NULL,
  value_type    ENUM('string','number','boolean','json') NOT NULL DEFAULT 'string',
  group_name    VARCHAR(50) NOT NULL DEFAULT 'general',
  description   VARCHAR(255) NULL,
  updated_at    TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE feature_flags (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  flag_key      VARCHAR(100) NOT NULL UNIQUE,
  is_enabled    TINYINT(1) NOT NULL DEFAULT 0,
  description   VARCHAR(255) NULL,
  meta_json     JSON NULL,
  updated_at    TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------------
-- Zones (wards) — expandable via meta_json
-- ---------------------------------------------------------------------------
CREATE TABLE zones (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(120) NOT NULL,
  city          VARCHAR(100) NOT NULL,
  state         VARCHAR(100) NOT NULL DEFAULT 'Tamil Nadu',
  boundary_geojson JSON NULL,
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  meta_json     JSON NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_zones_city (city),
  INDEX idx_zones_active (is_active)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------------
-- Users (multi-role) — expandable via meta_json / preferences_json
-- ---------------------------------------------------------------------------
CREATE TABLE users (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  role            ENUM('CUSTOMER','COLLECTOR','FLEET_ADMIN','ADMIN','SUPER_ADMIN','GOV_VIEWER') NOT NULL DEFAULT 'CUSTOMER',
  full_name       VARCHAR(150) NOT NULL,
  phone           VARCHAR(20) NOT NULL,
  email           VARCHAR(150) NULL,
  password_hash   VARCHAR(255) NOT NULL,
  avatar_url      VARCHAR(255) NULL,
  language        VARCHAR(10) NOT NULL DEFAULT 'en',
  referral_code   VARCHAR(20) NULL,
  referred_by_id  INT UNSIGNED NULL,
  is_active       TINYINT(1) NOT NULL DEFAULT 1,
  wallet_offset_opt_in TINYINT(1) NOT NULL DEFAULT 0,
  meta_json       JSON NULL,
  preferences_json JSON NULL,
  last_login_at   DATETIME NULL,
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_users_phone (phone),
  UNIQUE KEY uq_users_email (email),
  UNIQUE KEY uq_users_referral (referral_code),
  INDEX idx_users_role (role),
  INDEX idx_users_active (is_active),
  CONSTRAINT fk_users_referred FOREIGN KEY (referred_by_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE otp_codes (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  phone         VARCHAR(20) NOT NULL,
  code          VARCHAR(10) NOT NULL,
  purpose       VARCHAR(30) NOT NULL DEFAULT 'login',
  expires_at    DATETIME NOT NULL,
  consumed_at   DATETIME NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_otp_phone (phone)
) ENGINE=InnoDB;

CREATE TABLE addresses (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id       INT UNSIGNED NOT NULL,
  house_code    VARCHAR(40) NOT NULL,
  line1         VARCHAR(255) NOT NULL,
  line2         VARCHAR(255) NULL,
  city          VARCHAR(100) NOT NULL,
  state         VARCHAR(100) NOT NULL DEFAULT 'Tamil Nadu',
  pincode       VARCHAR(12) NOT NULL,
  latitude      DECIMAL(10,7) NULL,
  longitude     DECIMAL(10,7) NULL,
  zone_id       INT UNSIGNED NULL,
  is_default    TINYINT(1) NOT NULL DEFAULT 1,
  meta_json     JSON NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_house_code (house_code),
  INDEX idx_addr_user (user_id),
  CONSTRAINT fk_addr_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_addr_zone FOREIGN KEY (zone_id) REFERENCES zones(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE collector_profiles (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id         INT UNSIGNED NOT NULL,
  zone_id         INT UNSIGNED NULL,
  fleet_admin_id  INT UNSIGNED NULL,
  vehicle_type    VARCHAR(50) NULL,
  vehicle_no      VARCHAR(40) NULL,
  is_on_duty      TINYINT(1) NOT NULL DEFAULT 0,
  rating_avg      DECIMAL(3,2) NOT NULL DEFAULT 5.00,
  documents_json  JSON NULL,
  meta_json       JSON NULL,
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_collector_user (user_id),
  CONSTRAINT fk_cp_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_cp_zone FOREIGN KEY (zone_id) REFERENCES zones(id) ON DELETE SET NULL,
  CONSTRAINT fk_cp_fleet FOREIGN KEY (fleet_admin_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------------
-- Waste categories & versioned rate cards
-- ---------------------------------------------------------------------------
CREATE TABLE waste_categories (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  slug          VARCHAR(100) NOT NULL,
  type          ENUM('DRY_RECYCLABLE','WET_NON_RECYCLABLE','HAZARDOUS','E_WASTE') NOT NULL,
  unit          VARCHAR(20) NOT NULL DEFAULT 'kg',
  is_recyclable TINYINT(1) NOT NULL DEFAULT 1,
  icon          VARCHAR(50) NULL,
  sort_order    INT NOT NULL DEFAULT 0,
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  meta_json     JSON NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_wc_slug (slug),
  INDEX idx_wc_type (type)
) ENGINE=InnoDB;

CREATE TABLE rate_cards (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  waste_category_id INT UNSIGNED NOT NULL,
  zone_id           INT UNSIGNED NULL,
  rate_per_unit     DECIMAL(10,2) NOT NULL,
  currency          CHAR(3) NOT NULL DEFAULT 'INR',
  effective_from    DATE NOT NULL,
  effective_to      DATE NULL,
  created_by        INT UNSIGNED NULL,
  notes             VARCHAR(255) NULL,
  meta_json         JSON NULL,
  created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_rc_cat_zone (waste_category_id, zone_id, effective_from),
  CONSTRAINT fk_rc_cat FOREIGN KEY (waste_category_id) REFERENCES waste_categories(id),
  CONSTRAINT fk_rc_zone FOREIGN KEY (zone_id) REFERENCES zones(id) ON DELETE SET NULL,
  CONSTRAINT fk_rc_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------------
-- Pickups & collection items
-- ---------------------------------------------------------------------------
CREATE TABLE pickup_requests (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id     INT UNSIGNED NOT NULL,
  address_id      INT UNSIGNED NOT NULL,
  request_type    ENUM('INSTANT','NEXT_DAY','RECURRING') NOT NULL DEFAULT 'INSTANT',
  scheduled_for   DATETIME NULL,
  recurrence_rule VARCHAR(100) NULL,
  status          ENUM('REQUESTED','ASSIGNED','EN_ROUTE','COLLECTED','CANCELLED','DISPUTED') NOT NULL DEFAULT 'REQUESTED',
  collector_id    INT UNSIGNED NULL,
  collected_at    DATETIME NULL,
  proof_photo_url VARCHAR(255) NULL,
  notes           TEXT NULL,
  meta_json       JSON NULL,
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_pr_customer (customer_id),
  INDEX idx_pr_status (status),
  INDEX idx_pr_collector (collector_id),
  INDEX idx_pr_scheduled (scheduled_for),
  CONSTRAINT fk_pr_customer FOREIGN KEY (customer_id) REFERENCES users(id),
  CONSTRAINT fk_pr_address FOREIGN KEY (address_id) REFERENCES addresses(id),
  CONSTRAINT fk_pr_collector FOREIGN KEY (collector_id) REFERENCES collector_profiles(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE collection_items (
  id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pickup_request_id   INT UNSIGNED NOT NULL,
  waste_category_id   INT UNSIGNED NOT NULL,
  weight_kg           DECIMAL(10,3) NOT NULL,
  rate_per_unit_used  DECIMAL(10,2) NOT NULL,
  amount              DECIMAL(12,2) NOT NULL,
  is_recyclable       TINYINT(1) NOT NULL DEFAULT 1,
  meta_json           JSON NULL,
  created_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ci_pickup (pickup_request_id),
  CONSTRAINT fk_ci_pickup FOREIGN KEY (pickup_request_id) REFERENCES pickup_requests(id) ON DELETE CASCADE,
  CONSTRAINT fk_ci_cat FOREIGN KEY (waste_category_id) REFERENCES waste_categories(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------------
-- Wallet ledger (immutable transactions)
-- ---------------------------------------------------------------------------
CREATE TABLE wallets (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id       INT UNSIGNED NOT NULL,
  balance       DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  currency      CHAR(3) NOT NULL DEFAULT 'INR',
  meta_json     JSON NULL,
  updated_at    TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_wallet_user (user_id),
  CONSTRAINT fk_wallet_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE wallet_transactions (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  wallet_id     INT UNSIGNED NOT NULL,
  type          ENUM('CREDIT_RECYCLABLE','DEBIT_BILL_OFFSET','WITHDRAWAL','PROMO_BONUS','REFERRAL_BONUS','ADJUSTMENT') NOT NULL,
  amount        DECIMAL(12,2) NOT NULL,
  balance_after DECIMAL(12,2) NOT NULL,
  reference     VARCHAR(100) NULL,
  description   VARCHAR(255) NULL,
  meta_json     JSON NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_wt_wallet (wallet_id),
  INDEX idx_wt_type (type),
  INDEX idx_wt_ref (reference),
  CONSTRAINT fk_wt_wallet FOREIGN KEY (wallet_id) REFERENCES wallets(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------------
-- Billing / invoices
-- ---------------------------------------------------------------------------
CREATE TABLE invoices (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id     INT UNSIGNED NOT NULL,
  billing_month   CHAR(7) NOT NULL,
  total_weight_kg DECIMAL(12,3) NOT NULL DEFAULT 0,
  total_amount    DECIMAL(12,2) NOT NULL DEFAULT 0,
  wallet_offset   DECIMAL(12,2) NOT NULL DEFAULT 0,
  net_payable     DECIMAL(12,2) NOT NULL DEFAULT 0,
  status          ENUM('PENDING','PAID','OVERDUE','WAIVED') NOT NULL DEFAULT 'PENDING',
  pdf_path        VARCHAR(255) NULL,
  line_items_json JSON NULL,
  meta_json       JSON NULL,
  generated_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  paid_at         DATETIME NULL,
  UNIQUE KEY uq_invoice_month (customer_id, billing_month),
  INDEX idx_inv_status (status),
  CONSTRAINT fk_inv_customer FOREIGN KEY (customer_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------------
-- Promotions, ratings, disputes, notifications
-- ---------------------------------------------------------------------------
CREATE TABLE promotions (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title           VARCHAR(150) NOT NULL,
  description     TEXT NULL,
  banner_url      VARCHAR(255) NULL,
  type            ENUM('WALLET_BONUS_PERCENT','FLAT_BONUS','BILL_DISCOUNT_PERCENT','REFERRAL') NOT NULL,
  value           DECIMAL(10,2) NOT NULL,
  starts_at       DATETIME NOT NULL,
  ends_at         DATETIME NOT NULL,
  target_zone_id  INT UNSIGNED NULL,
  is_active       TINYINT(1) NOT NULL DEFAULT 1,
  meta_json       JSON NULL,
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_promo_zone FOREIGN KEY (target_zone_id) REFERENCES zones(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE ratings (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pickup_request_id INT UNSIGNED NOT NULL,
  given_by_id       INT UNSIGNED NOT NULL,
  received_by_id    INT UNSIGNED NOT NULL,
  stars             TINYINT UNSIGNED NOT NULL,
  comment           TEXT NULL,
  created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_rating_pickup (pickup_request_id),
  CONSTRAINT fk_rating_pickup FOREIGN KEY (pickup_request_id) REFERENCES pickup_requests(id) ON DELETE CASCADE,
  CONSTRAINT fk_rating_giver FOREIGN KEY (given_by_id) REFERENCES users(id),
  CONSTRAINT fk_rating_recv FOREIGN KEY (received_by_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE disputes (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  raised_by_id      INT UNSIGNED NOT NULL,
  pickup_request_id INT UNSIGNED NULL,
  invoice_id        INT UNSIGNED NULL,
  reason            TEXT NOT NULL,
  status            ENUM('OPEN','IN_REVIEW','RESOLVED','REJECTED') NOT NULL DEFAULT 'OPEN',
  resolution_note   TEXT NULL,
  meta_json         JSON NULL,
  created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  resolved_at       DATETIME NULL,
  CONSTRAINT fk_disp_user FOREIGN KEY (raised_by_id) REFERENCES users(id),
  CONSTRAINT fk_disp_pickup FOREIGN KEY (pickup_request_id) REFERENCES pickup_requests(id) ON DELETE SET NULL,
  CONSTRAINT fk_disp_invoice FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE notifications (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id       INT UNSIGNED NOT NULL,
  title         VARCHAR(150) NOT NULL,
  body          TEXT NOT NULL,
  channel       ENUM('sms','push','email','in-app') NOT NULL DEFAULT 'in-app',
  read_at       DATETIME NULL,
  meta_json     JSON NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_notif_user (user_id),
  CONSTRAINT fk_notif_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
  id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  actor_id      INT UNSIGNED NULL,
  action        VARCHAR(100) NOT NULL,
  entity_type   VARCHAR(50) NULL,
  entity_id     VARCHAR(50) NULL,
  details_json  JSON NULL,
  ip_address    VARCHAR(45) NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_audit_actor (actor_id),
  INDEX idx_audit_entity (entity_type, entity_id)
) ENGINE=InnoDB;

-- Extensibility: custom field definitions for future modules
CREATE TABLE custom_field_definitions (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  entity_type   VARCHAR(50) NOT NULL,
  field_key     VARCHAR(100) NOT NULL,
  field_label   VARCHAR(150) NOT NULL,
  field_type    ENUM('text','number','boolean','date','select','json') NOT NULL DEFAULT 'text',
  options_json  JSON NULL,
  is_required   TINYINT(1) NOT NULL DEFAULT 0,
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_cfd (entity_type, field_key)
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;
