CREATE DATABASE IF NOT EXISTS student_registration_system;
USE student_registration_system;

CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    student_id VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    semester VARCHAR(50) NOT NULL,
    course1_name VARCHAR(100) NOT NULL,
    course1_code VARCHAR(20) NOT NULL,
    course2_name VARCHAR(100) NOT NULL,
    course2_code VARCHAR(20) NOT NULL,
    course3_name VARCHAR(100) NOT NULL,
    course3_code VARCHAR(20) NOT NULL,
    course4_name VARCHAR(100) NOT NULL,
    course4_code VARCHAR(20) NOT NULL,
    course5_name VARCHAR(100) NOT NULL,
    course5_code VARCHAR(20) NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
