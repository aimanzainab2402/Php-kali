CREATE DATABASE IF NOT EXISTS student_mvc
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_mvc;

CREATE TABLE IF NOT EXISTS students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NULL,
    course VARCHAR(120) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Optional sample record. You can delete this INSERT if you want an empty table.
INSERT INTO students (name, email, phone, course)
SELECT 'Ayesha Khan', 'ayesha@example.com', '03001234567', 'BS Information Technology'
WHERE NOT EXISTS (SELECT 1 FROM students WHERE email = 'ayesha@example.com');
