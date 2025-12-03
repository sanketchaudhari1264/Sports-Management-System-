<?php
// --- DATABASE CONFIGURATION ---
$servername = "localhost"; // Usually "localhost"
$username = "root";      // Default username for XAMPP/MAMP
$password = "";          // Default password for XAMPP/MAMP is empty
$dbname = "college_sports"; // The database you created earlier

// --- Initialize a variable to hold messages ---
$message = '';

// --- Check if the form was submitted ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 1. GET and SANITIZE FORM DATA ---
    $name = trim(htmlspecialchars($_POST['name']));
    $email = trim(htmlspecialchars($_POST['email']));
    $phone = trim(htmlspecialchars($_POST['phone']));
    $department = trim(htmlspecialchars($_POST['department']));
    $position = trim(htmlspecialchars($_POST['position']));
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
        // --- Create a database connection ---
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // --- Use a PREPARED STATEMENT to prevent SQL injection ---
        // Updated to insert into the new volleyball_registrations table
        $sql = "INSERT INTO volleyball_registrations (full_name, email, phone, department, preferred_position, agreed_to_terms) VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        // Bind parameters to the placeholders ("s" for string)
        $stmt->bind_param("ssssss", $name, $email, $phone, $department, $position, $terms_agreed);

        // Execute the statement and check for success
        if ($stmt->execute()) {
            // Updated success message for volleyball
            $message = '<div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg text-center" role="alert">
                            <strong class="font-bold">Registration Successful!</strong>
                            <span class="block sm:inline">Thank you. We will contact you shortly regarding the volleyball competition.</span>
                        </div>';
        } else {
            $message = '<div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg text-center" role="alert">
                            <strong class="font-bold">Error!</strong>
                            <span class="block sm:inline">Could not save registration. Please try again later.</span>
                        </div>';
        }

        // Close the statement and connection
        $stmt->close();
        $conn->close();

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
    <title>College Volleyball Registration</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles for animations and font */
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a, #1d4ed8);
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
                <img src="assets/images/volleyball.png" alt="A volleyball on a court" class="w-full h-auto object-cover rounded-lg shadow-md mb-6">
                <header class="mb-6 lg:mb-8">
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-2">College Volleyball Competition</h1>
                    <p class="text-lg text-gray-600">Rise to the occasion, hit your stride.</p>
                </header>

                <section class="space-y-6 text-gray-700">
                    <p>College volleyball is a fast-paced, strategic, and highly rewarding sport. It's an opportunity to showcase your skills, build strong team bonds, and compete at a high level while pursuing your education.</p>
                    <p>The dynamic nature of the game, from powerful spikes and strategic sets to crucial digs, demands a unique combination of athleticism, mental toughness, and communication. Joining a college program means training with top-tier coaches and competing for championship titles.</p>
                    <p>If you have a passion for the game, a relentless work ethic, and the talent to compete, this is your chance to take your career to the next level. Many of the sport's greatest athletes began their journey as college student-athletes, forging the skills and character needed for a successful career.</p>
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
                        <label for="position" class="block text-sm font-medium text-gray-700 mb-1">Preferred Position</label>
                        <select id="position" name="position" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                            <option value="setter">Setter</option>
                            <option value="outside_hitter">Outside Hitter</option>
                            <option value="opposite_hitter">Opposite Hitter</option>
                            <option value="middle_blocker">Middle Blocker</option>
                            <option value="libero">Libero</option>
                            <option value="defensive_specialist">Defensive Specialist</option>
                        </select>
                    </div>
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" id="terms" name="terms" class="h-4 w-4 text-blue-600 rounded focus:ring-blue-500" required>
                        <label for="terms" class="text-sm font-medium text-gray-700">I agree to be contacted about college volleyball opportunities.</label>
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