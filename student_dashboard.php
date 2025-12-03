<?php
session_start();
require_once 'functions.php';

// Check if student is logged in
if (!isset($_SESSION['student_logged_in'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];
$student = get_student_by_email($_SESSION['student_email']);
$registrations = get_student_registrations($student_id);
$messages = get_student_messages($student_id);
$unread_count = count(array_filter($messages, function($msg) { return !$msg['read']; }));
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>My Dashboard - College Sports</title>
  <link rel="stylesheet" href="assets/css/site.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
  <header>
    <div class="nav">
      <div class="brand">🏆 KKWIEER SPORTS</div>
      <nav class="nav-links" aria-label="Primary">
        <a href="index.php">Home</a>
        <a href="student_dashboard.php" class="active">Dashboard</a>
        <a href="events_public.php">Events</a>
        <a href="logout.php">Logout</a>
      </nav>
    </div>
  </header>
  
  <main class="container" id="main-content">
    <section class="section reveal" data-animate>
      <h2>Welcome, <?php echo htmlspecialchars($student_name); ?>! 🎓</h2>
      <p class="muted mt-12">Student ID: <strong><?php echo htmlspecialchars($student_id); ?></strong></p>
      
      <div class="grid mt-32">
        <div class="card">
          <h3>📝 Your Profile</h3>
          <p class="mt-12"><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
          <p class="mt-12"><strong>Department:</strong> <?php echo htmlspecialchars($student['department'] ?? 'N/A'); ?></p>
          <p class="mt-12"><strong>Year:</strong> <?php echo htmlspecialchars($student['year'] ?? 'N/A'); ?></p>
          <?php if (!empty($student['phone'])): ?>
          <p class="mt-12"><strong>Phone:</strong> <?php echo htmlspecialchars($student['phone']); ?></p>
          <?php endif; ?>
        </div>

        <div class="card">
          <h3>🏆 Sports Registered</h3>
          <?php if (!empty($student['sports_registered'])): ?>
            <?php foreach ($student['sports_registered'] as $sport): ?>
              <p class="mt-12">✅ <?php echo htmlspecialchars($sport); ?></p>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="mt-12 muted">You haven't registered for any sports yet.</p>
          <?php endif; ?>
          <a href="#register-sports" class="btn mt-16">Register for Sports</a>
        </div>

        <div class="card">
          <h3>📬 Messages <?php if ($unread_count > 0) echo "($unread_count new)"; ?></h3>
          <?php if (!empty($messages)): ?>
            <?php 
            $recent_messages = array_slice(array_reverse($messages), 0, 3);
            foreach ($recent_messages as $msg): 
            ?>
              <div class="mt-12" style="padding: 10px; background: rgba(59, 130, 246, 0.1); border-radius: 8px; border-left: 3px solid #3b82f6;">
                <p><strong><?php echo htmlspecialchars($msg['subject']); ?></strong></p>
                <p class="muted" style="font-size: 0.85rem;"><?php echo date('M d, Y', strtotime($msg['sent_at'])); ?></p>
                <p class="mt-12" style="font-size: 0.9rem;"><?php echo htmlspecialchars(substr($msg['message'], 0, 100)); ?>...</p>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="mt-12 muted">No messages yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section class="section reveal" data-animate id="register-sports">
      <h2>Register for Sports</h2>
      <div class="grid">
        <article class="card">
          <img src="assets/images/football.jpg" alt="Football" />
          <h3 class="mt-12">⚽ Football</h3>
          <?php if (is_registered_for_sport($student_id, 'Football')): ?>
            <p class="mt-12" style="color: #10b981; font-weight: 600;">✅ Already Registered</p>
          <?php else: ?>
            <a href="football.php" class="btn mt-16">Register Now</a>
          <?php endif; ?>
        </article>

        <article class="card">
          <img src="assets/images/basketball.png" alt="Basketball" />
          <h3 class="mt-12">🏀 Basketball</h3>
          <?php if (is_registered_for_sport($student_id, 'Basketball')): ?>
            <p class="mt-12" style="color: #10b981; font-weight: 600;">✅ Already Registered</p>
          <?php else: ?>
            <a href="basketball.php" class="btn mt-16">Register Now</a>
          <?php endif; ?>
        </article>

        <article class="card">
          <img src="assets/images/cricket.png" alt="Cricket" />
          <h3 class="mt-12">🏏 Cricket</h3>
          <?php if (is_registered_for_sport($student_id, 'Cricket')): ?>
            <p class="mt-12" style="color: #10b981; font-weight: 600;">✅ Already Registered</p>
          <?php else: ?>
            <a href="cricket.php" class="btn mt-16">Register Now</a>
          <?php endif; ?>
        </article>

        <article class="card">
          <img src="assets/images/tennis.png" alt="Tennis" />
          <h3 class="mt-12">🎾 Tennis</h3>
          <?php if (is_registered_for_sport($student_id, 'Tennis')): ?>
            <p class="mt-12" style="color: #10b981; font-weight: 600;">✅ Already Registered</p>
          <?php else: ?>
            <a href="tennis.php" class="btn mt-16">Register Now</a>
          <?php endif; ?>
        </article>

        <article class="card">
          <img src="assets/images/swimming.png" alt="Swimming" />
          <h3 class="mt-12">🏊 Swimming</h3>
          <?php if (is_registered_for_sport($student_id, 'Swimming')): ?>
            <p class="mt-12" style="color: #10b981; font-weight: 600;">✅ Already Registered</p>
          <?php else: ?>
            <a href="swimming.php" class="btn mt-16">Register Now</a>
          <?php endif; ?>
        </article>

        <article class="card">
          <img src="assets/images/volleyball.png" alt="Volleyball" />
          <h3 class="mt-12">🏐 Volleyball</h3>
          <?php if (is_registered_for_sport($student_id, 'Volleyball')): ?>
            <p class="mt-12" style="color: #10b981; font-weight: 600;">✅ Already Registered</p>
          <?php else: ?>
            <a href="volleyball.php" class="btn mt-16">Register Now</a>
          <?php endif; ?>
        </article>
      </div>
    </section>

    <section class="section reveal" data-animate>
      <h2>Your Registrations</h2>
      <?php if (!empty($registrations)): ?>
        <div class="grid">
          <?php foreach ($registrations as $reg): ?>
            <div class="card">
              <h3><?php echo htmlspecialchars($reg['sport']); ?></h3>
              <p class="muted mt-12">Registered: <?php echo date('M d, Y', strtotime($reg['registered_at'])); ?></p>
              <p class="mt-12"><strong>Status:</strong> <span style="color: #10b981;">Active</span></p>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="card">
          <p class="muted">You haven't registered for any sports yet. Choose from the sports above!</p>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <footer>
    <p>© 2025 KKWIEER SPORTS • Welcome, <?php echo htmlspecialchars($student_name); ?>!</p>
  </footer>

  <script>
    const revealElements = document.querySelectorAll('[data-animate]');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    
    revealElements.forEach(el => observer.observe(el));
  </script>
</body>
</html>