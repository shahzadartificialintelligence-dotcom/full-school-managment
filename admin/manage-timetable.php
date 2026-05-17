<?php
session_start();
require_once "../config/db.php";

// Add new timetable entry
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_timetable'])) {
    $teacher_name = trim($_POST['teacher_name']);
    $class_name = trim($_POST['class_name']);
    $subject_name = trim($_POST['subject_name']);
    $day = trim($_POST['day']);
    $start_time = trim($_POST['start_time']);
    $end_time = trim($_POST['end_time']);

    if ($teacher_name && $class_name && $subject_name && $day && $start_time && $end_time) {
        try {
            $stmt = $conn->prepare("INSERT INTO timetable (teacher_name, class_name, subject_name, day, start_time, end_time) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$teacher_name, $class_name, $subject_name, $day, $start_time, $end_time]);
            $_SESSION['message'] = "Timetable entry added successfully!";
        } catch (PDOException $e) {
            $_SESSION['message'] = "Error adding entry: " . $e->getMessage();
        }
        header("Location: manage-timetable.php");
        exit();
    } else {
        $_SESSION['message'] = "Please fill in all required fields.";
        header("Location: manage-timetable.php");
        exit();
    }
}

// Delete timetable entry
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $conn->prepare("DELETE FROM timetable WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['message'] = "Timetable entry deleted successfully!";
    } catch (PDOException $e) {
        $_SESSION['message'] = "Error deleting entry: " . $e->getMessage();
    }
    header("Location: manage-timetable.php");
    exit();
}

// Fetch timetable entries
$stmt = $conn->query("SELECT * FROM timetable ORDER BY FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), start_time");
$timetables = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle session messages
$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Timetable - Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #007bff;
            --primary-hover: #0056b3;
            --secondary-color: #6c757d;
            --secondary-hover: #5a6268;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --danger-hover: #c82333;
            --bg-light: #f8f9fa;
            --text-dark: #212529;
            --white: #ffffff;
            --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --border-light: #dee2e6;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        .header {
            background-color: var(--white);
            box-shadow: var(--card-shadow);
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
        }

        .header .container-fluid {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.75rem;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            font-weight: 500;
            padding: 0.5rem 1.2rem;
            border-radius: 50rem;
            transition: all 0.3s ease;
        }

        .btn-action.btn-back {
            background-color: var(--secondary-color);
            color: var(--white);
        }

        .btn-action.btn-back:hover {
            background-color: var(--secondary-hover);
            transform: translateY(-2px);
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .content-container {
            max-width: 1200px;
            margin: auto;
            padding: 0 15px;
        }

        h2 {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .form-card {
            background-color: var(--white);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
            margin-bottom: 2.5rem;
        }

        .form-card h4 {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 15px;
            border-color: var(--border-light);
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
            border-color: var(--primary-color);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            transform: translateY(-1px);
        }

        .table-container {
            background-color: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
        }

        .table-primary thead th {
            background-color: var(--primary-color);
            color: var(--white);
            font-weight: 600;
            text-transform: uppercase;
            border-color: var(--primary-color);
        }

        .table-bordered th, .table-bordered td {
            border-color: var(--border-light);
        }

        .table-hover tbody tr:hover {
            background-color: var(--bg-light);
        }

        .alert-info {
            border-radius: 8px;
            text-align: center;
        }

        .btn-danger {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
            font-weight: 500;
            padding: 5px 12px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background-color: var(--danger-hover);
            border-color: var(--danger-hover);
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container-fluid">
            <h1 class="header-title">Timetable Management</h1>
           <a href="dashboard.php" class="btn btn-primary">
    Back to Dashboard
</a>
        </div>
    </header>

    <div class="content-container">
        <h2>Manage Timetable</h2>

        <?php if (!empty($message)): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="form-card">
            <h4>Add New Timetable Entry</h4>
            <form method="POST">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <input type="text" name="teacher_name" class="form-control" placeholder="Teacher Name" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="class_name" class="form-control" placeholder="Class (e.g., Class 10A)" required>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <input type="text" name="subject_name" class="form-control" placeholder="Subject Name (e.g., Math)" required>
                    </div>
                    <div class="col-md-6">
                        <select name="day" class="form-select" required>
                            <option value="">Select Day</option>
                            <option>Monday</option>
                            <option>Tuesday</option>
                            <option>Wednesday</option>
                            <option>Thursday</option>
                            <option>Friday</option>
                            <option>Saturday</option>
                            <option>Sunday</option>
                        </select>
                    </div>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="start_time" class="form-label visually-hidden">Start Time</label>
                        <input type="time" id="start_time" name="start_time" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="end_time" class="form-label visually-hidden">End Time</label>
                        <input type="time" id="end_time" name="end_time" class="form-control" required>
                    </div>
                </div>
                <div class="d-grid">
                    <button type="submit" name="add_timetable" class="btn btn-primary">Add Entry</button>
                </div>
            </form>
        </div>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Teacher</th>
                            <th>Class</th>
                            <th>Subject</th>
                            <th>Day</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($timetables): ?>
                            <?php foreach ($timetables as $row): ?>
                                <tr>
                                    <td><?= $row['id']; ?></td>
                                    <td><?= htmlspecialchars($row['teacher_name']); ?></td>
                                    <td><?= htmlspecialchars($row['class_name']); ?></td>
                                    <td><?= htmlspecialchars($row['subject_name']); ?></td>
                                    <td><?= htmlspecialchars($row['day']); ?></td>
                                    <td><?= htmlspecialchars($row['start_time']); ?></td>
                                    <td><?= htmlspecialchars($row['end_time']); ?></td>
                                    <td>
                                        <a class="btn btn-danger btn-sm" href="?delete=<?= $row['id']; ?>" onclick="return confirm('Delete this entry?')">
                                            <i class="fas fa-trash-alt me-1"></i>Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center p-4 text-muted">No timetable entries found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>