<?php
session_start();
require_once('../config/db.php');
require_once('../includes/header.php');
require_once('../includes/sidebar.php');

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch all classes
$classesStmt = $pdo->query("SELECT * FROM classes ORDER BY name ASC");
$classes = $classesStmt->fetchAll();

// Fetch all exams
$examsStmt = $pdo->query("SELECT * FROM exams ORDER BY title ASC");
$exams = $examsStmt->fetchAll();

// Handle filters
$class_id = $_GET['class_id'] ?? '';
$exam_id = $_GET['exam_id'] ?? '';

// Fetch exam results
$query = "SELECT r.*, s.name AS student_name, c.name AS class_name, e.title AS exam_title
          FROM results r
          JOIN students s ON r.student_id = s.id
          JOIN classes c ON s.class_id = c.id
          JOIN exams e ON r.exam_id = e.id
          WHERE 1";

$params = [];

if ($class_id) {
    $query .= " AND s.class_id = ?";
    $params[] = $class_id;
}

if ($exam_id) {
    $query .= " AND r.exam_id = ?";
    $params[] = $exam_id;
}

$query .= " ORDER BY e.date DESC, s.name ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$results = $stmt->fetchAll();
?>

<div class="content">
    <h2>Exam Results Report</h2>

    <form method="get" class="filter-form" style="margin-bottom: 20px;">
        <label for="class_id">Class:</label>
        <select name="class_id" id="class_id">
            <option value="">All</option>
            <?php foreach ($classes as $class): ?>
                <option value="<?= $class['id']; ?>" <?= $class['id'] == $class_id ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($class['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="exam_id">Exam:</label>
        <select name="exam_id" id="exam_id">
            <option value="">All</option>
            <?php foreach ($exams as $exam): ?>
                <option value="<?= $exam['id']; ?>" <?= $exam['id'] == $exam_id ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($exam['title']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Filter</button>
    </form>

    <?php if (count($results) > 0): ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Exam</th>
                    <th>Marks Obtained</th>
                    <th>Total Marks</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['student_name']); ?></td>
                        <td><?= htmlspecialchars($row['class_name']); ?></td>
                        <td><?= htmlspecialchars($row['exam_title']); ?></td>
                        <td><?= htmlspecialchars($row['marks_obtained']); ?></td>
                        <td><?= htmlspecialchars($row['total_marks']); ?></td>
                        <td><?= htmlspecialchars($row['grade']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No exam results found for selected filters.</p>
    <?php endif; ?>
</div>

<?php include('../includes/footer.php'); ?>
