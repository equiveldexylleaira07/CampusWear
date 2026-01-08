CREATE DATABASE IF NOT EXISTS campuswear_db;
USE campuswear_db;

CREATE TABLE IF NOT EXISTS organizations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    type ENUM('academic', 'non-academic', 'isc') NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS merchandise (
    id INT AUTO_INCREMENT PRIMARY KEY,
    org_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg',
    stock INT DEFAULT 0,
    size VARCHAR(50),
    color VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (org_id) REFERENCES organizations(id) ON DELETE CASCADE,
    INDEX idx_org (org_id),
    INDEX idx_name (name)
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
);

CREATE TABLE IF NOT EXISTS purchases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    merch_id INT NOT NULL,
    merch_name VARCHAR(200) NOT NULL,
    org_name VARCHAR(100) NOT NULL,
    quantity INT DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    shipping_address TEXT,
    payment_status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (merch_id) REFERENCES merchandise(id) ON DELETE SET NULL,
    INDEX idx_username (username),
    INDEX idx_merch (merch_id)
);

CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    merch_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (merch_id) REFERENCES merchandise(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favorite (username, merch_id),
    INDEX idx_username (username)
);

INSERT INTO organizations (name, type, description) VALUES
('AFBA', 'academic', 'Association of Future Business Administrators'),
('COMSOC', 'academic', 'Computer Society'),
('ITECH', 'academic', 'Information Technology Society'),
('JPIIE', 'academic', 'John Paul II Institute of Education'),
('OECES', 'academic', 'Organization of Electronics and Communications Engineering Students'),
('PSYCHSOC', 'academic', 'Psychology Society'),
('SEES', 'academic', 'Society of Electrical Engineering Students'),
('PSTO', 'academic', 'Philippine Society of Technical Organizations'),
('YSFPA', 'academic', 'Young Scientists and Future Professionals Association'),

('CSC', 'non-academic', 'Cultural Society Club'),
('SDSS', 'non-academic', 'Student Development and Support Services'),
('Arise and Shine', 'non-academic', 'Spiritual and Community Organization'),
('BHB', 'non-academic', 'Brotherhood of Honor and Brotherhood'),
('Indak Batangan', 'non-academic', 'Dance Organization'),
('DAS', 'non-academic', 'Drama and Arts Society'),
('Kataga', 'non-academic', 'Literary Organization'),
('Mozart\'s Guild', 'non-academic', 'Music Organization'),
('Teatro Batangan', 'non-academic', 'Theater Organization'),
('The Searcher', 'non-academic', 'Media and Publication Organization'),
('YSLM', 'non-academic', 'Young Servant Leaders Movement'),

-- ISC Organization
('ISC', 'isc', 'Inter-School Council');