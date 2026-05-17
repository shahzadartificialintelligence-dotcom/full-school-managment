<?php
session_start();
require_once('../config/db.php');

$student_id = (int) ($_GET['student_id'] ?? 0);

if ($student_id <= 0) {
    die("Student not found. Please contact admin.");
}

// Fetch attendance records for the student
$stmt = $pdo->prepare("
    SELECT date, subject_name, status
    FROM attendance
    WHERE student_id = ?
    ORDER BY date DESC
");
$stmt->execute([$student_id]);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Attendance - Student Panel</title>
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
                My Attendance
            </h1>
            <div class="flex space-x-4">
                <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-8">
        <!-- Attendance Table Section -->
        <div class="bg-white p-6 rounded-2xl shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Attendance Records</h2>
            <div class="overflow-x-auto">
                <?php if (!empty($records)): ?>
                    <table class="min-w-full bg-white rounded-lg overflow-hidden border border-gray-300">
                        <thead class="bg-gray-200 text-gray-700">
                            <tr>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Date</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Subject</th>
                                <th class="py-3 px-4 text-left font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($records as $row): ?>
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($row['date']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($row['subject_name']); ?></td>
                                    <td class="py-3 px-4 text-sm">
                                        <?php
                                        if ($row['status'] == 'Present') {
                                            echo '<span class="text-green-600 font-semibold">Present</span>';
                                        } elseif ($row['status'] == 'Absent') {
                                            echo '<span class="text-red-600 font-semibold">Absent</span>';
                                        } else {
                                            echo htmlspecialchars($row['status']);
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center text-gray-500 py-4">No attendance records found.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

</body>
</html>
