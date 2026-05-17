<?php
// teacher/attendance.php
require_once __DIR__ . '/../config/db.php';

// Fetch all classes
$stmtClasses = $pdo->query("SELECT id, class_name FROM classes ORDER BY class_name");
$classes = $stmtClasses->fetchAll(PDO::FETCH_ASSOC);

// Fetch all subjects
$stmtSubjects = $pdo->query("SELECT subject_name FROM subjects ORDER BY subject_name");
$subjects = $stmtSubjects->fetchAll(PDO::FETCH_ASSOC);

$students = [];
$class_id = null;
$subject_name = null;
$success = "";

// Step 1: If class & subject selected → load students
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['class_id'], $_POST['subject_name']) && !isset($_POST['status'])) {
    $class_id = $_POST['class_id'];
    $subject_name = $_POST['subject_name'];

    $stmtStudents = $pdo->prepare("SELECT id, student_name FROM students WHERE class_id = ?");
    $stmtStudents->execute([$class_id]);
    $students = $stmtStudents->fetchAll(PDO::FETCH_ASSOC);
}

// Step 2: Handle attendance submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['status'])) {
    $class_id = $_POST['class_id'];
    $subject_name = $_POST['subject_name'];
    $date = date('Y-m-d');

    foreach ($_POST['status'] as $student_id => $status) {
        $stmtInsert = $pdo->prepare("
            INSERT INTO attendance (student_id, class_id, subject_name, date, status) 
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE status = VALUES(status)
        ");
        $stmtInsert->execute([$student_id, $class_id, $subject_name, $date, $status]);
    }

    $success = "Attendance for <b>" . htmlspecialchars($subject_name) . "</b> marked successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <!-- Header Section -->
    <header class="bg-white shadow-md p-6">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-3xl font-extrabold text-blue-600">
                Manage Attendance
            </h1>
            <a href="dashboard.php" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                Back to Dashboard
            </a>
        </div>
    </header>

    <div class="max-w-6xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow-lg">
        <?php if ($success): ?>
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-6">
                <?= $success ?>
            </div>
        <?php endif; ?>

        <!-- Class & Subject Selection Form -->
        <form method="POST" class="space-y-6">
            <h2 class="text-2xl font-bold text-gray-700">Select Class & Subject</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Class Selection -->
                <div>
                    <label for="class_id" class="block text-sm font-medium text-gray-700 mb-1">Select Class</label>
                    <select name="class_id" id="class_id" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:border-blue-500" required>
                        <option value="">-- Select Class --</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?= $class['id'] ?>" <?= $class_id == $class['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($class['class_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Subject Selection -->
                <div>
                    <label for="subject_name" class="block text-sm font-medium text-gray-700 mb-1">Select Subject</label>
                    <select name="subject_name" id="subject_name" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:border-blue-500" required>
                        <option value="">-- Select Subject --</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?= htmlspecialchars($subject['subject_name']) ?>" <?= $subject_name == $subject['subject_name'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($subject['subject_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg shadow-md transition-all">
                Load Students
            </button>
        </form>
    </div>

    <?php if (!empty($students)): ?>
        <div class="max-w-6xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow-lg">
            <h2 class="text-2xl font-bold text-gray-700 mb-6">Mark Attendance</h2>

            <form method="POST">
                <input type="hidden" name="class_id" value="<?= $class_id ?>">
                <input type="hidden" name="subject_name" value="<?= htmlspecialchars($subject_name) ?>">

                <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Student Name</th>
                            <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">Present</th>
                            <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">Absent</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr class="border-t">
                                <td class="px-4 py-3 text-gray-700"><?= htmlspecialchars($student['student_name']) ?></td>
                                <td class="px-4 py-3 text-center">
                                    <input type="radio" name="status[<?= $student['id'] ?>]" value="present" required>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <input type="radio" name="status[<?= $student['id'] ?>]" value="absent" required>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <button type="submit" class="mt-6 bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-lg shadow-md transition-all">
                    Save Attendance
                </button>
            </form>
        </div>
    <?php endif; ?>
</body>
</html>
