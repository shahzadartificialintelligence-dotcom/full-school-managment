<?php
require_once('../config/db.php');

// Fetch students (only id + student_name for dropdown)
$stmt = $pdo->query("SELECT id, student_name FROM students ORDER BY student_name ASC");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

$success = '';
$error = '';

// Handle fee submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_fee'])) {
    $student_id = $_POST['student_id'];
    $class_name = $_POST['class_name'];

    // Verify student exists in given class
    $stmt = $pdo->prepare("
        SELECT s.student_name 
        FROM students s
        INNER JOIN classes c ON s.class_id = c.id
        WHERE s.id = ? AND c.class_name = ?
    ");
    $stmt->execute([$student_id, $class_name]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($student) {
        $student_name = $student['student_name'];
        $amount       = $_POST['amount'];
        $due_date     = $_POST['due_date'];
        $status       = $_POST['status'];

        // Insert into fees table
        $stmt = $pdo->prepare("
            INSERT INTO fees (student_name, class_name, amount, due_date, status)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$student_name, $class_name, $amount, $due_date, $status]);

        $success = "Fee record added successfully!";
    } else {
        $error = "Student not found in this class.";
    }
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $fee_id = $_POST['fee_id'];
    $new_status = $_POST['new_status'];

    $stmt = $pdo->prepare("UPDATE fees SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $fee_id]);

    $success = "Fee status updated successfully!";
}

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_fee'])) {
    $fee_id = $_POST['fee_id'];

    $stmt = $pdo->prepare("DELETE FROM fees WHERE id = ?");
    $stmt->execute([$fee_id]);

    $success = "Fee record deleted successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Fees - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

<header class="bg-white shadow-md p-6">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
        <h1 class="text-3xl font-extrabold text-gray-800">Manage Fees</h1>
        <div class="flex space-x-4">
            <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                Back to Dashboard
            </a>
        </div>
    </div>
</header>

<main class="max-w-6xl mx-auto p-8">
    <?php if (!empty($success)): ?>
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg font-semibold">
            <?= htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg font-semibold">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <!-- Fee Entry Form Section -->
    <div class="bg-white p-6 rounded-2xl shadow-xl mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Add New Fee Record</h2>
        <form method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <input type="hidden" name="add_fee" value="1">
            <div>
                <label for="student_id" class="block font-semibold mb-2">Select Student</label>
                <select name="student_id" id="student_id" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500" required>
                    <option value="">-- Select Student --</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?= htmlspecialchars($student['id']); ?>"><?= htmlspecialchars($student['student_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="class_name" class="block font-semibold mb-2">Class Name</label>
                <input type="text" name="class_name" id="class_name" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500" required>
            </div>
            <div>
                <label for="amount" class="block font-semibold mb-2">Amount</label>
                <input type="number" name="amount" id="amount" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500" required>
            </div>
            <div>
                <label for="due_date" class="block font-semibold mb-2">Due Date</label>
                <input type="date" name="due_date" id="due_date" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500" required>
            </div>
            <div>
                <label for="status" class="block font-semibold mb-2">Status</label>
                <select name="status" id="status" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500" required>
                    <option value="Paid">Paid</option>
                    <option value="Unpaid">Unpaid</option>
                    <option value="Pending">Pending</option>
                </select>
            </div>
            <div class="col-span-full flex justify-end">
                <button type="submit" class="bg-green-600 text-white font-bold py-3 px-6 rounded-full shadow-lg hover:bg-green-700 transition-colors transform hover:scale-105">
                    Add Fee Record
                </button>
            </div>
        </form>
    </div>

    <!-- Fee Records Table Section -->
    <div class="bg-white p-6 rounded-2xl shadow-xl">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Recent Fee Records</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 rounded-lg">
                <thead class="bg-gray-200 text-gray-700">
                    <tr>
                        <th class="py-3 px-4 text-left font-semibold border-r">Student</th>
                        <th class="py-3 px-4 text-left font-semibold border-r">Class</th>
                        <th class="py-3 px-4 text-left font-semibold border-r">Amount</th>
                        <th class="py-3 px-4 text-left font-semibold border-r">Due Date</th>
                        <th class="py-3 px-4 text-left font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php
                    $stmt = $pdo->query("SELECT * FROM fees ORDER BY id DESC LIMIT 10");
                    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if ($records):
                        foreach ($records as $row): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4 text-sm text-gray-800 border-r"><?= htmlspecialchars($row['student_name']); ?></td>
                                <td class="py-3 px-4 text-sm text-gray-800 border-r"><?= htmlspecialchars($row['class_name']); ?></td>
                                <td class="py-3 px-4 text-sm text-gray-800 border-r"><?= htmlspecialchars($row['amount']); ?></td>
                                <td class="py-3 px-4 text-sm text-gray-800 border-r"><?= htmlspecialchars($row['due_date']); ?></td>
                                <td class="py-3 px-4 text-sm">
                                    <form method="POST" class="flex items-center space-x-2">
                                        <input type="hidden" name="fee_id" value="<?= htmlspecialchars($row['id']); ?>">
                                        <select name="new_status" class="border rounded-lg p-2 text-sm">
                                            <option value="Paid" <?= $row['status'] == 'Paid' ? 'selected' : '' ?>>Paid</option>
                                            <option value="Unpaid" <?= $row['status'] == 'Unpaid' ? 'selected' : '' ?>>Unpaid</option>
                                            <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                        </select>
                                        <button type="submit" name="update_status" value="1" class="bg-gray-500 text-white px-3 py-1 rounded-full hover:bg-gray-600 text-xs font-semibold">
                                            Update
                                        </button>
                                        <button type="submit" name="delete_fee" value="1" class="bg-red-600 text-white px-3 py-1 rounded-full hover:bg-red-700 text-xs font-semibold">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-gray-500">No fee records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
