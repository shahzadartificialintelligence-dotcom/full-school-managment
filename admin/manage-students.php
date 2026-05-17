<?php
session_start();
require_once('../config/db.php');

// Fetch classes for dropdown
$classes = $pdo->query("SELECT id, class_name FROM classes")->fetchAll(PDO::FETCH_ASSOC);

// Add student
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_student'])) {
    $stmt = $pdo->prepare("INSERT INTO students (student_name, email, gender, dob, class_id, roll_no, parent_name, address, phone, admission_date) 
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['name'],  
        $_POST['email'],
        $_POST['gender'],
        $_POST['dob'],
        $_POST['class_id'],
        $_POST['roll_no'],
        $_POST['parent_name'],   // ✅ parent name directly entered
        $_POST['address'] ?? '',
        $_POST['phone'],
        $_POST['admission_date']
    ]);
    header("Location: manage-student.php");
    exit();
}

// Delete student
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage-student.php");
    exit();
}

// Fetch students with class info
$stmt = $pdo->query("SELECT s.*, c.class_name 
                      FROM students s 
                      LEFT JOIN classes c ON s.class_id = c.id");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - Admin Panel</title>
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
                Manage Students
            </h1>
            <div class="flex space-x-4">
                <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-8">
        <!-- Add Student Form Section -->
        <div class="bg-white p-6 rounded-2xl shadow-xl mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Add New Student</h2>
            <form method="POST" action="" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <input type="hidden" name="add_student" value="1">
                <div class="col-span-1">
                    <label class="block font-semibold mb-2">Name:</label>
                    <input type="text" name="name" required class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200">
                </div>
                <div class="col-span-1">
                    <label class="block font-semibold mb-2">Email:</label>
                    <input type="email" name="email" required class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200">
                </div>
                <div class="col-span-1">
                    <label class="block font-semibold mb-2">Gender:</label>
                    <select name="gender" required class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
                <div class="col-span-1">
                    <label class="block font-semibold mb-2">Date of Birth:</label>
                    <input type="date" name="dob" required class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200">
                </div>
                <div class="col-span-1">
                    <label class="block font-semibold mb-2">Class:</label>
                    <select name="class_id" required class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200">
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= htmlspecialchars($c['id']) ?>"><?= htmlspecialchars($c['class_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-span-1">
                    <label class="block font-semibold mb-2">Roll No:</label>
                    <input type="text" name="roll_no" required class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200">
                </div>
                <div class="col-span-1">
                    <label class="block font-semibold mb-2">Parent Name:</label>
                    <input type="text" name="parent_name" required class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200">
                </div>
                <div class="col-span-1">
                    <label class="block font-semibold mb-2">Phone:</label>
                    <input type="text" name="phone" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200">
                </div>
                <div class="col-span-1">
                    <label class="block font-semibold mb-2">Admission Date:</label>
                    <input type="date" name="admission_date" required class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200">
                </div>
                <div class="col-span-full flex justify-end">
                    <button type="submit" class="bg-green-600 text-white font-bold py-3 px-6 rounded-full shadow-lg hover:bg-green-700 transition-colors duration-300 transform hover:scale-105">
                        Add Student
                    </button>
                </div>
            </form>
        </div>

        <!-- Student List Section -->
        <div class="bg-white p-6 rounded-2xl shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Student List</h2>
            <div class="overflow-x-auto">
                <?php if (!empty($students)): ?>
                    <table class="min-w-full bg-white rounded-lg overflow-hidden border border-gray-300">
                        <thead class="bg-gray-200 text-gray-700">
                            <tr>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">ID</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Name</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Email</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Gender</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">DOB</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Class</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Roll No</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Parent</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Phone</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Admission Date</th>
                                <th class="py-3 px-4 text-left font-semibold">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($students as $s): ?>
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($s['id']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($s['student_name']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($s['email']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($s['gender']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($s['dob']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($s['class_name']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($s['roll_no']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($s['parent_name']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($s['phone']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($s['admission_date']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800">
                                        <a href="?delete=<?= htmlspecialchars($s['id']) ?>" onclick="return confirm('Are you sure you want to delete this student?')" class="text-red-600 hover:text-red-800 font-semibold transition-colors duration-200">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center text-gray-500 py-4">No students found.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

</body>
</html>
