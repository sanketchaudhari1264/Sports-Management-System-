<?php
session_start();
require_once 'functions.php';

// Redirect if already logged in
if (isset($_SESSION['student_logged_in'])) {
    header("Location: student_dashboard.php");
    exit();
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = clean_input($_POST['email']);
    $password = clean_input($_POST['password']);

    if (empty($email) || empty($password)) {
        $message = '<div class="message error">Please fill in all fields.</div>';
    } else {
        $student = get_student_by_email($email);
        
        if ($student && password_verify($password, $student['password'])) {
            $_SESSION['student_logged_in'] = true;
            $_SESSION['student_id'] = $student['student_id'];
            $_SESSION['student_name'] = $student['fullname'];
            $_SESSION['student_email'] = $student['email'];
            
            $message = '<div class="message success">Login successful! Redirecting...</div>';
            header("refresh:1;url=student_dashboard.php");
        } else {
            $message = '<div class="message error">Invalid email or password.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - College Sports</title>
    <link rel="stylesheet" href="assets/css/site.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .form-container {
            max-width: 450px;
            margin: 120px auto;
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
        .form-group input {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid rgba(59, 130, 246, 0.3);
            background: rgba(15, 23, 42, 0.5);
            color: #f1f5f9;
            font-family: inherit;
            font-size: 1rem;
        }
        .form-group input:focus {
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
        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #94a3b8;
        }
        .register-link a {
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
                <a href="register_new.php">Register</a>
            </nav>
        </div>
    </header>

    <div class="form-container">
        <h2>Student Login</h2>
        
        <?php echo $message; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="email">College Email</label>
                <input type="email" id="email" name="email" required placeholder="your.email@college.edu" autocomplete="email">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Enter your password" autocomplete="current-password">
            </div>
            
            <button type="submit" class="btn-submit">Log In</button>
        </form>
        
        <p class="register-link">
            New student? <a href="register_new.php">Create an account</a>
        </p>
    </div>
</body>
</html>