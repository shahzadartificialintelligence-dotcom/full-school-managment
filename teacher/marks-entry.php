<?php
session_start();
require_once('../config/db.php');

// Fetch all classes
$stmtClasses = $pdo->query("SELECT id, class_name FROM classes");
$classes = $stmtClasses->fetchAll(PDO::FETCH_ASSOC);

$subjects = [];
$students = [];
$exam_name = '';
$class_id = '';
$subject_id = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $exam_name = trim($_POST['exam_name']);
    $class_id = $_POST['class_id'];
    $subject_id = $_POST['subject_id'];

    // Load subjects for this class
    if ($class_id) {
        $stmt = $pdo->prepare("SELECT id, subject_name FROM subjects WHERE class_id = ?");
        $stmt->execute([$class_id]);
        $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Load students when class and subject selected
    if (isset($_POST['load_students'])) {
        // Load students of the selected class
        $stmtStudents = $pdo->prepare("SELECT id, student_name FROM students WHERE class_id = ?");
        $stmtStudents->execute([$class_id]);
        $students = $stmtStudents->fetchAll(PDO::FETCH_ASSOC);

        // Fetch existing marks if exam and subject selected
        if ($students && $subject_id && $exam_name) {
            $stmt = $pdo->prepare("SELECT subject_name FROM subjects WHERE id = ?");
            $stmt->execute([$subject_id]);
            $subject_name = $stmt->fetchColumn();

            foreach ($students as &$student) {
                $stmtMarks = $pdo->prepare("SELECT marks FROM results WHERE student_id = ? AND exam_name = ? AND subject_name = ?");
                $stmtMarks->execute([$student['id'], $exam_name, $subject_name]);
                $student['marks'] = $stmtMarks->fetchColumn() ?: '';
            }
        }
    }

    // Save marks
    if (isset($_POST['save_marks'])) {
        // Get subject_name
        $stmt = $pdo->prepare("SELECT subject_name FROM subjects WHERE id = ?");
        $stmt->execute([$subject_id]);
        $subject_name = $stmt->fetchColumn();

        // Get class_name
        $stmt = $pdo->prepare("SELECT class_name FROM classes WHERE id = ?");
        $stmt->execute([$class_id]);
        $class_name = $stmt->fetchColumn();

        foreach ($_POST['marks'] as $student_id => $marks) {
            // Get student_name
            $stmt = $pdo->prepare("SELECT student_name FROM students WHERE id = ?");
            $stmt->execute([$student_id]);
            $student_name = $stmt->fetchColumn();

            // Check if record exists
            $stmtCheck = $pdo->prepare("SELECT id FROM results WHERE student_id = ? AND exam_name = ? AND subject_name = ?");
            $stmtCheck->execute([$student_id, $exam_name, $subject_name]);
            $existing = $stmtCheck->fetchColumn();

            if ($existing) {
                $stmtUpdate = $pdo->prepare("UPDATE results SET marks = ?, class_name = ? WHERE id = ?");
                $stmtUpdate->execute([$marks, $class_name, $existing]);
            } else {
                $stmtInsert = $pdo->prepare("INSERT INTO results (student_id, student_name, class_name, subject_name, exam_name, marks) 
                                             VALUES (?, ?, ?, ?, ?, ?)");
                $stmtInsert->execute([$student_id, $student_name, $class_name, $subject_name, $exam_name, $marks]);
            }
        }
        $message = "Marks saved successfully.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Marks Entry - Teacher Panel</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
body { font-family: 'Inter', sans-serif; }
</style>
</head>
<body class="bg-gray-100 min-h-screen">

<header class="bg-white shadow-md p-6">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
        <h1 class="text-3xl font-extrabold text-gray-800">Marks Entry</h1>
        <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full shadow-lg">
            Back to Dashboard
        </a>
    </div>
</header>

<main class="max-w-6xl mx-auto p-8">
<div class="bg-white p-6 rounded-2xl shadow-xl">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Enter Marks</h2>

    <?php if ($message): ?>
    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 font-medium">
        <?= htmlspecialchars($message) ?>
    </div>
    <?php endif; ?>

    <!-- Select Class, Subject & Exam -->
    <form method="POST" class="space-y-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block font-semibold mb-2">Class:</label>
                <select name="class_id" required onchange="this.form.submit()" class="w-full border-2 border-gray-300 rounded-lg p-3">
                    <option value="">-- Select Class --</option>
                    <?php foreach ($classes as $cls): ?>
                        <option value="<?= $cls['id'] ?>" <?= $cls['id']==$class_id?'selected':'' ?>>
                            <?= htmlspecialchars($cls['class_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block font-semibold mb-2">Subject:</label>
                <select name="subject_id" required class="w-full border-2 border-gray-300 rounded-lg p-3">
                    <option value="">-- Select Subject --</option>
                    <?php foreach ($subjects as $sub): ?>
                        <option value="<?= $sub['id'] ?>" <?= $sub['id']==$subject_id?'selected':'' ?>>
                            <?= htmlspecialchars($sub['subject_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block font-semibold mb-2">Exam Name:</label>
                <input type="text" name="exam_name" value="<?= htmlspecialchars($exam_name) ?>" placeholder="e.g., Mid-Term Exam" class="w-full border-2 border-gray-300 rounded-lg p-3" required>
            </div>
        </div>

        <div class="flex justify-end space-x-2">
            <button type="submit" name="load_students" class="bg-blue-600 text-white font-bold py-3 px-6 rounded-full hover:bg-blue-700">Load Students</button>
        </div>
    </form>

    <!-- Students & Marks -->
    <?php if (!empty($students)): ?>
    <form method="POST">
        <input type="hidden" name="exam_name" value="<?= htmlspecialchars($exam_name) ?>">
        <input type="hidden" name="subject_id" value="<?= htmlspecialchars($subject_id) ?>">
        <input type="hidden" name="class_id" value="<?= htmlspecialchars($class_id) ?>">

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg overflow-hidden border border-gray-300 mb-6">
                <thead class="bg-gray-200 text-gray-700">
                    <tr>
                        <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Student Name</th>
                        <th class="py-3 px-4 text-left font-semibold">Marks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($students as $student): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($student['student_name']) ?></td>
                        <td class="py-3 px-4 text-sm text-gray-800">
                            <input type="number" name="marks[<?= $student['id'] ?>]" value="<?= htmlspecialchars($student['marks'] ?? '') ?>" class="border-2 border-gray-300 rounded-lg p-2 w-24 text-center">
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="flex justify-end">
            <button type="submit" name="save_marks" class="bg-green-600 text-white font-bold py-3 px-6 rounded-full hover:bg-green-700">Save Marks</button>
        </div>
    </form>
    <?php endif; ?>

</div>
</main>
</body>
</html>
