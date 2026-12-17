<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
if (!is_logged_in()) redirect('login.php');
$pageTitle = 'Services';
include __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/polish.css">
<section class="page-hero"><span class="eyebrow red">HERE TO SUPPORT YOU</span><h1>Student services</h1><p>Find the right support for your academic and campus needs.</p><a class="btn btn-red" href="appointments.php">Book an appointment <span>→</span></a></section>
<section class="service-list section-pad">
  <article class="service-row"><div class="service-index">01</div><div><h2>IT &amp; software support</h2><p>Get help with campus Wi-Fi, student portal access, learning platforms and laboratory software.</p></div><span class="service-symbol">⌘</span></article>
  <article class="service-row"><div class="service-index">02</div><div><h2>Academic support</h2><p>Find guidance about module enrolment, class timetables, lecturer information and academic enquiries.</p></div><span class="service-symbol">▤</span></article>
  <article class="service-row"><div class="service-index">03</div><div><h2>Student affairs</h2><p>Get assistance with student ID matters, campus facilities and administrative documentation.</p></div><span class="service-symbol">♧</span></article>
</section>
<section class="section-pad hours"><div><span class="eyebrow red">PLAN YOUR VISIT</span><h2>Sample support hours</h2><p class="muted">Please confirm current operating hours with the relevant MSU department.</p></div><div class="table-wrap"><table><thead><tr><th>Department</th><th>Working days</th><th>Sample hours</th></tr></thead><tbody><tr><td>IT Service Desk</td><td>Monday–Friday</td><td>8:30 AM–5:00 PM</td></tr><tr><td>Academic Office</td><td>Monday–Thursday</td><td>9:00 AM–4:30 PM</td></tr><tr><td>Student Affairs</td><td>Monday–Friday</td><td>8:30 AM–4:00 PM</td></tr></tbody></table></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>