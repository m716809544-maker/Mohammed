CREATE DATABASE IF NOT EXISTS mohammed_students_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE mohammed_students_db;

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_name VARCHAR(100) NOT NULL,
  grade_level VARCHAR(50) NOT NULL,
  section VARCHAR(20) NOT NULL,
  average DECIMAL(5,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO students (student_name, grade_level, section, average) VALUES
('أحمد سالم النجار', 'الصف الثالث الثانوي', 'أ', 92.50),
('سارة خالد العمري', 'الصف الثالث الثانوي', 'ب', 88.00),
('يوسف محمد الحداد', 'الصف الثاني الثانوي', 'أ', 79.75);
