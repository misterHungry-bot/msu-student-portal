<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
if (!is_logged_in()) redirect('login.php');
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
$stmt = $pdo->query("SELECT * FROM timetable ORDER BY FIELD(day_name,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), start_time");
$records = $stmt->fetchAll();
$byDay = []; foreach ($days as $d) $byDay[$d] = [];
foreach ($records as $r) $byDay[$r['day_name']][] = $r;
$pageTitle = 'View timetable';
include __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/polish.css">
<section class="page-hero timetable-heading"><span class="eyebrow red">YOUR WEEK AT A GLANCE</span><h1>Class timetable</h1><p>Weekly class schedule for the current semester.</p><div class="timetable-legend"><span><i class="dot lecture"></i> Lecture</span><span><i class="dot lab"></i> Lab / practical</span><span><i class="dot activity"></i> Activity</span><span><i class="dot online"></i> Online</span></div></section>
<section class="section-pad timetable-section">
<?php if (!$records): ?><div class="empty-state">No timetable records have been added yet.</div><?php endif; ?>
<div class="schedule-grid">
<?php foreach ($days as $day): ?>
<div class="day-column"><div class="day-heading"><?= substr($day,0,3) ?><span><?= $day ?></span></div>
<?php if (!$byDay[$day]): ?><div class="no-class">No classes scheduled</div><?php endif; ?>
<?php foreach ($byDay[$day] as $r): $kind = strtolower($r['class_type']); ?>
<article class="class-card <?= e($kind) ?>"><div class="class-time"><?= e(date('g:i A', strtotime($r['start_time']))) ?> – <?= e(date('g:i A', strtotime($r['end_time']))) ?></div><strong><?= e($r['subject_code']) ?></strong><h3><?= e($r['subject_name']) ?></h3><p><?= e($r['class_id']) ?><?= $r['venue'] ? ' · '.e($r['venue']) : '' ?></p><small><?= e($r['lecturer']) ?></small></article>
<?php endforeach; ?></div>
<?php endforeach; ?>
</div>
<p class="schedule-note">Timetable information is subject to change. Please check university announcements for updates.</p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>