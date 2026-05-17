<?php
session_start();
require_once "../config/db.php"; // $pdo is PDO instance

// Add new exam
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_exam'])) {
    $exam_name = trim($_POST['exam_name']);
    $class_name = trim($_POST['class_name']);   // New field
    $subject_name = trim($_POST['subject_name']); // New field
    $exam_date = $_POST['exam_date'];

    if (!empty($exam_name) && !empty($exam_date) && !empty($class_name) && !empty($subject_name)) {
        $stmt = $pdo->prepare("INSERT INTO exams (exam_name, class_name, subject_name, exam_date) VALUES (:exam_name, :class_name, :subject_name, :exam_date)");
        if (!$stmt->execute([
            'exam_name' => $exam_name, 
            'class_name' => $class_name, 
            'subject_name' => $subject_name,
            'exam_date' => $exam_date
        ])) {
            die("Error adding exam.");
        }
        header("Location: manage-exams.php"); // Redirect to avoid resubmission
        exit();
    }
}

// Delete exam
if (isset($_GET['delete'])) {
    $exam_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM exams WHERE id = :id");
    $stmt->execute(['id' => $exam_id]);
    header("Location: manage-exams.php");
    exit();
}

// Fetch exams
$stmt = $pdo->query("SELECT * FROM exams ORDER BY exam_date DESC");
$exams = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Exams - Admin Panel</title>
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
                Exam Management
            </h1>
            <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
           Back to Dashboard
            </a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-8">
        <!-- Add Exam Form Section -->
        <div class="bg-white p-6 rounded-2xl shadow-xl mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Add New Exam</h2>
            <form method="POST" action="manage-exams.php" class="space-y-4">
                <input type="hidden" name="add_exam" value="1">
                <div>
                    <label for="exam_name" class="block font-semibold mb-2">Exam Name</label>
                    <input type="text" name="exam_name" id="exam_name" placeholder="e.g., Mid-Term Exam" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200" required>
                </div>
                <div>
                    <label for="class_name" class="block font-semibold mb-2">Class Name</label>
                    <input type="text" name="class_name" id="class_name" placeholder="e.g., 10th Grade" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200" required>
                </div>
                <div>
                    <label for="subject_name" class="block font-semibold mb-2">Subject Name</label>
                    <input type="text" name="subject_name" id="subject_name" placeholder="e.g., Mathematics" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200" required>
                </div>
                <div>
                    <label for="exam_date" class="block font-semibold mb-2">Exam Date</label>
                    <input type="date" name="exam_date" id="exam_date" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200" required>
                </div>
                <div class="flex justify-end">
                    <button type="submit" name="add_exam" class="bg-green-600 text-white font-bold py-3 px-6 rounded-full shadow-lg hover:bg-green-700 transition-colors duration-300 transform hover:scale-105">
                        <i class="fas fa-plus mr-2"></i>Add Exam
                    </button>
                </div>
            </form>
        </div>

        <!-- Exams Table Section -->
        <div class="bg-white p-6 rounded-2xl shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">All Exams</h2>
            <div class="overflow-x-auto">
                <?php if (count($exams) > 0): ?>
                    <table class="min-w-full bg-white rounded-lg overflow-hidden border border-gray-300">
                        <thead class="bg-gray-200 text-gray-700">
                            <tr>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">ID</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Exam Name</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Class</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Subject</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Exam Date</th>
                                <th class="py-3 px-4 text-left font-semibold">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($exams as $row): ?>
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= $row['id']; ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($row['exam_name']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($row['class_name']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($row['subject_name']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= $row['exam_date']; ?></td>
                                    <td class="py-3 px-4 text-sm">
                                        <a href="?delete=<?= $row['id']; ?>" class="bg-red-500 text-white px-3 py-1 rounded-full hover:bg-red-600 transition-colors duration-200 text-xs font-semibold" onclick="return confirm('Are you sure you want to delete this exam?')">
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center text-gray-500 py-4">No exams found.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
