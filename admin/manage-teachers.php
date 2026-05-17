<?php
session_start();

// Include database connection
require_once(__DIR__ . '/../config/db.php');

// If db.php uses $pdo instead of $conn
if (!isset($conn) && isset($pdo)) {
    $conn = $pdo;
}

// Handle Add Teacher
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_teacher'])) {
    $name          = trim($_POST['name']);
    $email         = trim($_POST['email']);
    $gender        = $_POST['gender'];
    $phone         = trim($_POST['phone']);
    $address       = trim($_POST['address']);
    $qualification = trim($_POST['qualification']);

    if ($name && $gender && $email) {
        try {
            // Check if email already exists
            $stmt = $conn->prepare("SELECT id FROM teachers WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            if ($stmt->fetch()) {
                // Email already exists
                $error_message = "A teacher with this email already exists.";
            } else {
                // Insert new teacher
                $stmt = $conn->prepare("INSERT INTO teachers (name, email, gender, phone, address, qualification) VALUES (:name, :email, :gender, :phone, :address, :qualification)");
                $stmt->execute([
                    ':name'         => $name,
                    ':email'        => $email,
                    ':gender'       => $gender,
                    ':phone'        => $phone,
                    ':address'      => $address,
                    ':qualification'=> $qualification
                ]);
                $success_message = "Teacher added successfully.";
            }
        } catch (Exception $e) {
            $error_message = "Error adding teacher: " . $e->getMessage();
            error_log("Add teacher error: " . $e->getMessage());
        }
    } else {
        $error_message = "Please fill in all required fields (Name, Email, Gender).";
    }
}

// Handle Delete Teacher
if (isset($_GET['delete'])) {
    $teacher_id = (int)$_GET['delete'];
    if ($teacher_id > 0) {
        try {
            $stmt = $conn->prepare("DELETE FROM teachers WHERE id = :id");
            if ($stmt->execute([':id' => $teacher_id])) {
                $success_message = "Teacher deleted successfully.";
            } else {
                $error_message = "Failed to delete teacher.";
            }
        } catch (Exception $e) {
            $error_message = "Error deleting teacher: " . $e->getMessage();
        }
    }
}

// Fetch teachers
try {
    $stmt = $conn->prepare("SELECT * FROM teachers ORDER BY id DESC");
    $stmt->execute();
    $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Teachers - Admin</title>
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
                Manage Teachers
            </h1>
            <div class="flex space-x-4">
                <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-8">
        <?php if (!empty($success_message)): ?>
            <div class="bg-green-100 text-green-800 border border-green-200 p-4 rounded-lg mb-6 shadow-sm" role="alert">
                <p><?= htmlspecialchars($success_message) ?></p>
            </div>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <div class="bg-red-100 text-red-800 border border-red-200 p-4 rounded-lg mb-6 shadow-sm" role="alert">
                <p><?= htmlspecialchars($error_message) ?></p>
            </div>
        <?php endif; ?>

        <!-- Add New Teacher Section -->
        <div class="bg-white p-6 rounded-2xl shadow-xl mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Add New Teacher</h2>
            <form method="POST" class="space-y-4">
                <div class="grid md:grid-cols-4 gap-4">
                    <input type="text" name="name" placeholder="Full Name" required class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200" />
                    <input type="email" name="email" placeholder="Email" required class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200" />
                    <select name="gender" required class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200">
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                    <input type="text" name="phone" placeholder="Phone" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200" />
                </div>
                <div class="grid md:grid-cols-2 gap-4">
                    <input type="text" name="address" placeholder="Address" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200" />
                    <input type="text" name="qualification" placeholder="Qualification" class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200" />
                </div>
                <div class="flex justify-end">
                    <button type="submit" name="add_teacher" class="bg-blue-600 text-white font-bold py-3 px-6 rounded-full shadow-lg hover:bg-blue-700 transition-colors duration-300 transform hover:scale-105">
                        Add Teacher
                    </button>
                </div>
            </form>
        </div>

        <!-- Teacher List Section -->
        <div class="bg-white p-6 rounded-2xl shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Teacher List</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white rounded-lg overflow-hidden">
                    <thead class="bg-gray-200 text-gray-700">
                        <tr>
                            <th class="py-3 px-4 text-left font-semibold">ID</th>
                            <th class="py-3 px-4 text-left font-semibold">Full Name</th>
                            <th class="py-3 px-4 text-left font-semibold">Email</th>
                            <th class="py-3 px-4 text-left font-semibold">Gender</th>
                            <th class="py-3 px-4 text-left font-semibold">Phone</th>
                            <th class="py-3 px-4 text-left font-semibold">Address</th>
                            <th class="py-3 px-4 text-left font-semibold">Qualification</th>
                            <th class="py-3 px-4 text-left font-semibold">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (!empty($teachers)): ?>
                            <?php foreach ($teachers as $teacher): ?>
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($teacher['id']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($teacher['name']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($teacher['email']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($teacher['gender']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($teacher['phone']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($teacher['address']) ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($teacher['qualification']) ?></td>
                                    <td class="py-3 px-4">
                                        <a href="?delete=<?= $teacher['id'] ?>" onclick="return confirm('Are you sure you want to delete this teacher?')" class="bg-red-600 text-white font-semibold text-xs py-2 px-4 rounded-full hover:bg-red-700 transition-colors duration-300">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="py-4 px-4 text-center text-gray-500">No teachers found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
