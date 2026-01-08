USE campuswear_db;

CREATE TABLE IF NOT EXISTS isc_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    name VARCHAR(100) NOT NULL,
    status ENUM('active', 'inactive', 'pending') DEFAULT 'active',
    membership_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_student_id (student_id),
    INDEX idx_status (status)
);

CREATE TABLE IF NOT EXISTS isc_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    student_id VARCHAR(50),
    full_name VARCHAR(100) NOT NULL,
    course VARCHAR(100),
    year_level VARCHAR(20),
    phone VARCHAR(20),
    reason TEXT,
    status ENUM('pending', 'under_review', 'approved', 'rejected') DEFAULT 'pending',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL,
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_email (email)
);

CREATE TABLE IF NOT EXISTS discounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE,
    type ENUM('isc_member', 'promo', 'seasonal') NOT NULL,
    percentage DECIMAL(5,2) DEFAULT 0,
    amount DECIMAL(10,2) DEFAULT 0,
    min_purchase DECIMAL(10,2) DEFAULT 0,
    max_discount DECIMAL(10,2) DEFAULT NULL,
    valid_from DATE,
    valid_until DATE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO discounts (code, type, percentage, is_active) 
VALUES ('ISC_MEMBER', 'isc_member', 10.00, TRUE)
ON DUPLICATE KEY UPDATE percentage = 10.00;
