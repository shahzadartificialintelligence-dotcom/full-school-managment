<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../auth/session_check.php';
require_once __DIR__ . '/../access_control.php';

// Logged-in user's ID from the session
$user_id = $_SESSION['user_id'];

// Get the user's email from the 'users' table
$stmtUser = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmtUser->execute([$user_id]);
$user = $stmtUser->fetch();

if (!$user) {
    session_destroy();
    header("Location: ../auth/login.php");
    exit();
}

$user_email = $user['email'];

// Get teacher info from the 'teachers' table using their email
$stmtTeacher = $pdo->prepare("SELECT name FROM teachers WHERE email = ?");
$stmtTeacher->execute([$user_email]);
$teacher = $stmtTeacher->fetch();

if (!$teacher) {
    session_destroy();
    header("Location: ../auth/login.php");
    exit();
}

// Extract the first name to personalize the greeting
$teacher_name = explode(' ', $teacher['name'])[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - School Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Custom font for a modern look */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">

    <header class="bg-white shadow-md p-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-3xl font-extrabold text-gray-800">
                Welcome, <?= htmlspecialchars($teacher_name); ?> 👋
            </h1>
            <div class="flex space-x-4">
                <a href="../index.php" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                    <i class="fas fa-home mr-2"></i>Home
                </a>
                <a href="../auth/logout.php" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto p-8">
        <h2 class="text-2xl font-bold text-gray-700 mb-6">Quick Actions</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            
            <a href="attendance.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-green-500 mb-4">
                    <i class="fas fa-calendar-check text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Mark Attendance</h3>
            </a>
            
            <a href="marks-entry.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-purple-600 mb-4">
                    <i class="fas fa-chart-bar text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Add Results</h3>
            </a>
            
            <a href="messages.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-teal-500 mb-4">
                    <i class="fas fa-envelope text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Messages</h3>
            </a>
            
            <a href="timetable.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-blue-500 mb-4">
                    <i class="fas fa-calendar-days text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">View Timetable</h3>
            </a>
            
            
        </div>
    </main>

    <?php include(__DIR__ . '/../includes/footer.php'); ?>
</body>
</html>