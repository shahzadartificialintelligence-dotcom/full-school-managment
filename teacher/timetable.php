<?php
session_start();
require_once('../config/db.php');

// Resolve the teacher's display name for timetable.teacher_name
$teacher_name = $_SESSION['username'] ?? ($_SESSION['username'] ?? null);

if (!$teacher_name && isset($_SESSION['email'])) {
    // Try to fetch name from teachers table using email
    try {
        $stmtName = $pdo->prepare("SELECT name FROM teachers WHERE email = ?");
        $stmtName->execute([$_SESSION['email']]);
        $teacher_name = $stmtName->fetchColumn() ?: null;
    } catch (PDOException $e) {
        // If the table/column names differ, adjust this query accordingly
        $teacher_name = null;
    }
}

// If still not found, stop early with a clear message
if (!$teacher_name) {
    die("Error: Unable to determine teacher name from session. Please log in again.");
}

// Fetch timetable entries for this teacher
$stmt = $pdo->prepare("
    SELECT day, start_time, end_time, class_name, subject_name
    FROM timetable
    WHERE teacher_name = ?
    ORDER BY FIELD(day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), start_time ASC
");
$stmt->execute([$teacher_name]);
$timetable = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Timetable - Teacher Panel</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Inter Font -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Header Section -->
    <header class="bg-white shadow-md p-6">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-3xl font-extrabold text-gray-800">
                My Timetable
            </h1>
            <div class="flex space-x-4">
                <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-8">
        <!-- Timetable Section -->
        <div class="bg-white p-6 rounded-2xl shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Class Schedule</h2>
            <div class="overflow-x-auto">
                <?php if (count($timetable) > 0): ?>
                    <table class="min-w-full bg-white rounded-lg overflow-hidden border border-gray-300">
                        <thead class="bg-gray-200 text-gray-700">
                            <tr>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Day</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Start Time</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">End Time</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Class</th>
                                <th class="py-3 px-4 text-left font-semibold">Subject</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($timetable as $entry): ?>
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($entry['day']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($entry['start_time']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($entry['end_time']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($entry['class_name']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($entry['subject_name']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center text-gray-500 py-4">No timetable available.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

</body>
</html>
