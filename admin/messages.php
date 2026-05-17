<?php
// admin/messages.php
session_start();
require_once __DIR__ . '/../config/db.php'; // adjust path if needed

// If admin clicks "mark as viewed"
if (isset($_GET['view_id'])) {
    $viewId = intval($_GET['view_id']);
    $update = $pdo->prepare("UPDATE messages SET status = 'Viewed' WHERE id = ?");
    $update->execute([$viewId]);
    header("Location: messages.php"); // refresh to avoid resubmission
    exit();
}

try {
    // Fetch all messages
    $stmt = $pdo->query("SELECT id, sender_name, subject, body, sent_at, status FROM messages ORDER BY sent_at DESC");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching messages: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Messages - Admin Panel</title>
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
                Admin Messages
            </h1>
            <div class="flex space-x-4">
                <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-8">
        <!-- Message List Section -->
        <div class="bg-white p-6 rounded-2xl shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Messages</h2>
            <div class="overflow-x-auto">
                <?php if ($messages): ?>
                    <table class="min-w-full bg-white rounded-lg overflow-hidden border border-gray-300">
                        <thead class="bg-gray-200 text-gray-700">
                            <tr>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">ID</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Sender Name</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Subject</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Body</th>
                                <th class="py-3 px-4 text-left font-semibold border-r border-gray-300">Sent At</th>
                                <th class="py-3 px-4 text-left font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($messages as $msg): ?>
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($msg['id']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($msg['sender_name']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($msg['subject']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300 message-body"><?= nl2br(htmlspecialchars($msg['body'])); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800 border-r border-gray-300"><?= htmlspecialchars($msg['sent_at']); ?></td>
                                    <td class="py-3 px-4 text-sm">
                                        <?php if ($msg['status'] === 'Pending'): ?>
                                            <a href="?view_id=<?= $msg['id']; ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-full text-xs font-semibold shadow">Mark as Viewed</a>
                                        <?php else: ?>
                                            <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow">Viewed</span>
                                        <?php endif; ?>
                                    </td>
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
