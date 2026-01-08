-- ============================================
-- ISC Database Integration with CampusWear
-- This file integrates db_iscstudentorganizationrecords with campuswear_db
-- ============================================

USE campuswear_db;

-- ============================================
-- 1. Create linking/sync tables for data mapping
-- ============================================

-- Table to map ISC members from external database to CampusWear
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

-- Table to map ISC applications from external database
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

-- ============================================
-- 2. Add columns to existing tables for ISC integration
-- ============================================

-- Add ISC member ID reference to isc_members table
-- Check if columns exist before adding
SET @dbname = DATABASE();
SET @tablename = "isc_members";
SET @preparedStatement = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = @dbname 
     AND TABLE_NAME = @tablename 
     AND COLUMN_NAME = 'isc_member_id') > 0,
    "SELECT 'Column isc_member_id already exists'",
    CONCAT("ALTER TABLE ", @tablename, " ADD COLUMN isc_member_id INT NULL COMMENT 'Reference to tbl_members.mbID'")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

SET @preparedStatement = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = @dbname 
     AND TABLE_NAME = @tablename 
     AND COLUMN_NAME = 'isc_synced_at') > 0,
    "SELECT 'Column isc_synced_at already exists'",
    CONCAT("ALTER TABLE ", @tablename, " ADD COLUMN isc_synced_at TIMESTAMP NULL")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add index if it doesn't exist
SET @preparedStatement = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
     WHERE TABLE_SCHEMA = @dbname 
     AND TABLE_NAME = @tablename 
     AND INDEX_NAME = 'idx_isc_member_id') > 0,
    "SELECT 'Index idx_isc_member_id already exists'",
    CONCAT("ALTER TABLE ", @tablename, " ADD INDEX idx_isc_member_id (isc_member_id)")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add ISC application ID reference to isc_applications table
SET @tablename = "isc_applications";
SET @preparedStatement = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = @dbname 
     AND TABLE_NAME = @tablename 
     AND COLUMN_NAME = 'isc_application_id') > 0,
    "SELECT 'Column isc_application_id already exists'",
    CONCAT("ALTER TABLE ", @tablename, " ADD COLUMN isc_application_id INT NULL COMMENT 'Reference to tbl_applications.apID'")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

SET @preparedStatement = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = @dbname 
     AND TABLE_NAME = @tablename 
     AND COLUMN_NAME = 'isc_synced_at') > 0,
    "SELECT 'Column isc_synced_at already exists'",
    CONCAT("ALTER TABLE ", @tablename, " ADD COLUMN isc_synced_at TIMESTAMP NULL")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

SET @preparedStatement = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
     WHERE TABLE_SCHEMA = @dbname 
     AND TABLE_NAME = @tablename 
     AND INDEX_NAME = 'idx_isc_application_id') > 0,
    "SELECT 'Index idx_isc_application_id already exists'",
    CONCAT("ALTER TABLE ", @tablename, " ADD INDEX idx_isc_application_id (isc_application_id)")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- ============================================
-- 3. Views (Optional - Cross-database views may not work in all MySQL versions)
-- ============================================

-- Note: Cross-database views are not recommended
-- Use application-level functions instead (getISCMemberByEmail)

-- ============================================
-- 4. Create stored procedures for syncing
-- ============================================

DELIMITER //

