<?php
session_start();
require_once "../includes/db.php";

header('Content-Type: application/json');

// Ensure request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

// Handle different actions
$action = $_POST['action'] ?? '';

switch ($action) {

    case 'get_subjects_by_class':
        $class_id = intval($_POST['class_id']);
        $stmt = $conn->prepare("SELECT id, name FROM subjects WHERE class_id = ?");
        $stmt->bind_param("i", $class_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $subjects = [];
        while ($row = $result->fetch_assoc()) {
            $subjects[] = $row;
        }
        echo json_encode(['status' => 'success', 'data' => $subjects]);
        break;

    case 'mark_attendance':
        $student_id = intval($_POST['student_id']);
        $date = $_POST['date'];
        $status = $_POST['status'];

        // Check if already marked
        $check = $conn->prepare("SELECT id FROM attendance WHERE student_id = ? AND date = ?");
        $check->bind_param("is", $student_id, $date);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Attendance already marked']);
        } else {
            $insert = $conn->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)");
            $insert->bind_param("iss", $student_id, $date, $status);
            $insert->execute();
            echo json_encode(['status' => 'success', 'message' => 'Attendance marked']);
        }
        break;

    case 'search_users':
        $keyword = "%" . $_POST['keyword'] . "%";
        $stmt = $conn->prepare("SELECT id, name, email, role FROM users WHERE name LIKE ? OR email LIKE ?");
        $stmt->bind_param("ss", $keyword, $keyword);
        $stmt->execute();
        $result = $stmt->get_result();

        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        echo json_encode(['status' => 'success', 'data' => $users]);
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Unknown action']);
        break;
}
