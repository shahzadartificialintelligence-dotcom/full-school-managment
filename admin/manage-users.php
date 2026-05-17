<?php
session_start();
require_once "../config/db.php"; // Must set $pdo = new PDO(...)

// Access control
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Add new user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    if ($username && $email && $role) {
        // First, verify email exists in corresponding table for student, teacher, parent
        $validEmail = true;
        if ($role === 'student') {
            $stmtCheckEmail = $pdo->prepare("SELECT COUNT(*) FROM students WHERE email = ?");
            $stmtCheckEmail->execute([$email]);
            if ($stmtCheckEmail->fetchColumn() == 0) {
                echo "<script>alert('Email not found in students table. Please add this user in students table first.');</script>";
                $validEmail = false;
            }
        } elseif ($role === 'teacher') {
            $stmtCheckEmail = $pdo->prepare("SELECT COUNT(*) FROM teachers WHERE email = ?");
            $stmtCheckEmail->execute([$email]);
            if ($stmtCheckEmail->fetchColumn() == 0) {
                echo "<script>alert('Email not found in teachers table. Please add this user in teachers table first.');</script>";
                $validEmail = false;
            }
        } 
        // For admin role or any other role no email verification needed

        if ($validEmail) {
            // Check if username exists
            $check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $check->execute([$username]);

            if ($check->fetchColumn() > 0) {
                echo "<script>alert('Username already exists! Please choose another.');</script>";
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
                $stmt->execute([$username, $email, $password, $role]);
                echo "<script>alert('User added successfully!');</script>";
            }
        }
    } else {
        echo "<script>alert('Please fill all required fields.');</script>";
    }
}

  // Delete user
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);

        echo "<script>alert('User deleted successfully!'); window.location.href='manage-users.php';</script>";
        exit();
    } catch (Exception $e) {
        echo "Error deleting user: " . $e->getMessage();
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
}

// Fetch all users
$stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4A90E2;
            --primary-hover: #357ABD;
            --background-light: #F4F7FC;
            --card-background: #FFFFFF;
            --text-dark: #333333;
            --text-muted: #666666;
            --border-color: #E0E6ED;
            --delete-color: #EB5757;
            --delete-hover: #D04646;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background-light);
            color: var(--text-dark);
            margin: 0;
            padding: 0; /* Adjusted to remove body padding and make header full-width */
        }
        
        /* New Header Styles */
        .admin-header {
            background-color: var(--card-background);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .admin-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
        }
        
        .admin-header .nav-links a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 600;
            margin-left: 25px;
            padding: 10px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .admin-header .nav-links a.dashboard-btn {
            background-color: var(--primary-color);
            color: white;
        }
        
        .admin-header .nav-links a.dashboard-btn:hover {
            background-color: var(--primary-hover);
        }
        
        .admin-header .nav-links a.logout-btn {
            background-color: var(--delete-color);
            color: white;
        }
        
        .admin-header .nav-links a.logout-btn:hover {
            background-color: var(--delete-hover);
        }
        
        /* Existing styles below */
        .container {
            max-width: 900px;
            margin: auto;
            padding: 0 20px;
        }

        h2 {
            text-align: center;
            color: var(--text-dark);
            margin-bottom: 30px;
            font-size: 24px;
        }
        
        h3 {
             text-align: center;
             color: var(--primary-color);
        }
        
        .form-container {
            background-color: var(--card-background);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 40px;
        }

        .form-container input,
        .form-container select,
        .form-container button {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            box-sizing: border-box;
        }

        .form-container input:focus,
        .form-container select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(74, 144, 226, 0.2);
        }

        .form-container button {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .form-container button:hover {
            background-color: var(--primary-hover);
        }
        
        .table-container {
            background-color: var(--card-background);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:nth-child(even) {
            background-color: #F8F9FB;
        }

        .delete-btn {
            display: inline-block;
            color: white;
            background-color: var(--delete-color);
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .delete-btn:hover {
            background-color: var(--delete-hover);
        }
        
        .no-users-message {
            text-align: center;
            padding: 30px;
            background-color: var(--card-background);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            color: var(--text-muted);
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>Manage Users</h1>
        <div class="nav-links">
            <a href="dashboard.php" class="dashboard-btn">Back to Dashboard</a>
        </div>
    </header>

<div class="container">
    <h2>Manage Users</h2>

    <div class="form-container">
        <h3>Add New User</h3>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="admin">Admin</option>
                <option value="teacher">Teacher</option>
                <option value="student">Student</option>
            </select>
            <button type="submit" name="add_user">Add User</button>
        </form>
    </div>

    <?php if (count($users) > 0): ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= ucfirst($user['role']) ?></td>
                    <td>
                        <a class="delete-btn" href="?delete=<?= $user['id'] ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <p class="no-users-message">No users found.</p>
    <?php endif; ?>
</div>

</body>
</html>
