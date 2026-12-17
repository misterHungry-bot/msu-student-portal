<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('timetable.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>$user['id'], 'name'=>$user['full_name'], 'email'=>$user['email'], 'role'=>$user['role']];
        if (!empty($_POST['remember'])) {
            // Session cookie is retained by the browser session; persistent login tokens are intentionally not used in this student project.
        }
        redirect($user['role'] === 'admin' ? 'admin.php' : 'index.php');
    } else $error = 'The email or password is incorrect.';
}
$pageTitle = 'Student login';
include __DIR__ . '/includes/header.php';
?>
<section class="auth-layout login-layout"><div class="auth-aside"><span class="eyebrow">YOUR MSU CONNECTION</span><h1>Good to see<br><em>you again.</em></h1><p>Sign in to check your timetable and stay connected with campus life.</p><div class="aside-mark">MSU<span>STUDENT PORTAL</span></div></div><div class="auth-panel"><div class="login-symbol">MSU</div><span class="eyebrow red">STUDENT PORTAL</span><h2>Sign in</h2><p class="muted">Use your registered university email.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form-stack"><?= csrf_field() ?>
<label>Email address<input type="email" name="email" required autocomplete="username" placeholder="name@example.com"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password" placeholder="Enter your password"></label>
<div class="form-options"><label class="check-label"><input type="checkbox" name="remember" value="1"> Remember me</label><span class="muted small">Keep your login details private</span></div>
<button class="btn btn-red full" type="submit">Sign in <span>→</span></button>
</form><p class="auth-switch">Don't have an account? <a href="register.php">Register here</a></p></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>