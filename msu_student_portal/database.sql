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
-- Sample rows are added only when the table is empty, so importing twice will not duplicate them.
INSERT INTO timetable (subject_code,subject_name,day_name,start_time,end_time,class_id,venue,lecturer,class_type)
SELECT * FROM (
  SELECT 'CCS12703' AS subject_code, 'Introduction to Web Development' AS subject_name, 'Monday' AS day_name, '08:00' AS start_time, '10:00' AS end_time, 'A0406' AS class_id, 'Lecture' AS venue, 'Dr. Izzah' AS lecturer, 'lecture' AS class_type
  UNION ALL SELECT 'CCS12703','Introduction to Web Development','Tuesday','08:00','10:00','S0706','Lab','Dr. Izzah','lab'
  UNION ALL SELECT 'CCS10703','Introduction to Human Computer Interaction','Tuesday','12:00','13:00','Online','Online lecture','Dr. Izzah','online'
  UNION ALL SELECT 'UCS1163','English Language Awareness','Tuesday','14:00','16:00','M0606','Lecture','Fatin','lecture'
  UNION ALL SELECT 'UCS1163','English Language Awareness','Tuesday','16:00','18:00','Mentoring','Mentoring session','Mentoring','activity'
  UNION ALL SELECT 'CCS13203','Visual Programming','Wednesday','14:30','16:30','A0712','Lecture','Kinn Abbas Bakon','lecture'
  UNION ALL SELECT 'CCS10703','Introduction to Human Computer Interaction','Thursday','08:00','10:00','A0712','Lecture','Dr. Izzah','lecture'
  UNION ALL SELECT 'UCS1163','English Language Awareness','Thursday','12:00','13:00','M0809','Lecture','Fatin','lecture'
  UNION ALL SELECT 'CCS13203','Visual Programming','Thursday','14:30','16:30','S0706','Lab','Kinn Abbas Bakon','lab'
  UNION ALL SELECT 'PEC300','Management Skills','Thursday','16:30','18:30','A0705','Activity','Qusna','activity'
  UNION ALL SELECT 'CMT00303','Mathematics Enrichment','Friday','12:00','13:00','Online','Online lecture','Halim atun Saadiah','online'
  UNION ALL SELECT 'CMT00303','Mathematics Enrichment','Friday','16:30','18:30','A0712','Lecture','Halim atun Saadiah','lecture'
) AS sample
WHERE NOT EXISTS (SELECT 1 FROM timetable);

CREATE TABLE IF NOT EXISTS appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  department VARCHAR(40) NOT NULL,
  appointment_date DATE NOT NULL,
  appointment_time TIME NOT NULL,
  reason VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY one_booking_per_slot (department, appointment_date, appointment_time),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
