<?php
session_start();
unset($_SESSION['student_logged_in']);
unset($_SESSION['student_id']);
unset($_SESSION['student_name']);
unset($_SESSION['student_email']);
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logged Out - College Sports</title>
    <link rel="stylesheet" href="assets/css/site.css">
    <meta http-equiv="refresh" content="2;url=index.php">
</head>
<body>
    <div class="container" style="padding-top: 150px;">
        <div class="card text-center">
            <h1>✅ Logged Out Successfully</h1>
            <p class="mt-32">You have been logged out. Redirecting to home...</p>
            <div class="mt-32">
                <a href="index.php" class="btn">Go to Home</a>
            </div>
        </div>
    </div>
</body>
</html>