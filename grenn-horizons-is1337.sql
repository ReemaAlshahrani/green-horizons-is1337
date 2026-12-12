CREATE DATABASE IF NOT EXISTS green_horizons_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE green_horizons_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  dob DATE NOT NULL,
  gender VARCHAR(20) NOT NULL,
  academic_level VARCHAR(40) NOT NULL,
  college VARCHAR(80) NOT NULL,
  home_city VARCHAR(60) NOT NULL,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  interests VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS surveys (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  topics VARCHAR(255) NOT NULL,
  practices VARCHAR(255) NOT NULL,
  awareness_level VARCHAR(40) NOT NULL,
  written_feedback TEXT NOT NULL,
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_surveys_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS feedback (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  reviewer_name VARCHAR(120) NOT NULL,
  rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
  comment TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_feedback_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE SET NULL
);