<?php
// Run once in your browser after importing database.sql, then delete this file.
require_once __DIR__ . '/includes/db.php';
if ($pdo->query("SELECT id FROM users WHERE role = 'admin' LIMIT 1")->fetch()) {
    exit('Admin account already exists. Delete setup_admin.php now.');
}
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if (strlen($password) < 8) {
        $message = 'Use at least 8 characters.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO users (student_id,full_name,email,password_hash,role) VALUES (?,?,?,?, "admin")');
        $stmt->execute(['MSU-ADMIN', 'MSU Administrator', 'admin@msu.local', password_hash($password, PASSWORD_DEFAULT)]);
        exit('Admin account created for admin@msu.local. Delete setup_admin.php now.');
    }
}
?>
<!doctype html>
<meta charset="utf-8">
<title>Create admin account</title>
<h1>Create admin account</h1>
<p>Email: admin@msu.local</p>
<p><?= htmlspecialchars($message) ?></p>
<form method="post">
  <label>Choose a password <input type="password" name="password" minlength="8" required></label>
  <button type="submit">Create admin</button>
</form>
