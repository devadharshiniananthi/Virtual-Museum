<?php
// Database configuration
$host = "localhost";
$user = "root";
$pass = "";
$db   = "virtualmuseum";

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Helper function: check if user is logged in
function checkLogin() {
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit();
    }
}

// Optional: sanitize user input
function sanitize($data) {
    global $conn;
    return htmlspecialchars($conn->real_escape_string($data));
}
?>