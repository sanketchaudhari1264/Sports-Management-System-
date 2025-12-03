<?php
// Initialize a variable to hold messages
$message = '';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 1. GET and SANITIZE FORM DATA ---
    $name = trim(htmlspecialchars($_POST['name']));
    $email = trim(htmlspecialchars($_POST['email']));
    $phone = trim(htmlspecialchars($_POST['phone']));
    $department = trim(htmlspecialchars($_POST['department']));
    $position = trim(htmlspecialchars($_POST['position'])); // 'position' is used for preferred stroke
    $terms_agreed = isset($_POST['terms']) ? 'Yes' : 'No';

    // --- 2. VALIDATE THE DATA ---
    $errors = [];
    if (empty($name) || empty($email) || empty($phone) || empty($department)) {
        $errors[] = "Please fill out all required fields.";
    }
    if ($terms_agreed === 'No') {
        $errors[] = "You must agree to be contacted.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // --- 3. PROCESS IF NO ERRORS ---
    if (empty($errors)) {
        // All good, proceed to save the data to a CSV file
        $filename = 'swimming_registrations.csv';
        $registration_date = date('Y-m-d H:i:s');
        
        // --- ADDED: Generate a unique ID ---
        $unique_id = time() . uniqid(); 

        // --- MODIFIED: Added ID to the data array ---
        $data = [$unique_id, $registration_date, $name, $email, $phone, $department, $position, $terms_agreed];

        // Open the file in "append" mode
        $file_handle = @fopen($filename, 'a');

        if ($file_handle) {
            // Add a header row to the CSV if the file is new/empty
            if (filesize($filename) == 0) {
                // --- MODIFIED: Added ID to the CSV header ---
                fputcsv($file_handle, ['ID', 'RegistrationDate', 'FullName', 'Email', 'Phone', 'Department', 'PreferredStroke', 'AgreedToTerms']);
            }
            // Write the user's data
            fputcsv($file_handle, $data);
            fclose($file_handle);

            // Set the success message
            $message = '<div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg text-center" role="alert">
                            <strong class="font-bold">Registration Successful!</strong>
                            <span class="block sm:inline">Thank you. We will contact you shortly regarding the swimming competition.</span>
                        </div>';
        } else {
            // Set an error message if the file could not be opened
            $message = '<div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg text-center" role="alert">
                            <strong class="font-bold">Error!</strong>
                            <span class="block sm:inline">Could not save your registration. Please check server permissions.</span>
                        </div>';
        }

    } else {
        // Prepare validation error messages to display
        $message = '<div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg" role="alert">
                        <strong class="font-bold">Please correct the following errors:</strong>
                        <ul class="list-disc list-inside mt-2">';
        foreach ($errors as $error) {
            $message .= '<li>' . $error . '</li>';
        }
        $message .= '</ul></div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Swimming Registration</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles for animations and font */
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1f2937, #3b82f6);
            background-size: 400% 400%;
            animation: backgroundShift 15s ease infinite;
        }

        /* Animation for the background gradient */
        @keyframes backgroundShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Animation for the main container to fade in */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Animation for the button hover effect */
        @keyframes buttonPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.03); }
        }

        /* Apply the fade-in animation to the main container */
        .animated-container {
            animation: fadeIn 1s ease-out forwards;
        }

        /* Apply the pulse animation on button hover */
        .submit-button:hover {
            animation: buttonPulse 0.5s ease-in-out forwards;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
    <div class="animated-container bg-white rounded-xl shadow-2xl p-8 md:p-12 w-full max-w-4xl mx-auto">
        
        <?php echo $message; ?>

        <div class="flex flex-col md:flex-row gap-8 lg:gap-12">
            <div class="md:w-1/2">
                <img src="assets/images/swimming.png" alt="A swimmer in a competition pool" class="w-full h-auto object-cover rounded-lg shadow-md mb-6">
                <header class="mb-6 lg:mb-8">
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-2">College Swimming Competition</h1>
                    <p class="text-lg text-gray-600">Find your fast lane to success.</p>
                </header>
                <section class="space-y-6 text-gray-700">
                    <p>College swimming is the ultimate test of an athlete's discipline, power, and endurance. It's an arena to perfect your technique, compete at the highest level, and build lifelong bonds with teammates while representing your university with pride.</p>
                    <p>From the explosive start of a 50-yard freestyle to the strategic pacing of the mile, collegiate swimming challenges athletes both physically and mentally. Programs are built on a foundation of rigorous training, expert coaching, and academic excellence, molding champions in and out of the pool.</p>
                    <p>If you have the drive and dedication to push your limits, this is your chance to shine. The collegiate circuit is a proven training ground for future Olympians and world-class athletes.</p>
                </section>
            </div>
            <div class="md:w-1/2 bg-gray-50 p-6 rounded-lg border border-gray-200">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">Student Registration</h2>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" id="name" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200" required>
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" id="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200" required>
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200" required>
                    </div>
                    <div>
                        <label for="department" class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                        <input type="text" id="department" name="department" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200" required>
                    </div>
                    <div>
                        <label for="position" class="block text-sm font-medium text-gray-700 mb-1">Preferred Stroke/Event</label>
                        <select id="position" name="position" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                            <option value="freestyle">Freestyle</option>
                            <option value="backstroke">Backstroke</option>
                            <option value="breaststroke">Breaststroke</option>
                            <option value="butterfly">Butterfly</option>
                            <option value="individual_medley">Individual Medley</option>
                        </select>
                    </div>
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" id="terms" name="terms" class="h-4 w-4 text-blue-600 rounded focus:ring-blue-500" required>
                        <label for="terms" class="text-sm font-medium text-gray-700">I agree to be contacted about college swimming opportunities.</label>
                    </div>
                    <button type="submit" class="submit-button w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200 shadow-md">
                        Submit Registration
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>