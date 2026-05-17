<?php
require_once "../config/db.php"; // $pdo is PDO instance

// Fetch distinct classes and subjects for filter dropdowns
$stmtClasses = $pdo->query("SELECT DISTINCT class_name FROM results ORDER BY class_name ASC");
$classes = $stmtClasses->fetchAll(PDO::FETCH_ASSOC);

$stmtSubjects = $pdo->query("SELECT DISTINCT subject_name FROM results ORDER BY subject_name ASC");
$subjects = $stmtSubjects->fetchAll(PDO::FETCH_ASSOC);

// Handle filters
$where = [];
$params = [];

if (!empty($_GET['class_name'])) {
    $where[] = "r.class_name = :class_name";
    $params['class_name'] = $_GET['class_name'];
}
if (!empty($_GET['subject_name'])) {
    $where[] = "r.subject_name = :subject_name";
    $params['subject_name'] = $_GET['subject_name'];
}

$sql = "SELECT r.id, r.exam_name, r.subject_name, r.class_name, r.marks, s.student_name
        FROM results r
        LEFT JOIN students s ON r.student_id = s.id";

if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY r.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Results - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-white shadow-md p-6">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-3xl font-extrabold text-gray-800">Manage Results</h1>
            <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full shadow-lg">Back to Dashboard</a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-8">
        <!-- Filter Form -->
        <div class="bg-white p-6 rounded-2xl shadow-xl mb-8">
            <form method="GET" action="view-results.php" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="class_name" class="block font-semibold mb-2">Select Class</label>
                    <select name="class_name" id="class_name" class="w-full border rounded-lg p-3">
                        <option value="">-- All Classes --</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?= htmlspecialchars($class['class_name']); ?>" 
                                <?= (isset($_GET['class_name']) && $_GET['class_name'] === $class['class_name']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($class['class_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="subject_name" class="block font-semibold mb-2">Select Subject</label>
                    <select name="subject_name" id="subject_name" class="w-full border rounded-lg p-3">
                        <option value="">-- All Subjects --</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?= htmlspecialchars($subject['subject_name']); ?>"
                                <?= (isset($_GET['subject_name']) && $_GET['subject_name'] === $subject['subject_name']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($subject['subject_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg shadow-lg hover:bg-blue-700">Filter</button>
                </div>
            </form>
        </div>

        <!-- Results Table -->
        <div class="bg-white p-6 rounded-2xl shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Results</h2>
            <div class="overflow-x-auto">
                <?php if (count($results) > 0): ?>
                    <table class="min-w-full bg-white border border-gray-300 rounded-lg overflow-hidden">
                        <thead class="bg-gray-200 text-gray-700">
                            <tr>
                                <th class="py-3 px-4 text-left">ID</th>
                                <th class="py-3 px-4 text-left">Student Name</th>
                                <th class="py-3 px-4 text-left">Exam</th>
                                <th class="py-3 px-4 text-left">Class</th>
                                <th class="py-3 px-4 text-left">Subject</th>
                                <th class="py-3 px-4 text-left">Marks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($results as $row): ?>
                                <tr>
                                    <td class="py-3 px-4"><?= $row['id']; ?></td>
                                    <td class="py-3 px-4"><?= htmlspecialchars($row['student_name']); ?></td>
                                    <td class="py-3 px-4"><?= htmlspecialchars($row['exam_name']); ?></td>
                                    <td class="py-3 px-4"><?= htmlspecialchars($row['class_name']); ?></td>
                                    <td class="py-3 px-4"><?= htmlspecialchars($row['subject_name']); ?></td>
                                    <td class="py-3 px-4"><?= htmlspecialchars($row['marks']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-gray-500 text-center py-4">No results found.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
