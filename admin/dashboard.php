<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../auth/session_check.php';   // ✅ Must load before role check
require_once __DIR__ . '/../access_control.php';      // ✅ Contains checkRole() function
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - School Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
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
                Welcome, Admin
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
        <h2 class="text-2xl font-bold text-gray-700 mb-6">Dashboard</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <a href="manage-users.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-indigo-600 mb-4">
                    <i class="fas fa-users text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Manage Users</h3>
            </a>
            
            <a href="manage-students.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-purple-600 mb-4">
                    <i class="fas fa-user-graduate text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Manage Students</h3>
            </a>
            
            <a href="manage-teachers.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-blue-500 mb-4">
                    <i class="fas fa-chalkboard-teacher text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Manage Teachers</h3>
            </a>
            
            <a href="manage-classes.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-green-500 mb-4">
                    <i class="fas fa-school text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Manage Classes</h3>
            </a>
             <a href="manage-subjects.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-orange-500 mb-4">
                    <i class="fas fa-book text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Subjects</h3>
            </a>
            
            <a href="manage-attendance.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-yellow-500 mb-4">
                    <i class="fas fa-calendar-check text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Attendance</h3>
            </a>


            <a href="view-results.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-teal-500 mb-4">
                    <i class="fas fa-chart-bar text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">View Results</h3>
            </a>
            
            <a href="manage-exams.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-red-500 mb-4">
                    <i class="fas fa-pen-to-square text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Manage Exams</h3>
            </a>
            
            <a href="manage-library.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-orange-500 mb-4">
                    <i class="fas fa-book text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Manage Library</h3>
            </a>
            
            <a href="manage-hostel.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-gray-600 mb-4">
                    <i class="fas fa-bed text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Manage Hostel</h3>
            </a>
            
            <a href="manage-timetable.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-sky-500 mb-4">
                    <i class="fas fa-calendar-days text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Manage Timetable</h3>
            </a>
            
            <a href="manage-fees.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-fuchsia-500 mb-4">
                    <i class="fas fa-money-bill-wave text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Manage Fees</h3>
            </a>

           <a href="messages.php" class="bg-white rounded-xl shadow-lg p-6 text-center transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="text-teal-500 mb-4">
                    <i class="fas fa-envelope text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">Messages</h3>
            </a>
        </div>
    </main>

</body>
</html>
