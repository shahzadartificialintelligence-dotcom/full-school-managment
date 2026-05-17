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

// Fetch classes for dropdown
$classesStmt = $pdo->query("SELECT * FROM classes ORDER BY name ASC");
$classes = $classesStmt->fetchAll();

// Handle filters
$class_id = $_GET['class_id'] ?? '';
$status = $_GET['status'] ?? '';

// Fetch fee records
$query = "SELECT f.*, s.name AS student_name, c.name AS class_name
          FROM fees f
          JOIN students s ON f.student_id = s.id
          JOIN classes c ON s.class_id = c.id
          WHERE 1";

$params = [];

if ($class_id) {
    $query .= " AND s.class_id = ?";
    $params[] = $class_id;
}

if ($status !== '') {
    $query .= " AND f.status = ?";
    $params[] = $status;
}

$query .= " ORDER BY f.due_date DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$fees = $stmt->fetchAll();
?>

<div class="content">
    <h2>Fee Report</h2>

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

        <label for="status">Status:</label>
        <select name="status" id="status">
            <option value="">All</option>
            <option value="Paid" <?= $status === 'Paid' ? 'selected' : ''; ?>>Paid</option>
            <option value="Unpaid" <?= $status === 'Unpaid' ? 'selected' : ''; ?>>Unpaid</option>
        </select>

        <button type="submit">Filter</button>
    </form>

    <?php if (count($fees) > 0): ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Due Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fees as $fee): ?>
                    <tr>
                        <td><?= htmlspecialchars($fee['student_name']); ?></td>
                        <td><?= htmlspecialchars($fee['class_name']); ?></td>
                        <td><?= htmlspecialchars($fee['amount']); ?></td>
                        <td><?= htmlspecialchars($fee['status']); ?></td>
                        <td><?= htmlspecialchars(date('Y-m-d', strtotime($fee['due_date']))); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No fee records found for selected filters.</p>
    <?php endif; ?>
</div>

<?php include('../includes/footer.php'); ?>
