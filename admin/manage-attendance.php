<?php
session_start();
require_once "../config/db.php"; // $pdo instance

// Fetch classes from DB for dropdown
$stmt = $pdo->query("SELECT * FROM classes");
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// If class selected, fetch related subjects
$subjects = [];
if (!empty($_POST['class_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM subjects WHERE class_id = :class_id");
    $stmt->execute([':class_id' => $_POST['class_id']]);
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Handle attendance search (without date filter)
$attendanceData = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['class_id']) && !empty($_POST['subject_name'])) {
    $class_id = $_POST['class_id'];
    $subject_name = $_POST['subject_name'];

    $query = "SELECT a.*, s.student_name, s.roll_no, c.class_name
              FROM attendance a
              JOIN students s ON a.student_id = s.id
              JOIN classes c ON a.class_id = c.id
              WHERE a.class_id = :class_id AND a.subject_name = :subject_name
              ORDER BY s.student_name ASC";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        ':class_id' => $class_id,
        ':subject_name' => $subject_name
    ]);
    $attendanceData = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Attendance - Admin Panel</title>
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
                Manage Attendance
            </h1>
            <div class="flex space-x-4">
                <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-8">
        <!-- Attendance Search Form -->
        <div class="bg-white p-6 rounded-2xl shadow-xl mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">View Attendance</h2>
            <form method="POST" action="" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <!-- Class Dropdown -->
                <div class="flex flex-col">
                    <label for="class_id" class="text-sm font-medium text-gray-700 mb-1">Select Class</label>
                    <select name="class_id" required onchange="this.form.submit()" 
                        class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200">
                        <option value="">-- Select Class --</option>
                        <?php foreach ($classes as $class) { ?>
                            <option value="<?= $class['id']; ?>" <?= (isset($_POST['class_id']) && $_POST['class_id'] == $class['id']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($class['class_name']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Subject Dropdown -->
                <div class="flex flex-col">
                    <label for="subject_name" class="text-sm font-medium text-gray-700 mb-1">Select Subject</label>
                    <select name="subject_name" required 
                        class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200">
                        <option value="">-- Select Subject --</option>
                        <?php foreach ($subjects as $subject) { ?>
                            <option value="<?= htmlspecialchars($subject['subject_name']); ?>" <?= (isset($_POST['subject_name']) && $_POST['subject_name'] == $subject['subject_name']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($subject['subject_name']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>


                <!-- Submit Button -->
                <div>
                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 px-6 rounded-full shadow-lg hover:bg-blue-700 transition-colors duration-300 transform hover:scale-105">
                        View Attendance
                    </button>
                </div>
            </form>
        </div>

        <!-- Attendance Table -->
        <div class="bg-white p-6 rounded-2xl shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Attendance Record</h2>
            <div class="overflow-x-auto">
                <?php if (!empty($attendanceData)) { ?>
                    <table class="min-w-full bg-white rounded-lg overflow-hidden">
                        <thead class="bg-gray-200 text-gray-700">
                            <tr>
                                <th class="py-3 px-4 text-left font-semibold">Student Name</th>
                                <th class="py-3 px-4 text-left font-semibold">Roll No</th>
                                <th class="py-3 px-4 text-left font-semibold">Class</th>
                                <th class="py-3 px-4 text-left font-semibold">Subject</th>
                                <th class="py-3 px-4 text-left font-semibold">Status</th>
                                <th class="py-3 px-4 text-left font-semibold">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($attendanceData as $att) { ?>
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($att['student_name']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($att['roll_no']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($att['class_name']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($att['subject_name']); ?></td>
                                    <td class="py-3 px-4 text-sm font-semibold 
                                        <?= ($att['status'] === 'present') ? 'text-green-600' : 'text-red-600'; ?>">
                                        <?= ucfirst(htmlspecialchars($att['status'])); ?>
                                    </td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($att['date']); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } elseif ($_SERVER['REQUEST_METHOD'] == 'POST') { ?>
                    <p class="text-center text-gray-500 py-4">No attendance found for the selected class, subject and date.</p>
                <?php } else { ?>
                    <p class="text-center text-gray-500 py-4">Select a class, subject and date to view attendance records.</p>
                <?php } ?>
            </div>
        </div>
    </main>
</body>
</html>
