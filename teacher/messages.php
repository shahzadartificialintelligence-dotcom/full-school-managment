<?php
session_start();
require_once('../config/db.php');

$teacher_name = $_SESSION['username']; // use teacher's username as sender_name
$message = "";

// Handle sending message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subject'], $_POST['content'])) {
    $subject = trim($_POST['subject']);
    $content = trim($_POST['content']);

    if ($subject && $content) {
        $stmt = $pdo->prepare("INSERT INTO messages (sender_name, subject, body, sent_at, status) 
                                 VALUES (?, ?, ?, NOW(), 'Pending')");
        $stmt->execute([$teacher_name, $subject, $content]);
        $message = "Message sent successfully.";
    } else {
        $message = "Please fill in all fields.";
    }
}

// Fetch messages sent by this teacher
$stmtMessages = $pdo->prepare("SELECT * FROM messages WHERE sender_name = ? ORDER BY sent_at DESC");
$stmtMessages->execute([$teacher_name]);
$sentMessages = $stmtMessages->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Teacher Panel</title>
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
                Messages
            </h1>
            <div class="flex space-x-4">
                <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-8">
        <!-- Message Form Section -->
        <div class="bg-white p-6 rounded-2xl shadow-xl mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Send a Message</h2>
            
            <?php if ($message): ?>
                <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 font-medium">
                    <?= htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-4">
                <div>
                    <label for="subject" class="block font-semibold mb-2">Subject:</label>
                    <input type="text" id="subject" name="subject" placeholder="Enter subject" required class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200">
                </div>
                <div>
                    <label for="content" class="block font-semibold mb-2">Message Content:</label>
                    <textarea id="content" name="content" rows="4" placeholder="Write your message here..." required class="w-full border-2 border-gray-300 rounded-lg p-3 focus:outline-none focus:border-blue-500 transition-colors duration-200"></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 text-white font-bold py-3 px-6 rounded-full shadow-lg hover:bg-blue-700 transition-colors duration-300 transform hover:scale-105">
                        Send Message
                    </button>
                </div>
            </form>
        </div>

        <!-- Sent Messages Section -->
        <div class="bg-white p-6 rounded-2xl shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Sent Messages</h2>
            <?php if ($sentMessages): ?>
                <div class="space-y-4 divide-y divide-gray-200">
                    <?php foreach ($sentMessages as $msg): ?>
                        <div class="pt-4 first:pt-0">
                            <h3 class="text-lg font-bold text-gray-800"><?= htmlspecialchars($msg['subject']); ?></h3>
                            <p class="text-gray-700 mt-1"><?= nl2br(htmlspecialchars($msg['body'])); ?></p>
                            <small class="block text-gray-500 mt-2">Sent at: <?= $msg['sent_at']; ?></small>
                            <span class="inline-block mt-2 px-3 py-1 text-sm font-semibold rounded-full 
                                <?= ($msg['status'] === 'Viewed') ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'; ?>">
                                <?= $msg['status']; ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-center text-gray-500 py-4">No messages sent yet.</p>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>
