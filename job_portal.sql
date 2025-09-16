-- Database: job_portal
CREATE DATABASE IF NOT EXISTS job_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE job_portal;

CREATE TABLE IF NOT EXISTS jobs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  company VARCHAR(255) NOT NULL,
  location VARCHAR(255) DEFAULT '',
  description TEXT,
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  job_id INT NOT NULL,
  name VARCHAR(200),
  email VARCHAR(200),
  resume_path VARCHAR(500),
  applied_at DATETIME,
  FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data
INSERT INTO jobs (title,company,location,description,created_at) VALUES
('Frontend Developer','Acme Labs','Remote','Build user interfaces with HTML/CSS/JS',NOW()),
('Backend PHP Developer','Nova Soft','Bengaluru, India','Work on APIs and services (PHP/MySQL)',NOW()),
('Product Designer','Pixel Works','Hyderabad, India','Design beautiful product experiences',NOW());
