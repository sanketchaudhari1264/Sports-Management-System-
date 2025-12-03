<?php
session_start();
require_once 'functions.php';

$message = '';
$message_type = '';

// Handle logout
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: admin.php");
    exit();
}

// Handle admin login
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    if (verify_admin($username, $password)) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        $message = 'Login successful! Welcome to KKWIEER SPORTS Admin Panel.';
        $message_type = 'success';
    } else {
        $message = 'Invalid credentials. Please try again.';
        $message_type = 'error';
    }
}

// Check if admin is logged in
$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Handle event management (add/edit/delete)
if ($is_logged_in && $_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['manage_events'])) {
    $events = [];
    
    if (isset($_POST['event_sport']) && is_array($_POST['event_sport'])) {
        foreach ($_POST['event_sport'] as $index => $sport) {
            if (!empty($sport) && !empty($_POST['event_name'][$index]) && !empty($_POST['event_venue'][$index]) && !empty($_POST['event_date'][$index]) && !empty($_POST['event_time'][$index])) {
                $events[] = [
                    'id' => 'EVT_' . uniqid(),
                    'sport' => clean_input($sport),
                    'event_name' => clean_input($_POST['event_name'][$index]),
                    'venue' => clean_input($_POST['event_venue'][$index]),
                    'date' => clean_input($_POST['event_date'][$index]),
                    'time' => clean_input($_POST['event_time'][$index]),
                    'description' => clean_input($_POST['event_description'][$index] ?? ''),
                    'created_at' => date('Y-m-d H:i:s')
                ];
            }
        }
    }
    
    if (write_json_file('events.json', $events)) {
        $message = 'Event schedule updated successfully!';
        $message_type = 'success';
    } else {
        $message = 'Error saving event schedule.';
        $message_type = 'error';
    }
}

// Handle send message to student
if ($is_logged_in && $_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['send_message'])) {
    $student_id = clean_input($_POST['student_id']);
    $subject = clean_input($_POST['message_subject']);
    $message_text = clean_input($_POST['message_text']);
    
    if (add_admin_message($student_id, $subject, $message_text)) {
        $message = 'Message sent successfully to student!';
        $message_type = 'success';
    } else {
        $message = 'Error sending message.';
        $message_type = 'error';
    }
}

// Handle approve/reject registration
if ($is_logged_in && $_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $reg_id = clean_input($_POST['reg_id']);
    $new_status = clean_input($_POST['new_status']);
    
    $registrations = read_json_file('sports_registrations.json');
    foreach ($registrations as &$reg) {
        if ($reg['id'] === $reg_id) {
            $reg['status'] = $new_status;
            $reg['updated_at'] = date('Y-m-d H:i:s');
            break;
        }
    }
    
    if (write_json_file('sports_registrations.json', $registrations)) {
        $message = 'Registration status updated to ' . $new_status . '!';
        $message_type = 'success';
    } else {
        $message = 'Error updating registration status.';
        $message_type = 'error';
    }
}

// Handle delete registration
if ($is_logged_in && $_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_registration'])) {
    $reg_id = clean_input($_POST['reg_id']);
    
    $registrations = read_json_file('sports_registrations.json');
    $registrations = array_filter($registrations, function($reg) use ($reg_id) {
        return $reg['id'] !== $reg_id;
    });
    $registrations = array_values($registrations); // Re-index array
    
    if (write_json_file('sports_registrations.json', $registrations)) {
        $message = 'Registration deleted successfully!';
        $message_type = 'success';
    } else {
        $message = 'Error deleting registration.';
        $message_type = 'error';
    }
}

// Get all data for display
$all_students = $is_logged_in ? get_all_students() : [];
$all_registrations = $is_logged_in ? get_all_registrations() : [];
$all_events = read_json_file('events.json');

