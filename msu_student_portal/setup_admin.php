<?php
// Run once in your browser after importing database.sql, then delete this file.
require_once __DIR__ . '/includes/db.php';
$email = 'admin@msu.local';
$password = 'Admin123!';
$name = 'MSU Administrator';
$studentId = 'MSU-ADMIN';
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$email]);
if (!$stmt->fetch()) {
  $stmt = $pdo->prepare('INSERT INTO users (student_id,full_name,email,password_hash,role) VALUES (?,?,?,?, "admin")');
  $stmt->execute([$studentId,$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
  echo 'Admin account created. Email: admin@msu.local | Password: Admin123!<br>Delete setup_admin.php now.';
} else echo 'Admin account already exists. Delete setup_admin.php now.';