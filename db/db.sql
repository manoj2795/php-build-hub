-- =========================================================
-- Build Hub — APK & IPA Distribution Portal
-- Complete MySQL Database Schema
-- =========================================================

CREATE DATABASE IF NOT EXISTS build_hub
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE build_hub;

-- =========================================================
-- DROP TABLES (FOR RE-RUN)
-- =========================================================

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS download_logs;
DROP TABLE IF EXISTS login_logs;
DROP TABLE IF EXISTS builds;
DROP TABLE IF EXISTS project_users;
DROP TABLE IF EXISTS flavours;
DROP TABLE IF EXISTS build_types;
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

SET FOREIGN_KEY_CHECKS = 1;

-- =========================================================
-- ROLES TABLE
-- =========================================================

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

-- =========================================================
-- USERS TABLE
-- =========================================================

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,

    role_id INT NOT NULL,

    name VARCHAR(100) NOT NULL,

    email VARCHAR(150) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    platform ENUM('android', 'ios', 'both') DEFAULT 'both',

    status ENUM('active', 'inactive') DEFAULT 'active',

    last_login DATETIME NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_users_role
        FOREIGN KEY (role_id)
        REFERENCES roles(id)
        ON DELETE CASCADE
);

-- =========================================================
-- PROJECTS TABLE
-- =========================================================

CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,

    project_name VARCHAR(150) NOT NULL,

    description TEXT NULL,

    platform ENUM('android', 'ios', 'both') DEFAULT 'both',

    status ENUM('active', 'inactive') DEFAULT 'active',

    created_by INT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_projects_created_by
        FOREIGN KEY (created_by)
        REFERENCES users(id)
        ON DELETE SET NULL
);

-- =========================================================
-- FLAVOURS TABLE
-- =========================================================

CREATE TABLE flavours (
    id INT AUTO_INCREMENT PRIMARY KEY,

    project_id INT NOT NULL,

    flavour_name VARCHAR(100) NOT NULL,

    status ENUM('active', 'inactive') DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_flavours_project
        FOREIGN KEY (project_id)
        REFERENCES projects(id)
        ON DELETE CASCADE
);

-- =========================================================
-- BUILD TYPES TABLE
-- =========================================================

