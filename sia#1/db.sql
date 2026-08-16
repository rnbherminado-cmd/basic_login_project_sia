-- Database schema for Student Login System
-- Run these commands in phpMyAdmin or the MySQL CLI

CREATE DATABASE IF NOT EXISTS sia_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sia_db;

CREATE TABLE IF NOT EXISTS student (
  stud_id INT AUTO_INCREMENT PRIMARY KEY,
  stud_fname VARCHAR(100) NOT NULL,
  stud_mname VARCHAR(100),
  stud_lname VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS credential (
  cre_id INT AUTO_INCREMENT PRIMARY KEY,
  cre_email VARCHAR(100) NOT NULL UNIQUE,
  cre_password VARCHAR(255) NOT NULL,
  stud_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (stud_id) REFERENCES student(stud_id)
);

CREATE TABLE IF NOT EXISTS information (
  info_id INT AUTO_INCREMENT PRIMARY KEY,
  info_yearLvl INT NOT NULL,
  info_sub VARCHAR(255) NOT NULL,
  info_time TIME NOT NULL,
  info_course VARCHAR(100) NOT NULL,
  stud_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (stud_id) REFERENCES student(stud_id)
);

-- Optional: insert sample data
-- INSERT INTO student (stud_fname, stud_mname, stud_lname) VALUES ('John', 'M', 'Doe');
-- INSERT INTO credential (cre_email, cre_password, stud_id) VALUES ('john@example.com', '$2y$10$...', 1);
-- INSERT INTO information (info_yearLvl, info_sub, info_time, info_course, stud_id) VALUES (1, 'Mathematics', '09:30:00', 'CS', 1);
