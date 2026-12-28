CREATE DATABASE IF NOT EXISTS mohammed_registration_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE mohammed_registration_db;

CREATE TABLE IF NOT EXISTS registered_students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  academic_number VARCHAR(30) NOT NULL UNIQUE,
  specialty VARCHAR(80) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  photo VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO registered_students (full_name, academic_number, specialty, phone, photo) VALUES
('خالد وليد السقاف', '2026001', 'تقنية معلومات', '770000001', NULL),
('ريم سامي القاضي', '2026002', 'علوم حاسوب', '770000002', NULL);
