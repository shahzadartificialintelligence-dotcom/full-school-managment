<?php
session_start();
require_once('../config/db.php');
require_once('../auth/session_check.php'); // if you have session checks
require_once('../access_control.php');

// Get logged-in student info
$user_id = $_SESSION['user_id'];

// Fetch student email from users table
$stmtUser = $pdo->prepare("SELECT email FROM users WHERE id = ? AND role = 'student' LIMIT 1");
$stmtUser->execute([$user_id]);
$user = $stmtUser->fetch();

if (!$user) {
    session_destroy();
    header("Location: ../auth/login.php");
    exit();
}

$user_email = $user['email'];

// Fetch student_name from students table using email
$stmtStudent = $pdo->prepare("SELECT student_name FROM students WHERE email = ? LIMIT 1");
$stmtStudent->execute([$user_email]);
$student = $stmtStudent->fetch();

if (!$student) {
    echo "<p>Student not found.</p>";
    exit();
}

$student_name = $student['student_name'];

// Fetch fee records for this student
$stmt = $pdo->prepare("SELECT * FROM fees WHERE student_name = ? ORDER BY due_date DESC");
$stmt->execute([$student_name]);
$fees = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fee Status - Student Portal</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Inter Font -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Header Section -->
    <header class="bg-white shadow-md p-6">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-3xl font-extrabold text-gray-800">
                Fee Status
            </h1>
            <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
               Back to Dashboard
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-8">
        <div class="bg-white p-6 rounded-2xl shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Fee Payment History for <?= htmlspecialchars($student_name); ?></h2>

            <div class="overflow-x-auto">
                <?php if (count($fees) > 0): ?>
                 <table class="min-w-full bg-white rounded-lg overflow-hidden border border-gray-300">
    <thead class="bg-gray-200 text-gray-700">
        <tr>
            <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Student Name</th>
            <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Class</th>
            <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Amount</th>
            <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Due Date</th>
            <th class="py-3 px-4 text-left font-semibold">Status</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-200">
        <?php foreach ($fees as $fee): ?>
            <tr class="hover:bg-gray-50 transition-colors duration-150">
                <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300">
                    <?= htmlspecialchars($fee['student_name']); ?>
                </td>
                <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300">
                    <?= htmlspecialchars($fee['class_name']); ?>
                </td>
                <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300">
                    <?= htmlspecialchars($fee['amount']); ?>
                </td>
                <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300">
                    <?= htmlspecialchars($fee['due_date']); ?>
                </td>
                <td class="py-3 px-4 text-sm">
                    <?php
                        $status_class = '';
                        $status_text = '';
                        if ($fee['status'] == 'Paid') {
                            $status_class = 'bg-green-500';
                            $status_text = 'Paid';
                        } elseif ($fee['status'] == 'Pending') {
                            $status_class = 'bg-yellow-500';
                            $status_text = 'Pending';
                        } else {
                            $status_class = 'bg-red-500';
                            $status_text = 'Unpaid';
                        }
                    ?>
                    <span class="inline-block px-3 py-1 text-xs font-semibold text-white rounded-full <?= $status_class; ?>">
                        <?= htmlspecialchars($status_text); ?>
                    </span>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

                <?php else: ?>
                    <p class="text-center text-gray-500 py-4">No fee records found.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

</body>
</html>
