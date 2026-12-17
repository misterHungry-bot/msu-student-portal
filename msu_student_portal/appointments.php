<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
if (!is_logged_in()) redirect('login.php');
date_default_timezone_set('Asia/Kuala_Lumpur');

// Department => [last working day (1 = Monday), opening time, closing time]
$departments = [
    'IT Service Desk' => [5, '08:30', '17:00'],
    'Academic Office' => [4, '09:00', '16:30'],
    'Student Affairs' => [5, '08:30', '16:00'],
];
$userId = (int)$_SESSION['user']['id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['action'] ?? '') === 'cancel') {
        // user_id in the WHERE clause stops students cancelling other people's bookings.
        $stmt = $pdo->prepare('DELETE FROM appointments WHERE id = ? AND user_id = ?');
        $stmt->execute([(int)($_POST['id'] ?? 0), $userId]);
        flash('success', 'Appointment cancelled.');
        redirect('appointments.php');
    }

    $department = $_POST['department'] ?? '';
    $date = $_POST['appointment_date'] ?? '';
    $time = $_POST['appointment_time'] ?? '';
    $reason = trim($_POST['reason'] ?? '');
    $when = DateTime::createFromFormat('Y-m-d H:i', "$date $time");

    if (!isset($departments[$department]) || !$when || $when->format('Y-m-d H:i') !== "$date $time" || $reason === '') {
        $errors[] = 'Please complete all fields.';
    } elseif (mb_strlen($reason) > 255) {
        $errors[] = 'The reason must be 255 characters or fewer.';
    } elseif ($when <= new DateTime()) {
        $errors[] = 'Please choose a date and time in the future.';
    } else {
        [$lastDay, $open, $close] = $departments[$department];
        if ((int)$when->format('N') > $lastDay || $time < $open || $time >= $close) {
            $errors[] = 'That department is closed at this time. Check the support hours.';
        } else {
            $stmt = $pdo->prepare('SELECT id FROM appointments WHERE department = ? AND appointment_date = ? AND appointment_time = ?');
            $stmt->execute([$department, $date, $time]);
            if ($stmt->fetch()) {
                $errors[] = 'That time is already booked. Please choose another.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO appointments (user_id, department, appointment_date, appointment_time, reason) VALUES (?,?,?,?,?)');
                $stmt->execute([$userId, $department, $date, $time, $reason]);
                flash('success', 'Your appointment is booked.');
                redirect('appointments.php');
            }
        }
    }
}

$stmt = $pdo->prepare('SELECT * FROM appointments WHERE user_id = ? ORDER BY appointment_date, appointment_time');
$stmt->execute([$userId]);
$bookings = $stmt->fetchAll();
$pageTitle = 'Appointments';
include __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/polish.css">
<section class="page-hero"><span class="eyebrow red">STUDENT SUPPORT</span><h1>Book an appointment</h1><p>Choose a department, date and time.</p></section>
<section class="section-pad admin-layout">
<div class="admin-form-panel"><span class="eyebrow red">NEW BOOKING</span><h2>Appointment details</h2>
<?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" class="form-stack compact-form"><?= csrf_field() ?>
<label>Department<select name="department" required><?php foreach ($departments as $name => $hours): ?><option <?= (($_POST['department'] ?? '') === $name) ? 'selected' : '' ?>><?= e($name) ?></option><?php endforeach; ?></select></label>
<div class="two-fields"><label>Date<input type="date" name="appointment_date" min="<?= date('Y-m-d') ?>" required value="<?= e($_POST['appointment_date'] ?? '') ?>"></label><label>Time<input type="time" name="appointment_time" required value="<?= e($_POST['appointment_time'] ?? '') ?>"></label></div>
<label>Reason<input name="reason" maxlength="255" required value="<?= e($_POST['reason'] ?? '') ?>" placeholder="e.g. Cannot connect to campus Wi-Fi"></label>
<button class="btn btn-red full" type="submit">Book appointment <span>→</span></button>
</form></div>
<div class="admin-records"><div class="records-title"><div><span class="eyebrow red">YOUR BOOKINGS</span><h2>My appointments</h2></div></div>
<div class="table-wrap"><table><thead><tr><th>Date / time</th><th>Department</th><th>Reason</th><th>Action</th></tr></thead><tbody>
<?php foreach ($bookings as $b): ?><tr><td><?= e($b['appointment_date']) ?><br><small><?= e(substr($b['appointment_time'], 0, 5)) ?></small></td><td><?= e($b['department']) ?></td><td><?= e($b['reason']) ?></td><td><form method="post" onsubmit="return confirm('Cancel this appointment?')"><?= csrf_field() ?><input type="hidden" name="action" value="cancel"><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><button class="delete-link" type="submit">Cancel</button></form></td></tr><?php endforeach; ?>
<?php if (!$bookings): ?><tr><td colspan="4">No appointments yet.</td></tr><?php endif; ?>
</tbody></table></div></div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
