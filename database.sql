CREATE DATABASE IF NOT EXISTS event_management
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE event_management;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE events (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NULL,
    image VARCHAR(255) NULL,
    location VARCHAR(255) NOT NULL,
    start_at DATETIME NOT NULL,
    end_at DATETIME NOT NULL,
    capacity INT UNSIGNED NOT NULL DEFAULT 50,
    category_id INT UNSIGNED NOT NULL,
    status ENUM('draft','published','cancelled') NOT NULL DEFAULT 'published',
    created_by INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_events_category FOREIGN KEY (category_id) REFERENCES categories(id),
    CONSTRAINT fk_events_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_events_start (start_at),
    INDEX idx_events_status (status)
) ENGINE=InnoDB;

CREATE TABLE registrations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    event_id INT UNSIGNED NOT NULL,
    status ENUM('registered','cancelled') NOT NULL DEFAULT 'registered',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reg_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_reg_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    UNIQUE KEY uq_user_event (user_id,event_id),
    INDEX idx_reg_event_status (event_id,status)
) ENGINE=InnoDB;

DROP TABLE IF EXISTS event_history;

CREATE TABLE event_history (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_id INT UNSIGNED NULL,
    user_id INT UNSIGNED NULL,
    action ENUM('created','updated','cancelled','registered','unregistered') NOT NULL,
    details JSON NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_hist_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE SET NULL,
    CONSTRAINT fk_hist_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_hist_user (user_id, created_at),
    INDEX idx_hist_event (event_id, created_at)
) ENGINE=InnoDB;

INSERT INTO users (name,email,password,role) VALUES
('Administrator','admin@example.com',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin');

INSERT INTO categories (name,description) VALUES
('Công nghệ','Hội thảo và sự kiện công nghệ'),
('Giáo dục','Học tập và chia sẻ kiến thức'),
('Giải trí','Hoạt động giải trí và giao lưu'),
('Thể thao','Sự kiện thể thao');

INSERT INTO events (title,description,location,start_at,end_at,capacity,category_id,status,created_by) VALUES
('Ngày hội Công nghệ 2026','Sự kiện giao lưu, chia sẻ về xu hướng công nghệ và lập trình.','TP. Hồ Chí Minh',
DATE_ADD(NOW(), INTERVAL 10 DAY),DATE_ADD(NOW(), INTERVAL 10 DAY) + INTERVAL 4 HOUR,100,1,'published',1),
('Workshop Kỹ năng học tập','Chia sẻ phương pháp học tập và quản lý thời gian hiệu quả.','Hội trường A',
DATE_ADD(NOW(), INTERVAL 20 DAY),DATE_ADD(NOW(), INTERVAL 20 DAY) + INTERVAL 3 HOUR,60,2,'published',1);
