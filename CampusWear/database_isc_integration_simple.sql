-- ============================================
-- ISC Database Integration - Simple Version
-- Run this if the full version has issues
-- ============================================

USE campuswear_db;

-- Create sync tracking tables
CREATE TABLE IF NOT EXISTS isc_member_sync (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campuswear_member_id INT,
    isc_member_id INT NOT NULL COMMENT 'mbID from tbl_members',
    email VARCHAR(100) NOT NULL,
    sync_status ENUM('synced', 'pending', 'error') DEFAULT 'pending',
    last_synced_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_isc_member_id (isc_member_id),
    INDEX idx_campuswear_member_id (campuswear_member_id),
    INDEX idx_sync_status (sync_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS isc_application_sync (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campuswear_application_id INT,
    isc_application_id INT NOT NULL COMMENT 'apID from tbl_applications',
    email VARCHAR(100) NOT NULL,
    sync_status ENUM('synced', 'pending', 'error') DEFAULT 'pending',
    last_synced_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_isc_application_id (isc_application_id),
    INDEX idx_campuswear_application_id (campuswear_application_id),
    INDEX idx_sync_status (sync_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Add columns to existing tables (run manually if needed)
-- ALTER TABLE isc_members ADD COLUMN isc_member_id INT NULL COMMENT 'Reference to tbl_members.mbID';
-- ALTER TABLE isc_members ADD COLUMN isc_synced_at TIMESTAMP NULL;
-- ALTER TABLE isc_members ADD INDEX idx_isc_member_id (isc_member_id);

-- ALTER TABLE isc_applications ADD COLUMN isc_application_id INT NULL COMMENT 'Reference to tbl_applications.apID';
-- ALTER TABLE isc_applications ADD COLUMN isc_synced_at TIMESTAMP NULL;
-- ALTER TABLE isc_applications ADD INDEX idx_isc_application_id (isc_application_id);
