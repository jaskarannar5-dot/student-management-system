<?php
session_start(); // Start session for login

// Database configuration
$servername = "localhost";
$username = "root"; // Default XAMPP/MySQL username
$password = ""; // Default empty password
$dbname = "student_db";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Simple admin check function (hardcoded for demo)
function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}
?>