// Filter registrations by sport if selected
$selected_sport = $_GET['sport'] ?? 'all';
if ($selected_sport !== 'all' && $is_logged_in) {
    $all_registrations = array_filter($all_registrations, function($reg) use ($selected_sport) {
        return strtolower($reg['sport']) === strtolower($selected_sport);
    });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - KKWIEER SPORTS</title>
    <link rel="stylesheet" href="assets/css/site.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }
        
        .admin-header h1 {
            color: #3b82f6;
            margin: 0 0 10px 0;
            font-size: 2.5rem;
            font-weight: 800;
        }
        
        .admin-header p {
            color: #94a3b8;
            margin: 0;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 25px;
            border-radius: 12px;
            border: 1px solid rgba(59, 130, 246, 0.2);
            text-align: center;
        }
        
        .stat-card h3 {
            font-size: 3rem;
            color: #3b82f6;
            margin: 0 0 10px 0;
            font-weight: 800;
        }
        
        .stat-card p {
            color: #cbd5e1;
            margin: 0;
            font-size: 1.1rem;
        }
        
        .section-card {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(59, 130, 246, 0.3);
        }
        
        .section-header h2 {
            color: #3b82f6;
            margin: 0;
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .data-table th {
            background: rgba(59, 130, 246, 0.1);
            padding: 15px;
            text-align: left;
            color: #3b82f6;
            font-weight: 600;
            border-bottom: 2px solid rgba(59, 130, 246, 0.3);
        }
        
        .data-table td {
            padding: 15px;
            border-bottom: 1px solid rgba(148, 163, 184, 0.1);
            color: #cbd5e1;
        }
        
        .data-table tr:hover {
            background: rgba(59, 130, 246, 0.05);
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .status-active {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
        }
        
        .status-pending {
            background: rgba(251, 146, 60, 0.2);
            color: #fb923c;
        }
        
        .status-rejected {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }
        
        .action-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            margin: 0 5px;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        
        .btn-approve {
            background: #22c55e;
            color: white;
        }
        
        .btn-approve:hover {
            background: #16a34a;
            transform: translateY(-2px);
        }
        
        .btn-reject {
            background: #ef4444;
            color: white;
        }
        
        .btn-reject:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }
        
        .btn-message {
            background: #3b82f6;
            color: white;
        }
        
        .btn-message:hover {
            background: #2563eb;
            transform: translateY(-2px);
        }
        
        .btn-delete {
            background: #8b5cf6;
            color: white;
        }
        
        .btn-delete:hover {
            background: #7c3aed;
            transform: translateY(-2px);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            color: #cbd5e1;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 8px;
            color: white;
            font-family: 'Inter', sans-serif;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .event-row {
            background: rgba(15, 23, 42, 0.4);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            border: 1px solid rgba(148, 163, 184, 0.1);
        }
        
        .event-row-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .btn-add-event {
            background: #22c55e;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 15px;
            transition: all 0.3s;
        }
        
        .btn-add-event:hover {
            background: #16a34a;
            transform: translateY(-2px);
        }
        
        .btn-save-events {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            font-size: 1.1rem;
            margin-top: 20px;
            transition: all 0.3s;
        }
        
        .btn-save-events:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.4);
        }
        
        .message-box {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .message-success {
            background: rgba(34, 197, 94, 0.2);
            border: 1px solid #22c55e;
            color: #22c55e;
        }
        
        .message-error {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid #ef4444;
            color: #ef4444;
        }
        
        .filter-bar {
            display: flex;
            gap: 15px;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .filter-bar select {
            padding: 10px 20px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 8px;
            color: white;
            font-weight: 600;
        }
        
        .login-container {
            max-width: 500px;
            margin: 100px auto;
            padding: 40px;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-radius: 20px;
            border: 2px solid rgba(59, 130, 246, 0.3);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }
        
        .login-container h1 {
            color: #3b82f6;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.5rem;
        }
        
        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.4);
        }
    </style>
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
                <?php if ($is_logged_in): ?>
                    <a href="admin.php" class="active">Admin Panel</a>
                    <a href="?logout=true" class="btn-secondary">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-primary">Student Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <?php if (!$is_logged_in): ?>
        <!-- Login Form -->
        <div class="login-container">
            <h1>🔐 Admin Login</h1>
            
            <?php if ($message): ?>
                <div class="message-box message-<?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required placeholder="Enter admin username">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Enter admin password">
                </div>
                <button type="submit" name="login" class="btn-login">Login to Admin Panel</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px; color: #94a3b8;">
                Default credentials: <strong>admin / 123</strong>
            </p>
        </div>
    <?php else: ?>
        <!-- Admin Dashboard -->
        <div class="admin-container">
            <div class="admin-header">
                <h1>🎯 Admin Dashboard</h1>
                <p>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_user']); ?>! Manage all KKWIEER SPORTS activities here.</p>
            </div>

            <?php if ($message): ?>
                <div class="message-box message-<?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?php echo count($all_students); ?></h3>
                    <p>Total Students</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo count($all_registrations); ?></h3>
                    <p>Total Registrations</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo count($all_events); ?></h3>
                    <p>Scheduled Events</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo count(array_filter($all_registrations, function($r) { return $r['status'] === 'active'; })); ?></h3>
                    <p>Active Registrations</p>
                </div>
            </div>

            <!-- Event Management Section -->
            <div class="section-card">
                <div class="section-header">
                    <h2>📅 Event Schedule Management</h2>
                </div>
                
                <form method="POST" action="" id="eventForm">
                    <input type="hidden" name="manage_events" value="1">
                    <div id="events-container">
                        <?php if (empty($all_events)): ?>
                            <div class="event-row">
                                <div class="event-row-grid">
                                    <div class="form-group">
                                        <label>Sport</label>
                                        <select name="event_sport[]" required>
                                            <option value="">Select Sport</option>
                                            <option value="Football">⚽ Football</option>
                                            <option value="Basketball">🏀 Basketball</option>
                                            <option value="Cricket">🏏 Cricket</option>
                                            <option value="Tennis">🎾 Tennis</option>
                                            <option value="Swimming">🏊 Swimming</option>
                                            <option value="Volleyball">🏐 Volleyball</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Event Name</label>
                                        <input type="text" name="event_name[]" placeholder="e.g., Annual Tournament" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Venue</label>
                                        <input type="text" name="event_venue[]" placeholder="e.g., Main Stadium" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Date</label>
                                        <input type="date" name="event_date[]" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Time</label>
                                        <input type="time" name="event_time[]" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Description (Optional)</label>
                                        <input type="text" name="event_description[]" placeholder="Brief description">
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($all_events as $event): ?>
                                <div class="event-row">
                                    <div class="event-row-grid">
                                        <div class="form-group">
                                            <label>Sport</label>
                                            <select name="event_sport[]" required>
                                                <option value="">Select Sport</option>
                                                <option value="Football" <?php echo $event['sport'] === 'Football' ? 'selected' : ''; ?>>⚽ Football</option>
                                                <option value="Basketball" <?php echo $event['sport'] === 'Basketball' ? 'selected' : ''; ?>>🏀 Basketball</option>
                                                <option value="Cricket" <?php echo $event['sport'] === 'Cricket' ? 'selected' : ''; ?>>🏏 Cricket</option>
                                                <option value="Tennis" <?php echo $event['sport'] === 'Tennis' ? 'selected' : ''; ?>>🎾 Tennis</option>
                                                <option value="Swimming" <?php echo $event['sport'] === 'Swimming' ? 'selected' : ''; ?>>🏊 Swimming</option>
                                                <option value="Volleyball" <?php echo $event['sport'] === 'Volleyball' ? 'selected' : ''; ?>>🏐 Volleyball</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Event Name</label>
                                            <input type="text" name="event_name[]" value="<?php echo htmlspecialchars($event['event_name']); ?>" placeholder="e.g., Annual Tournament" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Venue</label>
                                            <input type="text" name="event_venue[]" value="<?php echo htmlspecialchars($event['venue']); ?>" placeholder="e.g., Main Stadium" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Date</label>
                                            <input type="date" name="event_date[]" value="<?php echo htmlspecialchars($event['date']); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Time</label>
                                            <input type="time" name="event_time[]" value="<?php echo htmlspecialchars($event['time']); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Description (Optional)</label>
                                            <input type="text" name="event_description[]" value="<?php echo htmlspecialchars($event['description'] ?? ''); ?>" placeholder="Brief description">
                                        </div>
                                    </div>
                                    <button type="button" class="action-btn btn-delete remove-event" style="margin-top: 10px;">Remove Event</button>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    
                    <button type="button" class="btn-add-event" id="addEventBtn">+ Add Another Event</button>
                    <button type="submit" class="btn-save-events">💾 Save All Events</button>
                </form>
            </div>

            <!-- All Students Section -->
            <div class="section-card">
                <div class="section-header">
                    <h2>👥 All Registered Students</h2>
                </div>
                
                <?php if (empty($all_students)): ?>
                    <p style="text-align: center; color: #94a3b8; padding: 40px;">No students registered yet.</p>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Year</th>
                                <th>Phone</th>
                                <th>Sports Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_students as $student): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                                    <td><strong><?php echo htmlspecialchars($student['fullname']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                                    <td><?php echo htmlspecialchars($student['department']); ?></td>
                                    <td><?php echo htmlspecialchars($student['year']); ?></td>
                                    <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                    <td>
                                        <?php 
                                        $sports_list = $student['sports_registered'] ?? [];
                                        echo !empty($sports_list) ? implode(', ', $sports_list) : 'None';
                                        ?>
                                    </td>
                                    <td>
                                        <button class="action-btn btn-message" onclick="openMessageModal('<?php echo $student['student_id']; ?>', '<?php echo htmlspecialchars($student['fullname']); ?>')">
                                            📧 Message
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <!-- Sport Registrations Section -->
            <div class="section-card">
                <div class="section-header">
                    <h2>🏅 Sport Registrations</h2>
                </div>
                
                <div class="filter-bar">
                    <label style="color: #cbd5e1; font-weight: 600;">Filter by Sport:</label>
                    <select onchange="window.location.href='admin.php?sport=' + this.value">
                        <option value="all" <?php echo $selected_sport === 'all' ? 'selected' : ''; ?>>All Sports</option>
                        <option value="football" <?php echo $selected_sport === 'football' ? 'selected' : ''; ?>>⚽ Football</option>
                        <option value="basketball" <?php echo $selected_sport === 'basketball' ? 'selected' : ''; ?>>🏀 Basketball</option>
                        <option value="cricket" <?php echo $selected_sport === 'cricket' ? 'selected' : ''; ?>>🏏 Cricket</option>
                        <option value="tennis" <?php echo $selected_sport === 'tennis' ? 'selected' : ''; ?>>🎾 Tennis</option>
                        <option value="swimming" <?php echo $selected_sport === 'swimming' ? 'selected' : ''; ?>>🏊 Swimming</option>
                        <option value="volleyball" <?php echo $selected_sport === 'volleyball' ? 'selected' : ''; ?>>🏐 Volleyball</option>
                    </select>
                </div>
                
                <?php if (empty($all_registrations)): ?>
                    <p style="text-align: center; color: #94a3b8; padding: 40px;">No registrations found.</p>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Registration ID</th>
                                <th>Student ID</th>
                                <th>Sport</th>
                                <th>Registered On</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_registrations as $reg): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($reg['id']); ?></td>
                                    <td><?php echo htmlspecialchars($reg['student_id']); ?></td>
                                    <td><strong><?php echo htmlspecialchars($reg['sport']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($reg['registered_at']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $reg['status']; ?>">
                                            <?php echo strtoupper($reg['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($reg['status'] !== 'active'): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="update_status" value="1">
                                                <input type="hidden" name="reg_id" value="<?php echo $reg['id']; ?>">
                                                <input type="hidden" name="new_status" value="active">
                                                <button type="submit" class="action-btn btn-approve">✓ Approve</button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <?php if ($reg['status'] !== 'rejected'): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="update_status" value="1">
                                                <input type="hidden" name="reg_id" value="<?php echo $reg['id']; ?>">
                                                <input type="hidden" name="new_status" value="rejected">
                                                <button type="submit" class="action-btn btn-reject">✗ Reject</button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this registration?')">
                                            <input type="hidden" name="delete_registration" value="1">
                                            <input type="hidden" name="reg_id" value="<?php echo $reg['id']; ?>">
                                            <button type="submit" class="action-btn btn-delete">🗑️ Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Message Modal -->
    <div id="messageModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 9999; justify-content: center; align-items: center;">
        <div style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); padding: 40px; border-radius: 20px; max-width: 600px; width: 90%; border: 2px solid rgba(59, 130, 246, 0.3);">
            <h2 style="color: #3b82f6; margin-bottom: 20px;">📧 Send Message to Student</h2>
            <form method="POST" action="">
                <input type="hidden" name="send_message" value="1">
                <input type="hidden" name="student_id" id="modal_student_id">
                
                <div class="form-group">
                    <label>Student Name</label>
                    <input type="text" id="modal_student_name" readonly style="background: rgba(15, 23, 42, 0.8);">
                </div>
                
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="message_subject" required placeholder="Enter message subject">
                </div>
                
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message_text" rows="5" required placeholder="Enter your message here..."></textarea>
                </div>
                
                <div style="display: flex; gap: 15px; margin-top: 25px;">
                    <button type="submit" class="action-btn btn-message" style="flex: 1; padding: 15px;">Send Message</button>
                    <button type="button" class="action-btn btn-reject" style="flex: 1; padding: 15px;" onclick="closeMessageModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add new event row
        document.getElementById('addEventBtn').addEventListener('click', function() {
            const container = document.getElementById('events-container');
            const newRow = document.createElement('div');
            newRow.className = 'event-row';
            newRow.innerHTML = `
                <div class="event-row-grid">
                    <div class="form-group">
                        <label>Sport</label>
                        <select name="event_sport[]" required>
                            <option value="">Select Sport</option>
                            <option value="Football">⚽ Football</option>
                            <option value="Basketball">🏀 Basketball</option>
                            <option value="Cricket">🏏 Cricket</option>
                            <option value="Tennis">🎾 Tennis</option>
                            <option value="Swimming">🏊 Swimming</option>
                            <option value="Volleyball">🏐 Volleyball</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Event Name</label>
                        <input type="text" name="event_name[]" placeholder="e.g., Annual Tournament" required>
                    </div>
                    <div class="form-group">
                        <label>Venue</label>
                        <input type="text" name="event_venue[]" placeholder="e.g., Main Stadium" required>
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="event_date[]" required>
                    </div>
                    <div class="form-group">
                        <label>Time</label>
                        <input type="time" name="event_time[]" required>
                    </div>
                    <div class="form-group">
                        <label>Description (Optional)</label>
                        <input type="text" name="event_description[]" placeholder="Brief description">
                    </div>
                </div>
                <button type="button" class="action-btn btn-delete remove-event" style="margin-top: 10px;">Remove Event</button>
            `;
            container.appendChild(newRow);
        });

        // Remove event row
        document.getElementById('events-container').addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-event')) {
                e.target.closest('.event-row').remove();
            }
        });

        // Message modal functions
        function openMessageModal(studentId, studentName) {
            document.getElementById('modal_student_id').value = studentId;
            document.getElementById('modal_student_name').value = studentName;
            document.getElementById('messageModal').style.display = 'flex';
        }

        function closeMessageModal() {
            document.getElementById('messageModal').style.display = 'none';
        }
    </script>

    <footer style="background: #0a0f1e; padding: 40px 0; margin-top: 80px; border-top: 1px solid rgba(255,255,255,0.1);">
        <div class="container text-center">
            <p style="color: #64748b;">&copy; 2025 KKWIEER SPORTS. All rights reserved.</p>
            <p style="color: #475569; margin-top: 10px;">Admin Panel - Manage all sports activities</p>
        </div>
    </footer>
</body>
</html>
