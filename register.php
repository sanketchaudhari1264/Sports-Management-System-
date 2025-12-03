<?php
session_start();
require_once 'functions.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = clean_input($_POST['fullname']);
    $email = clean_input($_POST['email']);
    $password = clean_input($_POST['password']);
    $confirm_password = clean_input($_POST['confirm_password']);
    $department = clean_input($_POST['department'] ?? '');
    $year = clean_input($_POST['year'] ?? '');
    $phone = clean_input($_POST['phone'] ?? '');

    // Validation
    if (empty($fullname) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = '<div class="message error">Please fill in all required fields.</div>';
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<div class="message error">Invalid email format.</div>';
    } else if (strlen($password) < 6) {
        $message = '<div class="message error">Password must be at least 6 characters long.</div>';
    } else if ($password !== $confirm_password) {
        $message = '<div class="message error">Passwords do not match.</div>';
    } else {
        // Check if email already exists
        if (get_student_by_email($email)) {
            $message = '<div class="message error">Email already registered. Please login instead.</div>';
        } else {
            // Register student
            $student_data = [
                'fullname' => $fullname,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'department' => $department,
                'year' => $year,
                'phone' => $phone
            ];
            
            if (add_student($student_data)) {
                $message = '<div class="message success">Registration successful! Redirecting to login...</div>';
                header("refresh:2;url=login.php");
            } else {
                $message = '<div class="message error">Registration failed. Please try again.</div>';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - College Sports</title>
    <link rel="stylesheet" href="assets/css/site.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .form-container {
            max-width: 500px;
            margin: 80px auto;
            background: rgba(30, 41, 59, 0.9);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(59, 130, 246, 0.3);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        .form-container h2 {
            text-align: center;
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 2rem;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #94a3b8;
            font-weight: 600;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid rgba(59, 130, 246, 0.3);
            background: rgba(15, 23, 42, 0.5);
            color: #f1f5f9;
            font-family: inherit;
            font-size: 1rem;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }
        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            color: white;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(59, 130, 246, 0.4);
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #94a3b8;
        }
        .login-link a {
            color: #3b82f6;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <header>
        <div class="nav">
            <div class="brand">🏆 KKWIEER SPORTS</div>
            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="login.php">Login</a>
            </nav>
        </div>
    </header>

    <div class="form-container">
        <h2>Student Registration</h2>
        
        <?php echo $message; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="fullname">Full Name *</label>
                <input type="text" id="fullname" name="fullname" required placeholder="Enter your full name">
            </div>
            
            <div class="form-group">
                <label for="email">College Email *</label>
                <input type="email" id="email" name="email" required placeholder="your.email@college.edu">
            </div>

            <div class="form-group">
                <label for="department">Department *</label>
                <select id="department" name="department" required>
                    <option value="">Select Department</option>
                    <option value="Computer Science">Computer Science</option>
                    <option value="Information Technology">Information Technology</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Mechanical">Mechanical</option>
                    <option value="Civil">Civil</option>
                    <option value="Electrical">Electrical</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="year">Year *</label>
                <select id="year" name="year" required>
                    <option value="">Select Year</option>
                    <option value="First Year">First Year</option>
                    <option value="Second Year">Second Year</option>
                    <option value="Third Year">Third Year</option>
                    <option value="Fourth Year">Fourth Year</option>
                </select>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="10-digit number">
            </div>
            
            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required placeholder="At least 6 characters">
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm Password *</label>
                <input type="password" id="confirm_password" name="confirm_password" required placeholder="Re-enter password">
            </div>
            
            <button type="submit" class="btn-submit">Create Account</button>
        </form>
        
        <p class="login-link">
            Already have an account? <a href="login.php">Log in here</a>
        </p>
    </div>
</body>
</html>