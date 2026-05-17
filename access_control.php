<?php
// access_control.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/config.php';

// ✅ Ensure BASE_URL constant exists
if (!defined('BASE_URL')) {
    define('BASE_URL', '/school-management-system/');
}

$allowedRoles = ['admin', 'teacher', 'student',];

// ✅ If user not logged in → send to login
if (!isset($_SESSION['user_id'], $_SESSION['role'])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

// ✅ If role not valid → log out
if (!in_array($_SESSION['role'], $allowedRoles)) {
    session_unset();
    session_destroy();
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

// ✅ Detect role folder from URL
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']); 
$pathParts = explode('/', trim($scriptPath, '/'));
$current_folder = $pathParts[1] ?? ''; // 0 = project folder, 1 = role folder

// ✅ Only apply folder redirect if current file is dashboard.php
$currentFile = basename($_SERVER['SCRIPT_NAME']);
if ($currentFile === 'dashboard.php' && $current_folder !== $_SESSION['role']) {
    header("Location: " . BASE_URL . $_SESSION['role'] . "/dashboard.php");
    exit();
}
