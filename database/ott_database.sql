-- ============================================================
-- OTT Marketplace — Complete MySQL Database
-- Generated from all 28 migrations (merged & consolidated)
--
-- HOW TO IMPORT (cPanel):
--   1. Create database in cPanel > MySQL Databases
--   2. In phpMyAdmin select that database in the left sidebar
--   3. Click Import > Choose File > select this file > Go
--
-- HOW TO IMPORT (local):
--   mysql -u root -p your_db_name < ott_database.sql
--
-- DO NOT run php artisan migrate after importing this file.
-- The migrations table is pre-populated so Artisan skips all.
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE             = 'NO_AUTO_VALUE_ON_ZERO';
SET time_zone            = '+00:00';
SET NAMES utf8mb4;

-- ============================================================
-- 1. USERS
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id`                  BIGINT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `name`                VARCHAR(255)      NOT NULL,
  `username`            VARCHAR(255)      DEFAULT NULL,
  `phone`               VARCHAR(255)      DEFAULT NULL,
  `avatar`              VARCHAR(255)      DEFAULT NULL,
  `role`                ENUM('buyer','seller','admin') NOT NULL DEFAULT 'buyer',
  `is_active`           TINYINT(1)        NOT NULL DEFAULT 1,
  `last_seen_at`        TIMESTAMP         NULL DEFAULT NULL,
  `suspension_reason`   TEXT              DEFAULT NULL,
  `suspended_at`        TIMESTAMP         NULL DEFAULT NULL,
  `wallet_btc`          VARCHAR(200)      DEFAULT NULL,
  `wallet_usdt`         VARCHAR(200)      DEFAULT NULL,
  `wallet_eth`          VARCHAR(200)      DEFAULT NULL,
  `wallet_ltc`          VARCHAR(200)      DEFAULT NULL,
  `wallet_bnb`          VARCHAR(200)      DEFAULT NULL,
  `wallet_sol`          VARCHAR(200)      DEFAULT NULL,
  `email`               VARCHAR(255)      NOT NULL,
  `email_verified_at`   TIMESTAMP         NULL DEFAULT NULL,
  `password`            VARCHAR(255)      NOT NULL,
  `remember_token`      VARCHAR(100)      DEFAULT NULL,
  `created_at`          TIMESTAMP         NULL DEFAULT NULL,
  `updated_at`          TIMESTAMP         NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 2. PASSWORD RESET TOKENS
-- ============================================================
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email`       VARCHAR(255) NOT NULL,
  `token`       VARCHAR(255) NOT NULL,
  `created_at`  TIMESTAMP    NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 3. SESSIONS
