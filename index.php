<?php
session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>KKWIEER SPORTS - College Sports Registration</title>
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
        <a href="index.php" class="active">Home</a>
        <a href="about.html">About</a>
        <a href="events_public.php">Events</a>
        <?php if (isset($_SESSION['student_logged_in'])): ?>
          <a href="student_dashboard.php">Dashboard</a>
          <a href="logout.php">Logout</a>
        <?php else: ?>
          <a href="login.php">Login</a>
          <a href="register.php">Register</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  
  <main class="container" id="main-content">
    <section class="hero reveal" data-animate aria-labelledby="welcome-heading">
      <div>
        <h1 id="welcome-heading">Welcome to KKWIEER SPORTS</h1>
        <p>New students! Register here to participate in college sports activities. Join your favorite sports, compete with classmates, and build lasting memories.</p>
        <div class="mt-32">
          <?php if (isset($_SESSION['student_logged_in'])): ?>
            <a class="btn" href="student_dashboard.php">
              <span>🏆</span> My Dashboard
            </a>
            <a class="btn outline ml-12" href="events_public.php">
              <span>📅</span> View Events
            </a>
          <?php else: ?>
            <a class="btn" href="register.php">
              <span>📝</span> Register Now
            </a>
            <a class="btn outline ml-12" href="login.php">
              <span>🔐</span> Student Login
            </a>
          <?php endif; ?>
        </div>
      </div>
      <div class="card">
        <h3 class="mb-16">Quick Guide</h3>
        <p class="muted mb-16">📝 <strong>Step 1:</strong> Create your student account</p>
        <p class="muted mb-16">🏀 <strong>Step 2:</strong> Choose your sports</p>
        <p class="muted">🎉 <strong>Step 3:</strong> Start participating!</p>
      </div>
      
      <!-- Admin Login Card -->
      <div class="card" style="background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%); border: 2px solid rgba(255,255,255,0.2);">
        <h3 class="mb-16" style="color: white;">🔐 Admin Access</h3>
        <p class="muted mb-16" style="color: rgba(255,255,255,0.9);">Manage all registrations, events, and student communications</p>
        <a class="btn" href="admin.php" style="background: white; color: #8b5cf6; font-weight: 600;">
          <span>👨‍💼</span> Admin Login
        </a>
      </div>
    </section>

    <section class="section reveal" data-animate aria-labelledby="sports-heading">
      <h2 id="sports-heading">Available Sports</h2>
      <div class="grid">
        <article class="card" tabindex="0">
          <img src="assets/images/football.jpg" alt="Football" />
          <h3 class="mt-12">⚽ Football</h3>
          <p class="mt-12">Join the college football team. Practice sessions and inter-college tournaments.</p>
          <a href="<?php echo isset($_SESSION['student_logged_in']) ? 'football.php' : 'login.php'; ?>" class="btn mt-16">Register</a>
        </article>
        
        <article class="card" tabindex="0">
          <img src="assets/images/basketball.png" alt="Basketball" />
          <h3 class="mt-12">🏀 Basketball</h3>
          <p class="mt-12">Be part of our basketball squad. Training and competitive matches await.</p>
          <a href="<?php echo isset($_SESSION['student_logged_in']) ? 'basketball.php' : 'login.php'; ?>" class="btn mt-16">Register</a>
        </article>
        
        <article class="card" tabindex="0">
          <img src="assets/images/cricket.png" alt="Cricket" />
          <h3 class="mt-12">🏏 Cricket</h3>
          <p class="mt-12">Cricket enthusiasts welcome! Join practice and represent the college.</p>
          <a href="<?php echo isset($_SESSION['student_logged_in']) ? 'cricket.php' : 'login.php'; ?>" class="btn mt-16">Register</a>
        </article>

        <article class="card" tabindex="0">
          <img src="assets/images/tennis.png" alt="Tennis" />
          <h3 class="mt-12">🎾 Tennis</h3>
          <p class="mt-12">Singles and doubles tennis competitions. All skill levels welcome.</p>
          <a href="<?php echo isset($_SESSION['student_logged_in']) ? 'tennis.php' : 'login.php'; ?>" class="btn mt-16">Register</a>
        </article>

        <article class="card" tabindex="0">
          <img src="assets/images/swimming.png" alt="Swimming" />
          <h3 class="mt-12">🏊 Swimming</h3>
          <p class="mt-12">Join swimming team. Practice sessions at college pool facility.</p>
          <a href="<?php echo isset($_SESSION['student_logged_in']) ? 'swimming.php' : 'login.php'; ?>" class="btn mt-16">Register</a>
        </article>

        <article class="card" tabindex="0">
          <img src="assets/images/volleyball.png" alt="Volleyball" />
          <h3 class="mt-12">🏐 Volleyball</h3>
          <p class="mt-12">Team sport for coordination and fun. Inter-department competitions.</p>
          <a href="<?php echo isset($_SESSION['student_logged_in']) ? 'volleyball.php' : 'login.php'; ?>" class="btn mt-16">Register</a>
        </article>
      </div>
    </section>

    <section class="section reveal" data-animate>
      <h2>Why Join College Sports?</h2>
      <div class="grid">
        <div class="card">
          <h3>🎓 For New Students</h3>
          <p class="mt-12">Perfect way to make friends, explore college life, and stay active from day one.</p>
        </div>
        <div class="card">
          <h3>🏆 Competitions</h3>
          <p class="mt-12">Represent your college in inter-college tournaments and win recognition.</p>
        </div>
        <div class="card">
          <h3>💪 Fitness & Fun</h3>
          <p class="mt-12">Stay healthy, reduce stress, and enjoy your college years to the fullest.</p>
        </div>
      </div>
    </section>

    <section class="section reveal" data-animate>
      <div class="card text-center">
        <h2 class="mb-16">Ready to Get Started?</h2>
        <p class="mt-12">Create your account now and register for your favorite sports. It only takes 2 minutes!</p>
        <div class="mt-32">
          <a class="btn" href="register.php">
            <span>🚀</span> Create Student Account
          </a>
        </div>
        <p class="muted mt-32">Already have an account? <a href="login.php" style="color: #3b82f6; font-weight: 600;">Login here</a></p>
      </div>
    </section>
  </main>

  <footer>
    <p>© 2025 KKWIEER SPORTS • Built for Students • <a href="admin.php" style="color: #8b5cf6;">Admin Panel</a></p>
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
