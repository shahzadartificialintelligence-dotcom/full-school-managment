<?php
session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../auth/session_check.php';
require_once __DIR__ . '/../access_control.php';

// Logged-in user's ID from session
$user_id = $_SESSION['user_id'];

// Fetch user info from users table
$stmtUser = $pdo->prepare("SELECT email FROM users WHERE id = ? AND role = 'student' LIMIT 1");
$stmtUser->execute([$user_id]);
$user = $stmtUser->fetch();

if (!$user) {
    session_destroy();
    header("Location: ../auth/login.php");
    exit();
}

$user_email = $user['email'];

// Fetch student info from students table using email
$stmtStudent = $pdo->prepare("SELECT s.*, c.class_name 
                              FROM students s 
                              LEFT JOIN classes c ON s.class_id = c.id 
                              WHERE s.email = ? LIMIT 1");
$stmtStudent->execute([$user_email]);
$student = $stmtStudent->fetch();

if (!$student) {
    session_destroy();
    header("Location: ../auth/login.php");
    exit();
}

// Extract first name for greeting
$student_name = explode(' ', $student['student_name'])[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - School Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100">

<header class="bg-white shadow-md p-6">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <h1 class="text-3xl font-extrabold text-gray-800">
            Welcome, <?= htmlspecialchars($student_name); ?> 👋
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
        
<a href="view-attendance.php?student_id=<?= $student['id']; ?>" 
   class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
    <div class="text-green-500 mb-4">
        <i class="fas fa-calendar-check text-5xl"></i>
    </div>
    <h3 class="text-xl font-semibold text-gray-800">View Attendance</h3>
</a>
      <a href="fee-status.php?student_name=<?= urlencode($student['student_name']); ?>" 
   class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
    <div class="text-purple-600 mb-4">
        <i class="fas fa-money-bill-wave text-5xl"></i>
    </div>
    <h3 class="text-xl font-semibold text-gray-800">View Fees</h3>
</a>
  
       <a href="messages.php?student_name=<?= urlencode($student['student_name']); ?>" 
   class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
    <div class="text-blue-500 mb-4">
        <i class="fas fa-envelope text-5xl"></i>
    </div>
    <h3 class="text-xl font-semibold text-gray-800">Messages</h3>
</a>
        <a href="view-results.php?student_id=<?= $student['id']; ?>" 
   class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
    <div class="text-blue-500 mb-4">
        <i class="fas fa-chart-bar text-5xl"></i>
    </div>
    <h3 class="text-xl font-semibold text-gray-800">View Results</h3>
</a>
        
       <a href="timetable-examdate.php?student_id=<?= $student['id']; ?>" 
   class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
    <div class="text-blue-500 mb-4">
        <i class="fas fa-calendar-alt text-5xl"></i>
    </div>
    <h3 class="text-xl font-semibold text-gray-800">Timetable & Examdate</h3>
</a>
        
    </div>
</main>

<?php include(__DIR__ . '/../includes/footer.php'); ?>
</body>
</html>