-- ============================================================
CREATE TABLE IF NOT EXISTS `sessions` (
  `id`            VARCHAR(255)    NOT NULL,
  `user_id`       BIGINT UNSIGNED DEFAULT NULL,
  `ip_address`    VARCHAR(45)     DEFAULT NULL,
  `user_agent`    TEXT            DEFAULT NULL,
  `payload`       LONGTEXT        NOT NULL,
  `last_activity` INT             NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 4. CACHE
-- ============================================================
CREATE TABLE IF NOT EXISTS `cache` (
  `key`        VARCHAR(255) NOT NULL,
  `value`      MEDIUMTEXT   NOT NULL,
  `expiration` INT          NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key`        VARCHAR(255) NOT NULL,
  `owner`      VARCHAR(255) NOT NULL,
  `expiration` INT          NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 5. JOBS / QUEUE
-- ============================================================
CREATE TABLE IF NOT EXISTS `jobs` (
  `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue`        VARCHAR(255)    NOT NULL,
  `payload`      LONGTEXT        NOT NULL,
  `attempts`     TINYINT UNSIGNED NOT NULL,
  `reserved_at`  INT UNSIGNED    DEFAULT NULL,
  `available_at` INT UNSIGNED    NOT NULL,
  `created_at`   INT UNSIGNED    NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_batches` (
  `id`             VARCHAR(255) NOT NULL,
  `name`           VARCHAR(255) NOT NULL,
  `total_jobs`     INT          NOT NULL,
  `pending_jobs`   INT          NOT NULL,
  `failed_jobs`    INT          NOT NULL,
  `failed_job_ids` LONGTEXT     NOT NULL,
  `options`        MEDIUMTEXT   DEFAULT NULL,
  `cancelled_at`   INT          DEFAULT NULL,
  `created_at`     INT          NOT NULL,
  `finished_at`    INT          DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid`       VARCHAR(255)    NOT NULL,
  `connection` TEXT            NOT NULL,
  `queue`      TEXT            NOT NULL,
  `payload`    LONGTEXT        NOT NULL,
  `exception`  LONGTEXT        NOT NULL,
  `failed_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 6. STORES
-- ============================================================
CREATE TABLE IF NOT EXISTS `stores` (
  `id`                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`             BIGINT UNSIGNED NOT NULL,
  `name`                VARCHAR(255)    NOT NULL,
  `slug`                VARCHAR(255)    NOT NULL,
  `description`         TEXT            DEFAULT NULL,
  `logo`                VARCHAR(255)    DEFAULT NULL,
  `banner`              VARCHAR(255)    DEFAULT NULL,
  `category`            VARCHAR(255)    DEFAULT NULL,
  `phone`               VARCHAR(255)    DEFAULT NULL,
  `whatsapp`            VARCHAR(255)    DEFAULT NULL,
  `email`               VARCHAR(255)    DEFAULT NULL,
  `location`            VARCHAR(255)    DEFAULT NULL,
  `is_active`           TINYINT(1)      NOT NULL DEFAULT 0,
  `is_verified`         TINYINT(1)      NOT NULL DEFAULT 0,
  `verification_type`   ENUM('paid','manual','none') NOT NULL DEFAULT 'none',
  `verified_at`         TIMESTAMP       NULL DEFAULT NULL,
  `accepted_currencies` JSON            DEFAULT NULL,
  `payout_btc_address`  VARCHAR(255)    DEFAULT NULL,
  `created_at`          TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`          TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`          TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stores_slug_unique` (`slug`),
  KEY `stores_user_id_foreign` (`user_id`),
  CONSTRAINT `stores_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 7. PRODUCTS
-- ============================================================
CREATE TABLE IF NOT EXISTS `products` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `store_id`    BIGINT UNSIGNED NOT NULL,
  `name`        VARCHAR(255)    NOT NULL,
  `slug`        VARCHAR(255)    NOT NULL,
  `description` TEXT            DEFAULT NULL,
  `price`       DECIMAL(12,2)   NOT NULL,
  `currency`    VARCHAR(10)     NOT NULL DEFAULT 'USD',
  `category`    VARCHAR(255)    DEFAULT NULL,
  `images`      JSON            DEFAULT NULL,
  `stock`       INT             NOT NULL DEFAULT 0,
  `in_stock`    TINYINT(1)      NOT NULL DEFAULT 1,
  `is_active`   TINYINT(1)      NOT NULL DEFAULT 1,
  `views`       BIGINT          NOT NULL DEFAULT 0,
  `created_at`  TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`  TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`  TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_store_id_foreign` (`store_id`),
  CONSTRAINT `products_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 8. STORE SUBSCRIPTIONS
-- ============================================================
CREATE TABLE IF NOT EXISTS `store_subscriptions` (
  `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `store_id`       BIGINT UNSIGNED NOT NULL,
  `user_id`        BIGINT UNSIGNED NOT NULL,
  `type`           ENUM('store','verification') NOT NULL,
  `amount`         DECIMAL(10,2)   NOT NULL,
  `currency`       VARCHAR(10)     NOT NULL DEFAULT 'USD',
  `status`         ENUM('pending','active','expired','cancelled') NOT NULL DEFAULT 'pending',
  `payment_ref`    VARCHAR(255)    DEFAULT NULL,
  `payment_method` VARCHAR(50)     NOT NULL DEFAULT 'flutterwave',
  `payment_proof`  VARCHAR(255)    DEFAULT NULL,
  `plan`           VARCHAR(255)    DEFAULT NULL,
  `flw_tx_id`      VARCHAR(255)    DEFAULT NULL,
  `btc_tx_hash`    VARCHAR(255)    DEFAULT NULL,
  `btc_amount`     DECIMAL(18,8)   DEFAULT NULL,
  `starts_at`      TIMESTAMP       NULL DEFAULT NULL,
  `expires_at`     TIMESTAMP       NULL DEFAULT NULL,
  `created_at`     TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`     TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `store_subscriptions_store_id_foreign` (`store_id`),
  KEY `store_subscriptions_user_id_foreign` (`user_id`),
  CONSTRAINT `store_subscriptions_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE,
  CONSTRAINT `store_subscriptions_user_id_foreign`  FOREIGN KEY (`user_id`)  REFERENCES `users`  (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 9. STORE VERIFICATIONS
-- ============================================================
CREATE TABLE IF NOT EXISTS `store_verifications` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `store_id`    BIGINT UNSIGNED NOT NULL,
  `granted_by`  BIGINT UNSIGNED DEFAULT NULL,
  `type`        ENUM('paid','manual') NOT NULL,
  `is_active`   TINYINT(1)      NOT NULL DEFAULT 1,
  `admin_note`  TEXT            DEFAULT NULL,
  `granted_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `revoked_at`  TIMESTAMP       NULL DEFAULT NULL,
  `created_at`  TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`  TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `store_verifications_store_id_foreign` (`store_id`),
  KEY `store_verifications_granted_by_foreign` (`granted_by`),
  CONSTRAINT `store_verifications_store_id_foreign`   FOREIGN KEY (`store_id`)   REFERENCES `stores` (`id`) ON DELETE CASCADE,
  CONSTRAINT `store_verifications_granted_by_foreign` FOREIGN KEY (`granted_by`) REFERENCES `users`  (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 10. STORE CURRENCY REQUESTS
-- ============================================================
CREATE TABLE IF NOT EXISTS `store_currency_requests` (
  `id`                    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `store_id`              BIGINT UNSIGNED NOT NULL,
  `current_currencies`    JSON            DEFAULT NULL,
  `requested_currencies`  JSON            NOT NULL,
  `status`                ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `admin_note`            TEXT            DEFAULT NULL,
  `reviewed_by`           BIGINT UNSIGNED DEFAULT NULL,
  `reviewed_at`           TIMESTAMP       NULL DEFAULT NULL,
  `created_at`            TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`            TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `store_currency_requests_store_id_foreign` (`store_id`),
  KEY `store_currency_requests_reviewed_by_foreign` (`reviewed_by`),
  CONSTRAINT `store_currency_requests_store_id_foreign`    FOREIGN KEY (`store_id`)    REFERENCES `stores` (`id`) ON DELETE CASCADE,
  CONSTRAINT `store_currency_requests_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users`  (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 11. CONVERSATIONS
-- ============================================================
CREATE TABLE IF NOT EXISTS `conversations` (
  `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `participant_a_id`  BIGINT UNSIGNED NOT NULL,
  `participant_b_id`  BIGINT UNSIGNED DEFAULT NULL,
  `product_id`        BIGINT UNSIGNED DEFAULT NULL,
  `store_id`          BIGINT UNSIGNED DEFAULT NULL,
  `type`              ENUM('buyer_admin','admin_seller','seller_admin') NOT NULL,
  `reference_code`    VARCHAR(255)    NOT NULL,
  `status`            ENUM('open','awaiting_seller','in_progress','awaiting_payment','payment_confirmed','completed','cancelled') NOT NULL DEFAULT 'open',
  `last_message_at`   TIMESTAMP       NULL DEFAULT NULL,
  `payment_amount`    DECIMAL(10,2)   DEFAULT NULL,
  `flw_tx_ref`        VARCHAR(255)    DEFAULT NULL,
  `flw_tx_id`         VARCHAR(255)    DEFAULT NULL,
  `created_at`        TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`        TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `conversations_reference_code_type_unique` (`reference_code`, `type`),
  KEY `conversations_participant_a_id_foreign` (`participant_a_id`),
  KEY `conversations_participant_b_id_foreign` (`participant_b_id`),
  KEY `conversations_product_id_foreign` (`product_id`),
  KEY `conversations_store_id_foreign` (`store_id`),
  CONSTRAINT `conversations_participant_a_id_foreign` FOREIGN KEY (`participant_a_id`) REFERENCES `users`    (`id`) ON DELETE CASCADE,
  CONSTRAINT `conversations_participant_b_id_foreign` FOREIGN KEY (`participant_b_id`) REFERENCES `users`    (`id`) ON DELETE SET NULL,
  CONSTRAINT `conversations_product_id_foreign`       FOREIGN KEY (`product_id`)       REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `conversations_store_id_foreign`         FOREIGN KEY (`store_id`)         REFERENCES `stores`   (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 12. MESSAGES
-- ============================================================
CREATE TABLE IF NOT EXISTS `messages` (
  `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `conversation_id`  BIGINT UNSIGNED NOT NULL,
  `sender_id`        BIGINT UNSIGNED NOT NULL,
  `body`             TEXT            NOT NULL,
  `attachment`       VARCHAR(255)    DEFAULT NULL,
  `attachment_type`  ENUM('image','file','none') NOT NULL DEFAULT 'none',
  `is_read`          TINYINT(1)      NOT NULL DEFAULT 0,
  `read_at`          TIMESTAMP       NULL DEFAULT NULL,
  `created_at`       TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`       TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`       TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `messages_conversation_id_foreign` (`conversation_id`),
  KEY `messages_sender_id_foreign` (`sender_id`),
  CONSTRAINT `messages_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `messages_sender_id_foreign`        FOREIGN KEY (`sender_id`)       REFERENCES `users`         (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 13. ORDERS
-- ============================================================
CREATE TABLE IF NOT EXISTS `orders` (
  `id`                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_number`        VARCHAR(255)    NOT NULL,
  `buyer_id`            BIGINT UNSIGNED NOT NULL,
  `seller_id`           BIGINT UNSIGNED DEFAULT NULL,
  `product_id`          BIGINT UNSIGNED DEFAULT NULL,
  `store_id`            BIGINT UNSIGNED DEFAULT NULL,
  `conversation_ref_id` BIGINT UNSIGNED DEFAULT NULL,
  `product_name`        VARCHAR(255)    NOT NULL,
  `product_price`       DECIMAL(12,2)   NOT NULL,
  `quantity`            INT             NOT NULL DEFAULT 1,
  `total_amount`        DECIMAL(12,2)   NOT NULL,
  `platform_fee`        DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
  `seller_payout`       DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
  `buyer_btc_wallet`    VARCHAR(255)    DEFAULT NULL,
  `seller_btc_wallet`   VARCHAR(255)    DEFAULT NULL,
  `delivery_address`    VARCHAR(255)    DEFAULT NULL,
  `status`              ENUM('pending','awaiting_payment','payment_received','processing','shipped','delivered','completed','cancelled','refunded') NOT NULL DEFAULT 'pending',
  `seller_paid`         TINYINT(1)      NOT NULL DEFAULT 0,
  `seller_paid_at`      TIMESTAMP       NULL DEFAULT NULL,
  `admin_notes`         TEXT            DEFAULT NULL,
  `created_at`          TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`          TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`          TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_buyer_id_foreign` (`buyer_id`),
  KEY `orders_seller_id_foreign` (`seller_id`),
  KEY `orders_product_id_foreign` (`product_id`),
  KEY `orders_store_id_foreign` (`store_id`),
  KEY `orders_conversation_ref_id_foreign` (`conversation_ref_id`),
  CONSTRAINT `orders_buyer_id_foreign`            FOREIGN KEY (`buyer_id`)            REFERENCES `users`         (`id`) ON DELETE CASCADE,
  CONSTRAINT `orders_seller_id_foreign`           FOREIGN KEY (`seller_id`)           REFERENCES `users`         (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_product_id_foreign`          FOREIGN KEY (`product_id`)          REFERENCES `products`      (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_store_id_foreign`            FOREIGN KEY (`store_id`)            REFERENCES `stores`        (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_conversation_ref_id_foreign` FOREIGN KEY (`conversation_ref_id`) REFERENCES `conversations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 14. ADMIN REVENUES
-- ============================================================
CREATE TABLE IF NOT EXISTS `admin_revenues` (
  `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id`        BIGINT UNSIGNED DEFAULT NULL,
  `subscription_id` BIGINT UNSIGNED DEFAULT NULL,
  `source`          ENUM('order_fee','store_subscription','verification_subscription') NOT NULL,
  `amount_usd`      DECIMAL(12,2)   NOT NULL,
  `btc_amount`      DECIMAL(18,8)   DEFAULT NULL,
  `description`     VARCHAR(255)    DEFAULT NULL,
  `created_at`      TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`      TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `admin_revenues_order_id_foreign` (`order_id`),
  KEY `admin_revenues_subscription_id_foreign` (`subscription_id`),
  CONSTRAINT `admin_revenues_order_id_foreign`        FOREIGN KEY (`order_id`)        REFERENCES `orders`             (`id`) ON DELETE SET NULL,
  CONSTRAINT `admin_revenues_subscription_id_foreign` FOREIGN KEY (`subscription_id`) REFERENCES `store_subscriptions` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 15. BITCOIN TRANSACTIONS
-- ============================================================
CREATE TABLE IF NOT EXISTS `bitcoin_transactions` (
  `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id`       BIGINT UNSIGNED DEFAULT NULL,
  `subscription_id`BIGINT UNSIGNED DEFAULT NULL,
  `user_id`        BIGINT UNSIGNED NOT NULL,
  `purpose`        ENUM('order_payment','store_subscription','verification_subscription','seller_payout') NOT NULL,
  `tx_hash`        VARCHAR(255)    DEFAULT NULL,
  `from_wallet`    VARCHAR(255)    DEFAULT NULL,
  `to_wallet`      VARCHAR(255)    NOT NULL,
  `btc_amount`     DECIMAL(18,8)   NOT NULL,
  `usd_equivalent` DECIMAL(12,2)   DEFAULT NULL,
  `status`         ENUM('pending','confirming','confirmed','failed') NOT NULL DEFAULT 'pending',
  `confirmations`  INT             NOT NULL DEFAULT 0,
  `notes`          TEXT            DEFAULT NULL,
  `confirmed_at`   TIMESTAMP       NULL DEFAULT NULL,
  `created_at`     TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`     TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bitcoin_transactions_order_id_foreign` (`order_id`),
  KEY `bitcoin_transactions_subscription_id_foreign` (`subscription_id`),
  KEY `bitcoin_transactions_user_id_foreign` (`user_id`),
  CONSTRAINT `bitcoin_transactions_order_id_foreign`        FOREIGN KEY (`order_id`)        REFERENCES `orders`             (`id`) ON DELETE SET NULL,
  CONSTRAINT `bitcoin_transactions_subscription_id_foreign` FOREIGN KEY (`subscription_id`) REFERENCES `store_subscriptions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bitcoin_transactions_user_id_foreign`         FOREIGN KEY (`user_id`)         REFERENCES `users`              (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 16. FCM TOKENS
-- ============================================================
CREATE TABLE IF NOT EXISTS `fcm_tokens` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`     BIGINT UNSIGNED NOT NULL,
  `token`       VARCHAR(255)    NOT NULL,
  `device_type` VARCHAR(255)    DEFAULT NULL,
  `created_at`  TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`  TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `fcm_tokens_token_unique` (`token`),
  KEY `fcm_tokens_user_id_foreign` (`user_id`),
  CONSTRAINT `fcm_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 17. APP NOTIFICATIONS
-- ============================================================
CREATE TABLE IF NOT EXISTS `app_notifications` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`    BIGINT UNSIGNED NOT NULL,
  `type`       VARCHAR(255)    NOT NULL,
  `title`      VARCHAR(255)    NOT NULL,
  `body`       TEXT            NOT NULL,
  `link`       VARCHAR(255)    DEFAULT NULL,
  `read_at`    TIMESTAMP       NULL DEFAULT NULL,
  `created_at` TIMESTAMP       NULL DEFAULT NULL,
  `updated_at` TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_notifications_user_id_read_at_index` (`user_id`, `read_at`),
  CONSTRAINT `app_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 18. APP SETTINGS
-- ============================================================
CREATE TABLE IF NOT EXISTS `app_settings` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key`        VARCHAR(255)    NOT NULL,
  `value`      TEXT            DEFAULT NULL,
  `created_at` TIMESTAMP       NULL DEFAULT NULL,
  `updated_at` TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `app_settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 19. MIGRATIONS (pre-populated — tells Artisan everything is done)
-- ============================================================
CREATE TABLE IF NOT EXISTS `migrations` (
  `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch`     INT          NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table',                              1),
('0001_01_01_000001_create_cache_table',                              1),
('0001_01_01_000002_create_jobs_table',                               1),
('2026_04_10_231622_add_fields_to_users_table',                       1),
('2026_04_10_231622_create_conversations_table',                      1),
('2026_04_10_231622_create_messages_table',                           1),
('2026_04_10_231622_create_products_table',                           1),
('2026_04_10_231622_create_store_subscriptions_table',                1),
('2026_04_10_231622_create_store_verifications_table',                1),
('2026_04_10_231622_create_stores_table',                             1),
('2026_04_10_231623_create_admin_revenues_table',                     1),
('2026_04_10_231623_create_bitcoin_transactions_table',               1),
('2026_04_10_231623_create_fcm_tokens_table',                         1),
('2026_04_10_231623_create_orders_table',                             1),
('2026_04_11_072139_add_currency_fields_to_stores_table',             1),
('2026_04_11_072140_create_store_currency_requests_table',            1),
('2026_04_11_150411_add_suspension_fields_to_users_table',            1),
('2026_04_11_152708_add_wallet_fields_to_users_table',                1),
('2026_04_12_133603_add_payment_ref_to_store_subscriptions_table',    1),
('2026_04_12_135009_add_payment_proof_to_store_subscriptions_table',  1),
('2026_04_12_185750_add_payment_fields_to_conversations_table',       1),
('2026_04_12_185750_add_payout_btc_to_stores_table',                  1),
('2026_04_12_185750_create_notifications_table',                      1),
('2026_04_12_185751_add_flw_tx_id_to_store_subscriptions_table',      1),
('2026_04_14_000001_fix_conversations_reference_code_unique',         1),
('2026_04_14_100000_create_app_settings_table',                       1),
('2026_04_16_000001_add_seller_admin_type_to_conversations_table',    1),
('2026_04_16_000002_fix_messages_fk_after_conversations_rename',      1);

-- ============================================================
-- 20. SEED DATA
-- ============================================================

-- Admin user  (password: change_me_now)
-- Hash is bcrypt of 'change_me_now' — CHANGE THIS after first login
INSERT INTO `users`
  (`name`, `email`, `password`, `role`, `is_active`, `email_verified_at`, `created_at`, `updated_at`)
VALUES (
  'Admin',
  'admin@ott.com',
  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uZutcitEI',
  'admin',
  1,
  NOW(), NOW(), NOW()
);

SET FOREIGN_KEY_CHECKS = 1;
