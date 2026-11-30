CREATE DATABASE IF NOT EXISTS visitor_photo_slideshow
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE visitor_photo_slideshow;

CREATE TABLE IF NOT EXISTS vps_visitors (
  visitor_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  visitor_name VARCHAR(100) NOT NULL,
  recovery_code_hash CHAR(64) NOT NULL UNIQUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS vps_consents (
  consent_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  visitor_id BIGINT UNSIGNED NOT NULL,
  purpose VARCHAR(50) NOT NULL,
  is_granted TINYINT(1) NOT NULL DEFAULT 0,
  policy_version VARCHAR(30) NOT NULL,
  granted_at DATETIME NULL,
  revoked_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_vps_consents_visitor FOREIGN KEY (visitor_id)
    REFERENCES vps_visitors(visitor_id) ON DELETE CASCADE,
  INDEX idx_vps_consent_visitor_purpose (visitor_id, purpose, created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS vps_photos (
  photo_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  visitor_id BIGINT UNSIGNED NOT NULL,
  consent_id BIGINT UNSIGNED NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  stored_name VARCHAR(255) NOT NULL UNIQUE,
  file_path VARCHAR(500) NOT NULL,
  mime_type VARCHAR(100) NOT NULL,
  file_size BIGINT UNSIGNED NOT NULL,
  file_hash CHAR(64) NOT NULL,
  status ENUM('active','hidden','deletion_requested','deleted') NOT NULL DEFAULT 'active',
  uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  CONSTRAINT fk_vps_photos_visitor FOREIGN KEY (visitor_id)
    REFERENCES vps_visitors(visitor_id) ON DELETE CASCADE,
  CONSTRAINT fk_vps_photos_consent FOREIGN KEY (consent_id)
    REFERENCES vps_consents(consent_id) ON DELETE RESTRICT,
  INDEX idx_vps_photos_slideshow (status, deleted_at, uploaded_at),
  INDEX idx_vps_photos_visitor (visitor_id, uploaded_at),
  INDEX idx_vps_photos_consent (consent_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS vps_admins (
  admin_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS vps_settings (
  setting_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value VARCHAR(255) NOT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO vps_settings (setting_key, setting_value) VALUES
 ('slideshow_duration_seconds','8'),
 ('slideshow_refresh_seconds','10')
ON DUPLICATE KEY UPDATE setting_key = VALUES(setting_key);
