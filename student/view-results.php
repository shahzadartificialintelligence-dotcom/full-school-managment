<?php
session_start();
require_once('../config/db.php');

// Get student_id from dashboard link
$student_id = $_GET['student_id'] ?? null;

if (!$student_id) {
    die("No student selected.");
}

// Fetch student info (optional, just for display)
$stmtStudent = $pdo->prepare("SELECT student_name FROM students WHERE id = ? LIMIT 1");
$stmtStudent->execute([$student_id]);
$student = $stmtStudent->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found.");
}

$student_name = $student['student_name'];

// Fetch results for this student
$stmt = $pdo->prepare("SELECT r.exam_name, r.subject_name, r.class_name, r.marks
                       FROM results r
                       WHERE r.student_id = ?
                       ORDER BY r.id DESC");
$stmt->execute([$student_id]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results - Student Portal</title>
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
                Exam Results
            </h1>
            <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                Back to Dashboard
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-8">
        <div class="bg-white p-6 rounded-2xl shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Exam Results for <?= htmlspecialchars($student_name); ?></h2>

            <div class="overflow-x-auto">
                <?php if (count($results) > 0): ?>
                    <table class="min-w-full bg-white rounded-lg overflow-hidden border border-gray-300">
                        <thead class="bg-gray-200 text-gray-700">
                            <tr>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Exam Name</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Subject</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Class</th>
                                <th class="py-3 px-4 text-left font-semibold">Marks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($results as $res): ?>
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($res['exam_name']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($res['subject_name']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($res['class_name']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($res['marks']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center text-gray-500 py-4">No results found.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
