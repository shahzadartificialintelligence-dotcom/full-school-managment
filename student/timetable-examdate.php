<?php
session_start();
require_once('../config/db.php');

// Get student_id from URL parameter
$student_id = $_GET['student_id'] ?? null;

if (!$student_id) {
    echo "<p>Student not found.</p>";
    exit();
}

// Get student's class_id and name from students table
$stmtStudent = $pdo->prepare("SELECT class_id, student_name FROM students WHERE id = ?");
$stmtStudent->execute([$student_id]);
$student = $stmtStudent->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    echo "<p>Student not found.</p>";
    exit();
}

$student_name = $student['student_name'];
$class_id = $student['class_id'];

// Fetch class_name from classes table
$stmtClass = $pdo->prepare("SELECT class_name FROM classes WHERE id = ?");
$stmtClass->execute([$class_id]);
$classRow = $stmtClass->fetch(PDO::FETCH_ASSOC);

if (!$classRow) {
    echo "<p>Class not found.</p>";
    exit();
}

$class_name = $classRow['class_name'];

// Fetch timetable for this class_name including teacher_name
$stmtTimetable = $pdo->prepare("
    SELECT day, start_time, end_time, subject_name, teacher_name
    FROM timetable
    WHERE class_name = ?
    ORDER BY FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'), start_time
");
$stmtTimetable->execute([$class_name]);
$timetable = $stmtTimetable->fetchAll(PDO::FETCH_ASSOC);

// Fetch exams for this class_name
$stmtExams = $pdo->prepare("
    SELECT exam_name, subject_name, exam_date
    FROM exams
    WHERE class_name = ?
    ORDER BY exam_date ASC
");
$stmtExams->execute([$class_name]);
$exams = $stmtExams->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Timetable & Exams - Student Portal</title>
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
                Timetable & Exams
            </h1>
            <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                Back to Dashboard
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-8">
        <!-- Timetable Section -->
        <div class="bg-white p-6 rounded-2xl shadow-xl mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6"><?= htmlspecialchars($student_name); ?>'s Class Timetable</h2>

            <div class="overflow-x-auto">
                <?php if ($timetable): ?>
               <table class="min-w-full bg-white rounded-lg overflow-hidden border border-gray-300">
    <thead class="bg-gray-200 text-gray-700">
        <tr>
            <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Day</th>
            <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Start Time</th>
            <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">End Time</th>
            <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Subject</th>
            <th class="py-3 px-4 text-left font-semibold">Teacher</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-200">
        <?php foreach ($timetable as $row): ?>
            <tr class="hover:bg-gray-50 transition-colors duration-150">
                <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($row['day']); ?></td>
                <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars(date("g:i A", strtotime($row['start_time']))); ?></td>
                <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars(date("g:i A", strtotime($row['end_time']))); ?></td>
                <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($row['subject_name']); ?></td>
                <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($row['teacher_name']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

                <?php else: ?>
                    <p class="text-center text-gray-500 py-4">No timetable available.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Exams Section -->
        <div class="bg-white p-6 rounded-2xl shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Upcoming Exams</h2>

            <div class="overflow-x-auto">
                <?php if ($exams): ?>
                    <table class="min-w-full bg-white rounded-lg overflow-hidden border border-gray-300">
                        <thead class="bg-gray-200 text-gray-700">
                            <tr>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Exam Name</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Subject</th>
                                <th class="py-3 px-4 text-left font-semibold">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($exams as $exam): ?>
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($exam['exam_name']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($exam['subject_name']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars(date("d M Y", strtotime($exam['exam_date']))); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center text-gray-500 py-4">No exams scheduled.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
