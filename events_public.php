<?php
session_start();
require_once 'functions.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['student_logged_in']) || isset($_SESSION['admin_logged_in']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports Events - KKWIEER SPORTS</title>
    <link rel="stylesheet" href="assets/css/site.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h2>🏆 KKWIEER SPORTS</h2>
            </div>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="events_public.php" class="active">Events</a>
                <a href="about.html">About</a>
                <a href="contact.html">Contact</a>
                <?php if ($is_logged_in): ?>
                    <?php if (isset($_SESSION['student_logged_in'])): ?>
                        <a href="student_dashboard.php">Dashboard</a>
                    <?php else: ?>
                        <a href="admin.php">Admin Panel</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn-secondary">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-primary">Login</a>
                    <a href="register.php" class="btn-secondary">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Events Section -->
    <section class="hero-section" style="padding: 80px 0;">
        <div class="container">
            <div class="text-center" style="margin-bottom: 60px;">
                <h1 class="hero-title">Upcoming Sports Events</h1>
                <p class="hero-subtitle">Don't miss out on exciting sports activities and competitions</p>
            </div>

            <?php
            // Read events from JSON file
            $events = read_json_file('events.json');
            
            if (empty($events)): ?>
                <div class="card text-center" style="padding: 60px 20px;">
                    <h3>No Events Scheduled Yet</h3>
                    <p style="color: #94a3b8; margin-top: 10px;">Check back soon for upcoming sports events!</p>
                </div>
            <?php else: ?>
                <div class="sports-grid">
                    <?php foreach ($events as $event): ?>
                        <div class="sport-card">
                            <div class="sport-icon">
                                <?php
                                // Map sport names to icons
                                $icons = [
                                    'Football' => '⚽',
                                    'Basketball' => '🏀',
                                    'Cricket' => '🏏',
                                    'Tennis' => '🎾',
                                    'Swimming' => '🏊',
                                    'Volleyball' => '🏐',
                                    'Badminton' => '🏸',
                                    'Athletics' => '🏃',
                                    'Hockey' => '🏑'
                                ];
                                echo $icons[$event['sport']] ?? '🏆';
                                ?>
                            </div>
                            <h3><?php echo htmlspecialchars($event['sport']); ?></h3>
                            <h4 style="color: #3b82f6; margin: 10px 0;"><?php echo htmlspecialchars($event['event_name']); ?></h4>
                            
                            <div style="text-align: left; margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
                                <p style="margin: 8px 0; color: #94a3b8;">
                                    <strong>📅 Date:</strong> <?php echo htmlspecialchars($event['date']); ?>
                                </p>
                                <p style="margin: 8px 0; color: #94a3b8;">
                                    <strong>🕐 Time:</strong> <?php echo htmlspecialchars($event['time']); ?>
                                </p>
                                <p style="margin: 8px 0; color: #94a3b8;">
                                    <strong>📍 Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?>
                                </p>
                                <?php if (!empty($event['description'])): ?>
                                    <p style="margin: 15px 0 0 0; color: #cbd5e1; font-size: 14px;">
                                        <?php echo htmlspecialchars($event['description']); ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <?php if (!$is_logged_in): ?>
                                <a href="register.php" class="btn-primary" style="margin-top: 20px; display: inline-block;">
                                    Register to Participate
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: #0a0f1e; padding: 40px 0; margin-top: 80px; border-top: 1px solid rgba(255,255,255,0.1);">
        <div class="container text-center">
            <p style="color: #64748b;">&copy; 2025 KKWIEER SPORTS. All rights reserved.</p>
            <p style="color: #475569; margin-top: 10px;">Empowering students through sports excellence</p>
        </div>
    </footer>

    <script>
        // Add scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.sport-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });
    </script>
</body>
</html>