CREATE TABLE build_types (
    id INT AUTO_INCREMENT PRIMARY KEY,

    build_type VARCHAR(50) NOT NULL UNIQUE,

    extension VARCHAR(20) NOT NULL,

    status ENUM('active', 'inactive') DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

-- =========================================================
-- PROJECT USERS TABLE
-- MANY TO MANY RELATION
-- =========================================================

CREATE TABLE project_users (
    id INT AUTO_INCREMENT PRIMARY KEY,

    project_id INT NOT NULL,

    user_id INT NOT NULL,

    assigned_by INT NULL,

    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_project_users_project
        FOREIGN KEY (project_id)
        REFERENCES projects(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_project_users_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_project_users_assigned_by
        FOREIGN KEY (assigned_by)
        REFERENCES users(id)
        ON DELETE SET NULL,

    UNIQUE KEY unique_project_user (project_id, user_id)
);

-- =========================================================
-- BUILDS TABLE
-- =========================================================

CREATE TABLE builds (
    id INT AUTO_INCREMENT PRIMARY KEY,

    project_id INT NOT NULL,

    flavour_id INT NOT NULL,

    build_type_id INT NOT NULL,

    uploaded_by INT NOT NULL,

    version_name VARCHAR(50) NOT NULL,

    version_code VARCHAR(50) NOT NULL,

    release_notes TEXT NULL,

    file_name VARCHAR(255) NOT NULL,

    original_file_name VARCHAR(255) NOT NULL,

    file_path VARCHAR(500) NOT NULL,

    file_size BIGINT NOT NULL,

    download_count INT DEFAULT 0,

    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    status ENUM('active', 'deleted') DEFAULT 'active',

    CONSTRAINT fk_builds_project
        FOREIGN KEY (project_id)
        REFERENCES projects(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_builds_flavour
        FOREIGN KEY (flavour_id)
        REFERENCES flavours(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_builds_build_type
        FOREIGN KEY (build_type_id)
        REFERENCES build_types(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_builds_uploaded_by
        FOREIGN KEY (uploaded_by)
        REFERENCES users(id)
        ON DELETE CASCADE
);

-- =========================================================
-- LOGIN LOGS TABLE
-- =========================================================

CREATE TABLE login_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    login_time DATETIME DEFAULT CURRENT_TIMESTAMP,

    ip_address VARCHAR(100) NULL,

    user_agent TEXT NULL,

    login_status ENUM('success', 'failed') DEFAULT 'success',

    CONSTRAINT fk_login_logs_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);

-- =========================================================
-- DOWNLOAD LOGS TABLE
-- =========================================================

CREATE TABLE download_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,

    build_id INT NOT NULL,

    user_id INT NOT NULL,

    downloaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    ip_address VARCHAR(100) NULL,

    CONSTRAINT fk_download_logs_build
        FOREIGN KEY (build_id)
        REFERENCES builds(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_download_logs_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);

-- =========================================================
-- INDEXES
-- =========================================================

CREATE INDEX idx_users_email
ON users(email);

CREATE INDEX idx_projects_name
ON projects(project_name);

CREATE INDEX idx_flavours_project
ON flavours(project_id);

CREATE INDEX idx_builds_project
ON builds(project_id);

CREATE INDEX idx_builds_uploaded_by
ON builds(uploaded_by);

CREATE INDEX idx_builds_uploaded_at
ON builds(uploaded_at);

CREATE INDEX idx_download_logs_build
ON download_logs(build_id);

CREATE INDEX idx_login_logs_user
ON login_logs(user_id);

-- =========================================================
-- SEED DATA
-- =========================================================

-- =========================================================
-- ROLES
-- =========================================================

INSERT INTO roles (role_name) VALUES
('admin'),
('developer'),
('tester');

-- =========================================================
-- USERS
-- PASSWORD = password123
-- =========================================================

INSERT INTO users (
    role_id,
    name,
    email,
    password,
    platform,
    status
) VALUES
(
    1,
    'Super Admin',
    'admin@example.com',
    '$2y$10$wH7xg8gV5VJ7KQvJ7V5sIuM3zF8Qw1l9B6J0tM8v1uA3N9mR7jK5K',
    'both',
    'active'
),
(
    2,
    'Android Developer',
    'android.dev@example.com',
    '$2y$10$wH7xg8gV5VJ7KQvJ7V5sIuM3zF8Qw1l9B6J0tM8v1uA3N9mR7jK5K',
    'android',
    'active'
),
(
    2,
    'iOS Developer',
    'ios.dev@example.com',
    '$2y$10$wH7xg8gV5VJ7KQvJ7V5sIuM3zF8Qw1l9B6J0tM8v1uA3N9mR7jK5K',
    'ios',
    'active'
),
(
    3,
    'QA Tester',
    'tester@example.com',
    '$2y$10$wH7xg8gV5VJ7KQvJ7V5sIuM3zF8Qw1l9B6J0tM8v1uA3N9mR7jK5K',
    'both',
    'active'
);

-- =========================================================
-- PROJECTS
-- =========================================================

INSERT INTO projects (
    project_name,
    description,
    platform,
    status,
    created_by
) VALUES
(
    'ECommerce App',
    'Main ecommerce mobile application',
    'both',
    'active',
    1
),
(
    'Delivery App',
    'Internal delivery management application',
    'android',
    'active',
    1
);

-- =========================================================
-- FLAVOURS
-- =========================================================

INSERT INTO flavours (
    project_id,
    flavour_name,
    status
) VALUES
(1, 'dev', 'active'),
(1, 'qa', 'active'),
(1, 'staging', 'active'),
(1, 'production', 'active'),
(2, 'dev', 'active'),
(2, 'qa', 'active');

-- =========================================================
-- BUILD TYPES
-- =========================================================

INSERT INTO build_types (
    build_type,
    extension,
    status
) VALUES
('APK', '.apk', 'active'),
('IPA', '.ipa', 'active');

-- =========================================================
-- PROJECT USER ASSIGNMENTS
-- =========================================================

INSERT INTO project_users (
    project_id,
    user_id,
    assigned_by
) VALUES
(1, 2, 1),
(1, 3, 1),
(1, 4, 1),
(2, 2, 1),
(2, 4, 1);

-- =========================================================
-- BUILDS
-- =========================================================

INSERT INTO builds (
    project_id,
    flavour_id,
    build_type_id,
    uploaded_by,
    version_name,
    version_code,
    release_notes,
    file_name,
    original_file_name,
    file_path,
    file_size,
    download_count,
    status
) VALUES
(
    1,
    1,
    1,
    2,
    '1.0.0',
    '100',
    'Initial development build',
    'build_001.apk',
    'ecommerce-dev.apk',
    '/uploads/projects/ecommerce/dev/apk/build_001.apk',
    25400125,
    10,
    'active'
),
(
    1,
    2,
    2,
    3,
    '1.0.1',
    '101',
    'QA testing IPA build',
    'build_002.ipa',
    'ecommerce-qa.ipa',
    '/uploads/projects/ecommerce/qa/ipa/build_002.ipa',
    40214520,
    4,
    'active'
);

-- =========================================================
-- LOGIN LOGS
-- =========================================================

INSERT INTO login_logs (
    user_id,
    ip_address,
    user_agent,
    login_status
) VALUES
(
    1,
    '192.168.1.10',
    'Chrome Browser',
    'success'
),
(
    2,
    '192.168.1.11',
    'Firefox Browser',
    'success'
);

-- =========================================================
-- DOWNLOAD LOGS
-- =========================================================

INSERT INTO download_logs (
    build_id,
    user_id,
    ip_address
) VALUES
(
    1,
    4,
    '192.168.1.20'
),
(
    2,
    4,
    '192.168.1.20'
);

-- =========================================================
-- VIEW ALL TABLES
-- =========================================================

SHOW TABLES;

-- =========================================================
-- VERIFY DATA
-- =========================================================

SELECT * FROM roles;
SELECT * FROM users;
SELECT * FROM projects;
SELECT * FROM flavours;
SELECT * FROM build_types;
SELECT * FROM project_users;
SELECT * FROM builds;
SELECT * FROM login_logs;
SELECT * FROM download_logs;