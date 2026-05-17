<?php
session_start();
require_once('../config/db.php');
require_once('../auth/session_check.php');
require_once('../access_control.php');

// Get logged-in student info
$user_id = $_SESSION['user_id'];

// Fetch student email from users table
$stmtUser = $pdo->prepare("SELECT email FROM users WHERE id = ? AND role = 'student' LIMIT 1");
$stmtUser->execute([$user_id]);
$user = $stmtUser->fetch();

if (!$user) {
    session_destroy();
    header("Location: ../auth/login.php");
    exit();
}

$user_email = $user['email'];

// Fetch student_name from students table using email
$stmtStudent = $pdo->prepare("SELECT student_name FROM students WHERE email = ? LIMIT 1");
$stmtStudent->execute([$user_email]);
$student = $stmtStudent->fetch();

if (!$student) {
    echo "<p>Student not found.</p>";
    exit();
}

$student_name = $student['student_name'];

// Handle new message submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $subject = trim($_POST['subject']);
    $body = trim($_POST['body']);
    $status = "pending"; // default until admin views

    if ($subject !== '' && $body !== '') {
        $stmt = $pdo->prepare("INSERT INTO messages (sender_name, subject, body, sent_at, status) VALUES (?, ?, ?, NOW(), ?)");
        $stmt->execute([$student_name, $subject, $body, $status]);
    }
}

// Fetch messages for this student
$stmt = $pdo->prepare("SELECT * FROM messages WHERE sender_name = ? ORDER BY sent_at DESC");
$stmt->execute([$student_name]);
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Student Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">

<header class="bg-white shadow-md p-6">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
        <h1 class="text-3xl font-extrabold text-gray-800">
            Messages
        </h1>
        <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
           Back to Dashboard
        </a>
    </div>
</header>

<main class="max-w-4xl mx-auto p-8">
    <div class="bg-white p-6 rounded-2xl shadow-xl">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Messages for <?= htmlspecialchars($student_name); ?></h2>

        <!-- Send New Message Form -->
        <form method="post" style="margin-bottom:20px;">
            <label>Subject:</label><br>
            <input type="text" name="subject" required style="width:100%; padding:8px; margin-bottom:10px;"><br>

            <label>Message:</label><br>
            <textarea name="body" rows="5" required style="width:100%; padding:8px; margin-bottom:10px;"></textarea><br>

            <button type="submit" name="send_message" style="padding:10px 20px; background:#2563eb; color:white; border:none; border-radius:5px;">
                Send
            </button>
        </form>

        <!-- Messages Table -->
        <div class="overflow-x-auto">
            <?php if (count($messages) > 0): ?>
                <table class="min-w-full bg-white rounded-lg overflow-hidden border border-gray-300">
                    <thead class="bg-gray-200 text-gray-700">
                        <tr>
                            <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">ID</th>
                            <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Subject</th>
                            <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Message</th>
                            <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Status</th>
                            <th class="py-3 px-4 text-left font-semibold">Date Sent</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($messages as $message): ?>
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($message['id']); ?></td>
                                <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($message['subject']); ?></td>
                                <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= nl2br(htmlspecialchars($message['body'])); ?></td>
                                <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($message['status']); ?></td>
                                <td class="py-3 px-4 text-sm text-gray-800"><?= htmlspecialchars($message['sent_at']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-center text-gray-500 py-4">No messages found.</p>
            <?php endif; ?>
        </div>
    </div>
</main>

</body>
</html>
