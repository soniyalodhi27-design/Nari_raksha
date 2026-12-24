-- ==========================================
-- WOMEN SAFETY SYSTEM
-- DATABASE
-- ==========================================

CREATE DATABASE IF NOT EXISTS women_safety;

USE women_safety;


-- ==========================================
-- USERS TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- ==========================================
-- EMERGENCY CONTACTS
-- ==========================================

CREATE TABLE IF NOT EXISTS emergency_contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    relation VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_contact_user
    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);


-- ==========================================
-- POLICE USERS
-- ==========================================

CREATE TABLE IF NOT EXISTS police (
    id INT AUTO_INCREMENT PRIMARY KEY,
    officer_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    station_name VARCHAR(150) DEFAULT NULL,
    station_address VARCHAR(255) DEFAULT NULL,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- ==========================================
-- EMERGENCY USERS
-- ==========================================

CREATE TABLE IF NOT EXISTS emergency_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- ==========================================
-- SOS ALERTS
-- ==========================================

CREATE TABLE IF NOT EXISTS sos_alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    latitude DECIMAL(10,8) DEFAULT NULL,
    longitude DECIMAL(11,8) DEFAULT NULL,
    location_address VARCHAR(255) DEFAULT NULL,
    message VARCHAR(500) DEFAULT NULL,

    status ENUM(
        'pending',
        'received',
        'responding',
        'resolved',
        'cancelled'
    ) DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL DEFAULT NULL,

    CONSTRAINT fk_sos_user
    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);


-- ==========================================
-- LOCATION HISTORY
-- ==========================================

CREATE TABLE IF NOT EXISTS location_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    alert_id INT DEFAULT NULL,
    latitude DECIMAL(10,8) NOT NULL,
    longitude DECIMAL(11,8) NOT NULL,
    location_address VARCHAR(255) DEFAULT NULL,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_location_user
    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

    CONSTRAINT fk_location_alert
    FOREIGN KEY (alert_id)
    REFERENCES sos_alerts(id)
    ON DELETE SET NULL
    ON UPDATE CASCADE
);


-- ==========================================
-- ALERT HISTORY
-- ==========================================

CREATE TABLE IF NOT EXISTS alert_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alert_id INT NOT NULL,
    police_id INT DEFAULT NULL,
    action VARCHAR(100) DEFAULT NULL,
    response_message VARCHAR(500) DEFAULT NULL,
    action_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_history_alert
    FOREIGN KEY (alert_id)
    REFERENCES sos_alerts(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

    CONSTRAINT fk_history_police
    FOREIGN KEY (police_id)
    REFERENCES police(id)
    ON DELETE SET NULL
    ON UPDATE CASCADE
);


-- ==========================================
-- ADMIN USERS
-- ==========================================

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- ==========================================
-- SAMPLE ADMIN
-- ==========================================

INSERT INTO admin
(name, email, password)
VALUES
(
    'System Admin',
    'admin@womensafety.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llCwX5GxXkV1b5J5Yq5a'
);

-- ==========================================
-- SAMPLE POLICE USER
-- ==========================================

INSERT INTO police
(
    officer_name,
    email,
    phone,
    password,
    station_name,
    station_address,
    status
)
VALUES
(
    'Police Officer',
    'police@womensafety.com',
    '9999999999',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llCwX5GxXkV1b5J5Yq5a',
    'Women Safety Police Station',
    'Bulandshahr, Uttar Pradesh',
    'active'
);