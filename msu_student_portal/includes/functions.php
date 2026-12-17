<?php
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect($url) { header('Location: '.$url); exit; }
function is_logged_in() { return !empty($_SESSION['user']); }
function require_admin() { if (!is_logged_in() || ($_SESSION['user']['role'] ?? '') !== 'admin') { flash('error','Please sign in with an administrator account.'); redirect('login.php'); } }
function csrf_token() { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_field() { return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function verify_csrf() { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Invalid form token. Please go back and try again.'); } }
function flash($key, $message) { $_SESSION['flash'][$key] = $message; }
function take_flash($key) { $v = $_SESSION['flash'][$key] ?? ''; unset($_SESSION['flash'][$key]); return $v; }