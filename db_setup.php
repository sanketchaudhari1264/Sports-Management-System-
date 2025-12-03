<?php
/**
 * DATABASE SETUP FILE
 * Creates necessary JSON database files if they don't exist
 * Run this file once to initialize the system
 */

// Database files
$files = [
    'students.json' => [],  // All registered students
    'sports_registrations.json' => [],  // Sport-specific registrations
    'admin_messages.json' => [],  // Messages from admin to students
    'events.json' => []  // Public events
];

$message = '';
$created_files = [];

foreach ($files as $filename => $default_data) {
    if (!file_exists($filename)) {
        if (file_put_contents($filename, json_encode($default_data, JSON_PRETTY_PRINT))) {
            $created_files[] = $filename;
        }
    }
}

if (!empty($created_files)) {
    $message = 'Database files created successfully: ' . implode(', ', $created_files);
} else {
    $message = 'All database files already exist.';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - College Sports System</title>
    <link rel="stylesheet" href="assets/css/site.css">
</head>
<body>
    <div class="container" style="padding-top: 100px;">
        <div class="card text-center">
            <h1>📊 Database Setup</h1>
            <p class="mt-32"><?php echo $message; ?></p>
            <div class="mt-32">
                <a href="index.php" class="btn">Go to Home</a>
            </div>
        </div>
    </div>
</body>
</html>
