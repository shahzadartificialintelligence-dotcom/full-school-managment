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

// Handle filter
$class_id = $_GET['class_id'] ?? '';
$date = $_GET['date'] ?? date('Y-m-d');

// Fetch attendance records
$query = "SELECT a.*, s.name AS student_name, c.name AS class_name 
          FROM attendance a
          JOIN students s ON a.student_id = s.id
          JOIN classes c ON s.class_id = c.id
          WHERE 1";

$params = [];

if ($class_id) {
    $query .= " AND s.class_id = ?";
    $params[] = $class_id;
}

if ($date) {
    $query .= " AND a.date = ?";
    $params[] = $date;
}

$query .= " ORDER BY a.date DESC, s.name ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$records = $stmt->fetchAll();
?>

<div class="content">
    <h2>Attendance Report</h2>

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

        <label for="date">Date:</label>
        <input type="date" name="date" id="date" value="<?= htmlspecialchars($date); ?>">

        <button type="submit">Filter</button>
    </form>

    <?php if (count($records) > 0): ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Student Name</th>
                    <th>Class</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['date']); ?></td>
                        <td><?= htmlspecialchars($row['student_name']); ?></td>
                        <td><?= htmlspecialchars($row['class_name']); ?></td>
                        <td><?= htmlspecialchars(ucfirst($row['status'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No attendance records found for selected filters.</p>
    <?php endif; ?>
</div>

<?php include('../includes/footer.php'); ?>
