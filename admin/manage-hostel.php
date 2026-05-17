<?php
session_start();
require_once("../config/db.php"); // Ensure $pdo is available

// ADD Hostel Record
if (isset($_POST['add_hostel'])) {
    $roll_no = trim($_POST['roll_no']);
    $student_name = trim($_POST['student_name']);
    $class_name = trim($_POST['class_name']);
    $room_no = trim($_POST['room_no']);
    $warden_name = trim($_POST['warden_name']);
    $contact = trim($_POST['contact']);

    if (!empty($roll_no) && !empty($student_name) && !empty($class_name)) {
        $stmt = $pdo->prepare("INSERT INTO hostel (roll_no, student_name, class_name, room_no, warden_name, contact) 
                               VALUES (:roll_no, :student_name, :class_name, :room_no, :warden_name, :contact)");
        $stmt->execute([
            ':roll_no' => $roll_no,
            ':student_name' => $student_name,
            ':class_name' => $class_name,
            ':room_no' => $room_no,
            ':warden_name' => $warden_name,
            ':contact' => $contact
        ]);
        $message = "Hostel record added successfully!";
    } else {
        $message = "Please fill in all required fields.";
    }
}

// DELETE Hostel Record
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $stmt = $pdo->prepare("DELETE FROM hostel WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $message = "Hostel record deleted successfully!";
}

// FETCH all hostel records
$stmt = $pdo->query("SELECT * FROM hostel ORDER BY id DESC");
$hostels = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Hostel</title>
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
            <h1 class="header-title">Hostel Management</h1>
           <a href="dashboard.php" class="btn btn-primary btn-action btn-back" style="background-color: blue; border-color: blue;">
    Back to Dashboard
</a>
        </div>
    </header>

    <div class="content-container">
        <h2>Manage Hostel</h2>

        <?php if (!empty($message)): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="form-card">
            <h4>Add New Hostel Record</h4>
            <form method="post">
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <input type="text" name="roll_no" class="form-control" placeholder="Roll No" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="student_name" class="form-control" placeholder="Student Name" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="class_name" class="form-control" placeholder="Class" required>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <input type="text" name="room_no" class="form-control" placeholder="Room No">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="warden_name" class="form-control" placeholder="Warden Name">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="contact" class="form-control" placeholder="Contact">
                    </div>
                </div>
                <div class="d-grid">
                    <button type="submit" name="add_hostel" class="btn btn-primary">Add Hostel</button>
                </div>
            </form>
        </div>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Roll No</th>
                            <th>Student Name</th>
                            <th>Class</th>
                            <th>Room No</th>
                            <th>Warden Name</th>
                            <th>Contact</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($hostels): ?>
                            <?php foreach ($hostels as $hostel): ?>
                                <tr>
                                    <td><?= $hostel['id'] ?></td>
                                    <td><?= htmlspecialchars($hostel['roll_no']) ?></td>
                                    <td><?= htmlspecialchars($hostel['student_name']) ?></td>
                                    <td><?= htmlspecialchars($hostel['class_name']) ?></td>
                                    <td><?= htmlspecialchars($hostel['room_no']) ?></td>
                                    <td><?= htmlspecialchars($hostel['warden_name']) ?></td>
                                    <td><?= htmlspecialchars($hostel['contact']) ?></td>
                                    <td>
                                        <a href="?delete_id=<?= $hostel['id'] ?>" 
                                           onclick="return confirm('Are you sure you want to delete this record?')" 
                                           class="btn btn-danger btn-sm">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center p-4 text-muted">No hostel records found.</td>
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