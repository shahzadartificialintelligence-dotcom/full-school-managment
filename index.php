<?php
session_start();
$loggedInRole = $_SESSION['role'] ?? null; // null if not logged in
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced School Management System</title>
    <!-- Tailwind CSS CDN for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
        .disabled-link {
            pointer-events: none;
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <!-- Main Card Container -->
    <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-sm w-full transform transition-all duration-300 hover:scale-105">
        <div class="text-center">
            <!-- Title and Description -->
            <h2 class="text-3xl font-extrabold text-gray-800 mb-2 leading-tight">
                Welcome to <br> Advanced School Management System
            </h2>
            <p class="text-gray-500 mb-8">Please select your role to login</p>

            <!-- Role Login Buttons -->
            <div class="space-y-4">
                <!-- Admin Login Button -->
                <a href="auth/login.php?role=admin"
                   class="flex items-center justify-center w-full px-6 py-3 bg-purple-600 text-white rounded-full font-bold shadow-lg hover:bg-purple-700 transition-all duration-300 transform hover:scale-105 
                   <?php echo ($loggedInRole && $loggedInRole !== 'admin') ? 'disabled-link' : ''; ?>">
                    <i class="fas fa-user-shield mr-3"></i> Admin Login
                </a>

                <!-- Teacher Login Button -->
                <a href="auth/login.php?role=teacher"
                   class="flex items-center justify-center w-full px-6 py-3 bg-blue-500 text-white rounded-full font-bold shadow-lg hover:bg-blue-600 transition-all duration-300 transform hover:scale-105 
                   <?php echo ($loggedInRole && $loggedInRole !== 'teacher') ? 'disabled-link' : ''; ?>">
                    <i class="fas fa-chalkboard-teacher mr-3"></i> Teacher Login
                </a>

                <!-- Student Login Button -->
                <a href="auth/login.php?role=student"
                   class="flex items-center justify-center w-full px-6 py-3 bg-green-500 text-white rounded-full font-bold shadow-lg hover:bg-green-600 transition-all duration-300 transform hover:scale-105 
                   <?php echo ($loggedInRole && $loggedInRole !== 'student') ? 'disabled-link' : ''; ?>">
                    <i class="fas fa-user-graduate mr-3"></i> Student Login
                </a>

            </div>

            <?php if ($loggedInRole): ?>
                <p class="mt-6 text-sm text-gray-500">
                    Logged in as <strong><?php echo htmlspecialchars(ucfirst($loggedInRole)); ?></strong> |
                    <a href="auth/logout.php" class="text-red-500 hover:underline">Logout</a>
                </p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
