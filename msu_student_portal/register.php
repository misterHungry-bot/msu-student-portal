<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) { redirect('timetable.php'); }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $studentId = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    if ($studentId === '' || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $errors[] = 'Complete all fields. Use a valid email and a password with at least 8 characters.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? OR student_id = ?');
        $stmt->execute([$email, $studentId]);
        if ($stmt->fetch()) $errors[] = 'That email address or student ID is already registered.';
        else {
            $stmt = $pdo->prepare('INSERT INTO users (student_id, full_name, email, password_hash, role) VALUES (?, ?, ?, ?, "student")');
            $stmt->execute([$studentId, $name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            flash('success', 'Your account has been created. You can now sign in.');
            redirect('login.php');
        }
    }
}
$pageTitle = 'Student registration';
include __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/polish.css">
<section class="auth-layout"><div class="auth-aside"><span class="eyebrow">WELCOME TO MSU</span><h1>Start your<br><em>next chapter.</em></h1><p>Create your student portal account to access your campus information.</p><div class="aside-mark">MSU<span>STUDENT PORTAL</span></div></div><div class="auth-panel"><span class="eyebrow red">NEW STUDENT ACCOUNT</span><h2>Create account</h2><p class="muted">Enter your details below to register.</p>
<?php foreach ($errors as $e): ?><div class="alert error"><?= e($e) ?></div><?php endforeach; ?>
<form method="post" class="form-stack"><?= csrf_field() ?>
<label>Student ID<input name="student_id" required value="<?= e($_POST['student_id'] ?? '') ?>" placeholder="e.g. 0120260900123"></label>
<label>Full name<input name="full_name" required value="<?= e($_POST['full_name'] ?? '') ?>" placeholder="Your full name"></label>
<label>University email<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>" placeholder="name@example.com"></label>
<label>Password<input type="password" name="password" minlength="8" required placeholder="At least 8 characters"></label>
<button class="btn btn-red full" type="submit">Create account <span>→</span></button>
</form><p class="auth-switch">Already registered? <a href="login.php">Sign in</a></p></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>