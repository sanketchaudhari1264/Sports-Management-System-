<?php
/**
 * HELPER FUNCTIONS FOR COLLEGE SPORTS SYSTEM
 * Common database operations and utilities
 */

// Read JSON file
function read_json_file($filename) {
    $filepath = 'data/' . $filename;
    if (file_exists($filepath)) {
        $data = file_get_contents($filepath);
        return json_decode($data, true) ?? [];
    }
    return [];
}

// Write JSON file
function write_json_file($filename, $data) {
    $filepath = 'data/' . $filename;
    // Ensure data directory exists
    if (!is_dir('data')) {
        mkdir('data', 0755, true);
    }
    return file_put_contents($filepath, json_encode($data, JSON_PRETTY_PRINT)) !== FALSE;
}

// Get student by email
function get_student_by_email($email) {
    $students = read_json_file('students.json');
    foreach ($students as $student) {
        if ($student['email'] === $email) {
            return $student;
        }
    }
    return null;
}

// Add new student
function add_student($data) {
    $students = read_json_file('students.json');
    
    // Check if email already exists
    if (get_student_by_email($data['email'])) {
        return false;
    }
    
    // Generate unique student ID
    $data['student_id'] = 'STU' . str_pad(count($students) + 1, 5, '0', STR_PAD_LEFT);
    $data['registered_at'] = date('Y-m-d H:i:s');
    $data['sports_registered'] = [];
    
    $students[] = $data;
    return write_json_file('students.json', $students);
}

// Update student
function update_student($email, $data) {
    $students = read_json_file('students.json');
    $updated = false;
    
    foreach ($students as $key => $student) {
        if ($student['email'] === $email) {
            $students[$key] = array_merge($student, $data);
            $updated = true;
            break;
        }
    }
    
    if ($updated) {
        return write_json_file('students.json', $students);
    }
    return false;
}

// Register student for a sport
function register_for_sport($student_id, $sport_name, $sport_data) {
    $registrations = read_json_file('sports_registrations.json');
    
    $registration = [
        'id' => uniqid('REG_'),
        'student_id' => $student_id,
        'sport' => $sport_name,
        'registered_at' => date('Y-m-d H:i:s'),
        'data' => $sport_data,
        'status' => 'active'
    ];
    
    $registrations[] = $registration;
    
    if (write_json_file('sports_registrations.json', $registrations)) {
        // Update student's sports list
        $students = read_json_file('students.json');
        foreach ($students as $key => $student) {
            if ($student['student_id'] === $student_id) {
                if (!in_array($sport_name, $student['sports_registered'])) {
                    $students[$key]['sports_registered'][] = $sport_name;
                }
                break;
            }
        }
        write_json_file('students.json', $students);
        return true;
    }
    return false;
}

// Get all registrations for a student
function get_student_registrations($student_id) {
    $registrations = read_json_file('sports_registrations.json');
    return array_filter($registrations, function($reg) use ($student_id) {
        return $reg['student_id'] === $student_id;
    });
}

// Get all students (for admin)
function get_all_students() {
    return read_json_file('students.json');
}

// Get all registrations (for admin)
function get_all_registrations() {
    return read_json_file('sports_registrations.json');
}

// Get registrations by sport
function get_registrations_by_sport($sport_name) {
    $registrations = read_json_file('sports_registrations.json');
    return array_filter($registrations, function($reg) use ($sport_name) {
        return $reg['sport'] === $sport_name;
    });
}

// Check if student already registered for sport
function is_registered_for_sport($student_id, $sport_name) {
    $registrations = read_json_file('sports_registrations.json');
    foreach ($registrations as $reg) {
        if ($reg['student_id'] === $student_id && $reg['sport'] === $sport_name && $reg['status'] === 'active') {
            return true;
        }
    }
    return false;
}

// Admin message functions
function add_admin_message($student_id, $message, $subject = 'General') {
    $messages = read_json_file('admin_messages.json');
    
    $new_message = [
        'id' => uniqid('MSG_'),
        'student_id' => $student_id,
        'subject' => $subject,
        'message' => $message,
        'sent_at' => date('Y-m-d H:i:s'),
        'read' => false
    ];
    
    $messages[] = $new_message;
    return write_json_file('admin_messages.json', $messages);
}

function get_student_messages($student_id) {
    $messages = read_json_file('admin_messages.json');
    return array_filter($messages, function($msg) use ($student_id) {
        return $msg['student_id'] === $student_id || $msg['student_id'] === 'all';
    });
}

function mark_message_as_read($message_id) {
    $messages = read_json_file('admin_messages.json');
    foreach ($messages as $key => $msg) {
        if ($msg['id'] === $message_id) {
            $messages[$key]['read'] = true;
            break;
        }
    }
    return write_json_file('admin_messages.json', $messages);
}

// Sanitize input
function clean_input($data) {
    return htmlspecialchars(trim($data));
}

// Verify admin credentials
function verify_admin($username, $password) {
    // Admin credentials for KKWIEER SPORTS
    $admin_user = 'admin';
    $admin_pass = '123';
    
    return ($username === $admin_user && $password === $admin_pass);
}
?>