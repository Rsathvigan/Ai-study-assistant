<?php
// Database Configuration
$servername = "localhost";
$username = "root";      // Default for XAMPP
$password = "";          // Default for XAMPP (empty)
$dbname = "ai_study_db";

// Create Connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start Session
session_start();

// Helper Functions

// Check if user is logged in
function checkLogin() {
    if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
        header("location: ../pages/login.php");
        exit;
    }
}

// Get current user ID
function getUserId() {
    return isset($_SESSION["id"]) ? $_SESSION["id"] : 0;
}

// Get current user name
function getUserName() {
    return isset($_SESSION["name"]) ? $_SESSION["name"] : "Guest";
}

// Sanitize input
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}

// Count records
function countRecords($table, $column = "id", $condition = "") {
    global $conn;
    $sql = "SELECT COUNT($column) FROM $table";
    if ($condition != "") {
        $sql .= " WHERE $condition";
    }
    $result = $conn->query($sql);
    $row = $result->fetch_row();
    return $row[0];
}

// Get user data by ID
function getUserById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Validate login
function validateLogin($email, $password) {
    global $conn;
    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            return $row;
        }
    }
    return false;
}

// Register new user
function registerUser($name, $email, $password) {
    global $conn;
    $password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password);
    return $stmt->execute();
}

// Check if email exists
function emailExists($email) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

// Logout user
function logoutUser() {
    session_start();
    session_destroy();
    header("location: ../pages/login.php");
    exit;
}
?>