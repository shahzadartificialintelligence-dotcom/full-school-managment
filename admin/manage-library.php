<?php
session_start();
require_once "../config/db.php"; // $pdo should be PDO instance here

// Handle Add Book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_book'])) {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $published_year = trim($_POST['published_year']);
    $isbn = trim($_POST['isbn']);
    $available = isset($_POST['available']) ? 1 : 0;

    // Validate published_year is 4-digit number if needed
    if ($title && $author && preg_match('/^\d{4}$/', $published_year)) {
        $stmt = $pdo->prepare("INSERT INTO library_books (title, author, published_year, isbn, available, created_at) VALUES (:title, :author, :published_year, :isbn, :available, :created_at)");
        $stmt->execute([
            ':title' => $title,
            ':author' => $author,
            ':published_year' => $published_year,
            ':isbn' => $isbn,
            ':available' => $available,
            ':created_at' => date('Y-m-d H:i:s'),
        ]);
        $_SESSION['success'] = "Book added successfully.";
        header("Location: manage-library.php");
        exit();
    } else {
        $_SESSION['error'] = "Please fill all required fields correctly (Published Year: 4 digits).";
    }
}

// Handle Delete Book
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM library_books WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $_SESSION['success'] = "Book deleted successfully.";
        header("Location: manage-library.php");
        exit();
    }
}

// Fetch all books
$stmt = $pdo->query("SELECT * FROM library_books ORDER BY id DESC");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Library - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #3B82F6; /* A professional blue */
            --primary-hover: #2563EB;
            --background-light: #f3f4f6;
            --card-background: #ffffff;
            --text-dark: #1f2937;
            --text-muted: #6b7280;
            --border-color: #e5e7eb;
            --delete-color: #ef4444;
            --delete-hover: #dc2626;
            --success-bg: #dbeafe;
            --success-text: #1e40af;
            --error-bg: #fee2e2;
            --error-text: #991b1b;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background-light);
            color: var(--text-dark);
            margin: 0;
            padding: 0;
        }

        /* Header Styles */
        .admin-header {
            background-color: var(--card-background);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            padding: 1.5rem 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
        }

        .admin-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
        }

        .admin-header .nav-link {
            text-decoration: none;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 9999px;
            background-color: var(--primary-color);
            color: var(--card-background);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .admin-header .nav-link:hover {
            background-color: var(--primary-hover);
        }

        /* Main Content Container */
        .container {
            max-width: 1200px;
            margin: auto;
            padding: 0 1.5rem;
        }
        
        h2 {
            text-align: center;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 2rem;
        }

        /* Form Card */
        .form-card {
            background-color: var(--card-background);
            padding: 2rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 2.5rem;
        }
        
        .form-card h3 {
            text-align: center;
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }

        .form-card .form-group {
            margin-bottom: 1.5rem;
        }

        .form-card input[type="text"],
        .form-card input[type="number"] {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            transition: border-color 0.3s;
        }

        .form-card input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
        }
        
        .form-card label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-card .checkbox-container {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }
        
        .form-card input[type="checkbox"] {
            width: auto;
        }

        .form-card button {
            width: 100%;
            padding: 0.75rem;
            background-color: var(--primary-color);
            color: var(--card-background);
            font-weight: 600;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        .form-card button:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
        }

        /* Table Styles */
        .table-container {
            background-color: var(--card-background);
            border-radius: 0.75rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background-color: var(--primary-color);
            color: var(--card-background);
        }

        th, td {
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            font-weight: 600;
            text-transform: uppercase;
        }
        
        tbody tr:hover {
            background-color: var(--background-light);
        }

        .no-books-message {
            text-align: center;
            padding: 2rem;
            color: var(--text-muted);
        }
        
        .delete-btn {
            background-color: var(--delete-color);
            color: var(--card-background);
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .delete-btn:hover {
            background-color: var(--delete-hover);
        }

        .alert-success, .alert-error {
            padding: 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .alert-success {
            background-color: var(--success-bg);
            color: var(--success-text);
        }

        .alert-error {
            background-color: var(--error-bg);
            color: var(--error-text);
        }

    </style>
</head>
<body>

    <header class="admin-header">
        <h1>Library Management</h1>
        <div class="nav-links">
            <a href="dashboard.php" class="nav-link">
                Back to Dashboard
            </a>
        </div>
    </header>

    <div class="container">
        <h2>Manage Library Books</h2>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert-success"><?= htmlspecialchars($_SESSION['success']); ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert-error"><?= htmlspecialchars($_SESSION['error']); ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="form-card">
            <h3>Add New Book</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="title">Book Title</label>
                    <input type="text" name="title" id="title" placeholder="Book Title" required />
                </div>
                <div class="form-group">
                    <label for="author">Author Name</label>
                    <input type="text" name="author" id="author" placeholder="Author Name" required />
                </div>
                <div class="form-group">
                    <label for="published_year">Published Year</label>
                    <input type="number" name="published_year" id="published_year" placeholder="e.g. 2023" min="1000" max="9999" required />
                </div>
                <div class="form-group">
                    <label for="isbn">ISBN</label>
                    <input type="text" name="isbn" id="isbn" placeholder="ISBN Number (optional)" />
                </div>

                <div class="checkbox-container">
                    <input type="checkbox" name="available" id="available" value="1" checked />
                    <label for="available">Available</label>
                </div>

                <button type="submit" name="add_book">Add Book</button>
            </form>
        </div>

        <div class="table-container">
            <?php if (count($books) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Published Year</th>
                        <th>ISBN</th>
                        <th>Available</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?= $book['id']; ?></td>
                        <td><?= htmlspecialchars($book['title']); ?></td>
                        <td><?= htmlspecialchars($book['author']); ?></td>
                        <td><?= htmlspecialchars($book['published_year']); ?></td>
                        <td><?= htmlspecialchars($book['isbn']); ?></td>
                        <td><?= $book['available'] ? 'Yes' : 'No'; ?></td>
                        <td><?= htmlspecialchars($book['created_at']); ?></td>
                        <td>
                            <a href="?delete=<?= $book['id']; ?>" class="delete-btn" onclick="return confirm('Delete this book?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p class="no-books-message">No books in library yet.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>