-- Procedure to sync ISC members from external database
CREATE PROCEDURE IF NOT EXISTS sp_sync_isc_members()
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE v_mbID INT;
    DECLARE v_email VARCHAR(100);
    DECLARE v_fname VARCHAR(30);
    DECLARE v_lname VARCHAR(20);
    DECLARE v_mname VARCHAR(20);
    
    DECLARE cur_members CURSOR FOR 
        SELECT mbID, mbEmail, mbFname, mbLname, mbMname 
        FROM db_iscstudentorganizationrecords.tbl_members;
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    OPEN cur_members;
    
    read_loop: LOOP
        FETCH cur_members INTO v_mbID, v_email, v_fname, v_lname, v_mname;
        
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        -- Insert or update in CampusWear isc_members
        INSERT INTO campuswear_db.isc_members (isc_member_id, email, name, status, isc_synced_at)
        VALUES (v_mbID, v_email, CONCAT(v_fname, ' ', v_lname), 'active', NOW())
        ON DUPLICATE KEY UPDATE
            isc_member_id = v_mbID,
            name = CONCAT(v_fname, ' ', v_lname),
            status = 'active',
            isc_synced_at = NOW();
        
        -- Update sync table
        INSERT INTO campuswear_db.isc_member_sync (isc_member_id, email, sync_status, last_synced_at)
        VALUES (v_mbID, v_email, 'synced', NOW())
        ON DUPLICATE KEY UPDATE
            sync_status = 'synced',
            last_synced_at = NOW();
    END LOOP;
    
    CLOSE cur_members;
END //

-- Procedure to sync ISC applications from external database
CREATE PROCEDURE IF NOT EXISTS sp_sync_isc_applications()
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE v_apID INT;
    DECLARE v_email VARCHAR(100);
    DECLARE v_fname VARCHAR(30);
    DECLARE v_lname VARCHAR(20);
    DECLARE v_statusID INT;
    DECLARE v_statusDesc VARCHAR(20);
    
    DECLARE cur_apps CURSOR FOR 
        SELECT a.apID, a.apEmail, a.apFname, a.apLname, a.apStatusID, s.apStatusDesc
        FROM db_iscstudentorganizationrecords.tbl_applications a
        LEFT JOIN db_iscstudentorganizationrecords.tbl_applicationstatus s ON a.apStatusID = s.apStatusID;
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    OPEN cur_apps;
    
    read_loop: LOOP
        FETCH cur_apps INTO v_apID, v_email, v_fname, v_lname, v_statusID, v_statusDesc;
        
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        -- Map status from ISC DB to CampusWear format
        SET @campuswear_status = CASE 
            WHEN v_statusDesc = 'Pending' THEN 'pending'
            WHEN v_statusDesc = 'Approved' THEN 'approved'
            WHEN v_statusDesc = 'Rejected' THEN 'rejected'
            ELSE 'pending'
        END;
        
        -- Find user_id from email
        SET @user_id = (SELECT id FROM campuswear_db.users WHERE email = v_email LIMIT 1);
        
        IF @user_id IS NOT NULL THEN
            -- Insert or update in CampusWear isc_applications
            INSERT INTO campuswear_db.isc_applications (
                user_id, username, email, full_name, isc_application_id, status, isc_synced_at
            )
            SELECT 
                @user_id,
                username,
                v_email,
                CONCAT(v_fname, ' ', v_lname),
                v_apID,
                @campuswear_status,
                NOW()
            FROM campuswear_db.users WHERE id = @user_id
            ON DUPLICATE KEY UPDATE
                status = @campuswear_status,
                isc_application_id = v_apID,
                isc_synced_at = NOW();
        END IF;
        
        -- Update sync table
        INSERT INTO campuswear_db.isc_application_sync (isc_application_id, email, sync_status, last_synced_at)
        VALUES (v_apID, v_email, 'synced', NOW())
        ON DUPLICATE KEY UPDATE
            sync_status = 'synced',
            last_synced_at = NOW();
    END LOOP;
    
    CLOSE cur_apps;
END //

DELIMITER ;

-- ============================================
-- 5. Create triggers for automatic syncing (optional)
-- ============================================

-- Note: Cross-database triggers are not supported in MySQL
-- Use application-level syncing instead

-- ============================================
-- 6. Initial data sync (run after tables are created)
-- ============================================

-- Call sync procedures (uncomment after verifying database connections)
-- CALL sp_sync_isc_members();
-- CALL sp_sync_isc_applications();
