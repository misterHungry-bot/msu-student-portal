<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// Show login first to visitors, but keep the Home page available after sign-in.
if (!is_logged_in()) { redirect('login.php'); }
$pageTitle = 'Home';
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">MANAGEMENT &amp; SCIENCE UNIVERSITY</span>
    <h1>Your campus.<br><em>Your journey.</em></h1>
    <p>One convenient place to access student support, manage your account and check your weekly class timetable.</p>
    <div class="hero-actions">
      <a class="btn btn-light" href="timetable.php">View timetable <span>→</span></a>
      <?php if (!is_logged_in()): ?><a class="text-link light-link" href="register.php">Create student account</a><?php endif; ?>
    </div>
  </div>
  <div class="hero-photo"><img src="assets/images/msu-campus.jpg" alt="Management and Science University campus"></div>
  <div class="hero-stamp"><strong>MSU</strong><span>STUDENT<br>PORTAL</span></div>
</section>
<section class="intro-grid section-pad">
  <div><span class="eyebrow red">WELCOME TO MSU</span><h2>Everything you need<br>for campus life.</h2></div>
  <p class="muted">The MSU Student Portal brings useful student services together in a clear, easy-to-use experience. Find support information, manage your student account and keep track of your classes.</p>
</section>
<section class="feature-grid section-pad">
  <a class="feature-card" href="services.php"><span class="feature-number">01</span><span class="feature-icon">✳</span><h3>Student services</h3><p>Explore academic, IT and student administration support.</p><span class="card-arrow">Explore services ↗</span></a>
  <a class="feature-card" href="timetable.php"><span class="feature-number">02</span><span class="feature-icon">▦</span><h3>Class timetable</h3><p>Check your weekly classes, rooms, lecturers and times.</p><span class="card-arrow">View timetable ↗</span></a>
  <a class="feature-card" href="<?= is_logged_in() ? 'timetable.php' : 'login.php' ?>"><span class="feature-number">03</span><span class="feature-icon">◎</span><h3>Student account</h3><p>Sign in to access your student portal experience.</p><span class="card-arrow"><?= is_logged_in() ? 'Go to portal ↗' : 'Sign in ↗' ?></span></a>
</section>
<section class="callout section-pad"><div><span class="eyebrow">STAY ON TRACK</span><h2>Make every class count.</h2><p>Keep your weekly schedule close and plan your campus days with confidence.</p></div><a class="btn btn-red" href="timetable.php">See my timetable <span>→</span></a></section>
<?php include __DIR__ . '/includes/footer.php'; ?>