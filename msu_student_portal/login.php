<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
// Stores the signed-in user in the session.
function start_login(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user'] = ['id'=>$user['id'], 'name'=>$user['full_name'], 'email'=>$user['email'], 'role'=>$user['role']];
}
// Signature for the "Remember me" cookie. It stops the cookie being edited.
function remember_signature(array $user, int $expires): string {
    return hash_hmac('sha256', $user['id'] . '|' . $expires, $user['password_hash']);
}

// Sign in automatically if a valid "Remember me" cookie exists.
if (!is_logged_in() && !empty($_COOKIE['remember'])) {
    [$id, $expires, $signature] = array_pad(explode('|', (string)$_COOKIE['remember']), 3, '');
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([(int)$id]);
    $user = $stmt->fetch();
    if ($user && (int)$expires > time() && hash_equals(remember_signature($user, (int)$expires), $signature)) {
        start_login($user);
    }
}
if (is_logged_in()) redirect($_SESSION['user']['role'] === 'admin' ? 'admin.php' : 'index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        start_login($user);
        if (!empty($_POST['remember'])) {
            $expires = time() + 60 * 60 * 24 * 30; // 30 days
            setcookie('remember', $user['id'] . '|' . $expires . '|' . remember_signature($user, $expires), ['expires'=>$expires, 'path'=>'/', 'httponly'=>true, 'samesite'=>'Lax']);
        } else {
            setcookie('remember', '', time() - 3600, '/');
        }
        redirect($user['role'] === 'admin' ? 'admin.php' : 'index.php');
    } else $error = 'The email or password is incorrect.';
}
$pageTitle = 'Student login';
include __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/polish.css">
<section class="auth-layout login-layout"><div class="auth-aside"><span class="eyebrow">YOUR MSU CONNECTION</span><h1>Good to see<br><em>you again.</em></h1><p>Sign in to check your timetable and stay connected with campus life.</p><div class="aside-mark">MSU<span>STUDENT PORTAL</span></div></div><div class="auth-panel"><div class="login-symbol">MSU</div><span class="eyebrow red">STUDENT PORTAL</span><h2>Sign in</h2><p class="muted">Use your registered university email.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form-stack"><?= csrf_field() ?>
<label>Email address<input type="email" name="email" required autocomplete="username" placeholder="name@example.com"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password" placeholder="Enter your password"></label>
<div class="form-options"><label class="check-label"><input type="checkbox" name="remember" value="1"> Remember me</label><span class="muted small">Keep your login details private</span></div>
<button class="btn btn-red full" type="submit">Sign in <span>→</span></button>
</form><p class="auth-switch">Don't have an account? <a href="register.php">Register here</a></p></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>