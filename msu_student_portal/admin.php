<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_admin();
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
$errors = [];
$edit = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare('SELECT * FROM timetable WHERE id = ?'); $s->execute([(int)$_GET['edit']]); $edit = $s->fetch() ?: null;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $s = $pdo->prepare('DELETE FROM timetable WHERE id = ?'); $s->execute([(int)$_POST['id']]); flash('success','Timetable record deleted.'); redirect('admin.php');
    }
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [trim($_POST['subject_code'] ?? ''), trim($_POST['subject_name'] ?? ''), $_POST['day_name'] ?? '', $_POST['start_time'] ?? '', $_POST['end_time'] ?? '', trim($_POST['class_id'] ?? ''), trim($_POST['venue'] ?? ''), trim($_POST['lecturer'] ?? ''), $_POST['class_type'] ?? 'lecture'];
        $limits = [0=>20, 1=>160, 5=>80, 6=>100, 7=>120]; // database column sizes
        $tooLong = false;
        foreach ($limits as $i => $max) if (mb_strlen($data[$i]) > $max) $tooLong = true;
        if ($tooLong) $errors[] = 'One of the fields is too long. Please shorten it.';
        elseif (!in_array($data[8], ['lecture','lab','activity','online'], true)) $errors[] = 'Please choose a valid class type.';
        elseif (!$data[0] || !$data[1] || !in_array($data[2],$days,true) || !$data[3] || !$data[4] || $data[3] >= $data[4]) $errors[] = 'Please complete the required fields and check the class times.';
        else {
            if ($id) { $data[] = $id; $s=$pdo->prepare('UPDATE timetable SET subject_code=?,subject_name=?,day_name=?,start_time=?,end_time=?,class_id=?,venue=?,lecturer=?,class_type=? WHERE id=?'); }
            else { $s=$pdo->prepare('INSERT INTO timetable (subject_code,subject_name,day_name,start_time,end_time,class_id,venue,lecturer,class_type) VALUES (?,?,?,?,?,?,?,?,?)'); }
            $s->execute($data); flash('success','Timetable record saved.'); redirect('admin.php');
        }
    }
}
if ($errors) {
    $edit = ['id'=>(int)($_POST['id'] ?? 0) ?: null];
    foreach (['subject_code','subject_name','day_name','start_time','end_time','class_id','venue','lecturer','class_type'] as $field) $edit[$field] = $_POST[$field] ?? '';
}
$rows = $pdo->query("SELECT * FROM timetable ORDER BY FIELD(day_name,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'),start_time")->fetchAll();
$pageTitle = 'Admin timetable management';
include __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/polish.css">
<section class="page-hero"><span class="eyebrow red">ADMINISTRATION</span><h1>Timetable management</h1><p>Add, update or remove class timetable records.</p></section>
<section class="section-pad admin-layout">
<div class="admin-form-panel"><span class="eyebrow red"><?= !empty($edit['id']) ? 'UPDATE RECORD' : 'NEW RECORD' ?></span><h2><?= !empty($edit['id']) ? 'Edit class' : 'Add a class' ?></h2>
<?php foreach ($errors as $e): ?><div class="alert error"><?= e($e) ?></div><?php endforeach; ?>
<form method="post" class="form-stack compact-form"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
<label>Subject code<input name="subject_code" maxlength="20" required value="<?= e($edit['subject_code'] ?? '') ?>" placeholder="e.g. CCS12703"></label>
<label>Subject name<input name="subject_name" maxlength="160" required value="<?= e($edit['subject_name'] ?? '') ?>"></label>
<label>Day<select name="day_name" required><?php foreach ($days as $d): ?><option <?= (($edit['day_name'] ?? 'Monday')===$d)?'selected':'' ?>><?= $d ?></option><?php endforeach; ?></select></label>
<div class="two-fields"><label>Start time<input type="time" name="start_time" required value="<?= e($edit['start_time'] ?? '') ?>"></label><label>End time<input type="time" name="end_time" required value="<?= e($edit['end_time'] ?? '') ?>"></label></div>
<label>Class / room<input name="class_id" maxlength="80" value="<?= e($edit['class_id'] ?? '') ?>" placeholder="e.g. A0406"></label>
<label>Venue / details<input name="venue" maxlength="100" value="<?= e($edit['venue'] ?? '') ?>" placeholder="Lecture / Lab / Online"></label>
<label>Lecturer<input name="lecturer" maxlength="120" value="<?= e($edit['lecturer'] ?? '') ?>"></label>
<label>Class type<select name="class_type"><?php foreach (['lecture','lab','activity','online'] as $t): ?><option value="<?= $t ?>" <?= (($edit['class_type'] ?? 'lecture')===$t)?'selected':'' ?>><?= ucfirst($t) ?></option><?php endforeach; ?></select></label>
<button class="btn btn-red full" type="submit"><?= !empty($edit['id']) ? 'Save changes' : 'Add timetable record' ?> <span>→</span></button>
<?php if (!empty($edit['id'])): ?><a class="cancel-link" href="admin.php">Cancel editing</a><?php endif; ?></form>
</div>
<div class="admin-records"><div class="records-title"><div><span class="eyebrow red">CURRENT SCHEDULE</span><h2>Timetable records</h2></div><span class="record-count"><?= count($rows) ?> records</span></div>
<div class="table-wrap"><table><thead><tr><th>Day / time</th><th>Subject</th><th>Lecturer / room</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><strong><?= e($r['day_name']) ?></strong><br><small><?= e(substr($r['start_time'],0,5)) ?>–<?= e(substr($r['end_time'],0,5)) ?></small></td><td><strong><?= e($r['subject_code']) ?></strong><br><?= e($r['subject_name']) ?></td><td><?= e($r['lecturer']) ?><br><small><?= e($r['class_id']) ?></small></td><td><div class="action-links"><a href="admin.php?edit=<?= (int)$r['id'] ?>">Edit</a><form method="post" onsubmit="return confirm('Delete this timetable record?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="delete-link" type="submit">Delete</button></form></div></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="4">No records yet.</td></tr><?php endif; ?></tbody></table></div></div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>