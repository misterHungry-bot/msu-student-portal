CREATE DATABASE IF NOT EXISTS msu_student_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE msu_student_portal;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(40) NOT NULL UNIQUE,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS timetable (
  id INT AUTO_INCREMENT PRIMARY KEY,
  subject_code VARCHAR(20) NOT NULL,
  subject_name VARCHAR(160) NOT NULL,
  day_name ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  class_id VARCHAR(80) DEFAULT '',
  venue VARCHAR(100) DEFAULT '',
  lecturer VARCHAR(120) DEFAULT '',
  class_type ENUM('lecture','lab','activity','online') NOT NULL DEFAULT 'lecture',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample timetable based on the timetable image supplied for the project.
-- CMT10503 (Basic of Linear Algebra and Calculus) is intentionally not included.
INSERT INTO timetable (subject_code,subject_name,day_name,start_time,end_time,class_id,venue,lecturer,class_type) VALUES
('CCS12703','Introduction to Web Development','Monday','08:00','10:00','A0406','Lecture','Dr. Izzah','lecture'),
('CCS12703','Introduction to Web Development','Tuesday','08:00','10:00','S0706','Lab','Dr. Izzah','lab'),
('CCS10703','Introduction to Human Computer Interaction','Tuesday','12:00','13:00','Online','Online lecture','Dr. Izzah','online'),
('UCS1163','English Language Awareness','Tuesday','14:00','16:00','M0606','Lecture','Fatin','lecture'),
('UCS1163','English Language Awareness','Tuesday','16:00','18:00','Mentoring','Mentoring session','Mentoring','activity'),
('CCS13203','Visual Programming','Wednesday','14:30','16:30','A0712','Lecture','Kinn Abbas Bakon','lecture'),
('CCS10703','Introduction to Human Computer Interaction','Thursday','08:00','10:00','A0712','Lecture','Dr. Izzah','lecture'),
('UCS1163','English Language Awareness','Thursday','12:00','13:00','M0809','Lecture','Fatin','lecture'),
('CCS13203','Visual Programming','Thursday','14:30','16:30','S0706','Lab','Kinn Abbas Bakon','lab'),
('PEC300','Management Skills','Thursday','16:30','18:30','A0705','Activity','Qusna','activity'),
('CMT00303','Mathematics Enrichment','Friday','12:00','13:00','Online','Online lecture','Halim atun Saadiah','online'),
('CMT00303','Mathematics Enrichment','Friday','16:30','18:30','A0712','Lecture','Halim atun Saadiah','lecture');