<?php
session_start();

// Security Configuration
// CHANGE THIS PASSWORD BEFORE DEPLOYING
define('APP_PASSWORD', 'change_me');

// Database Configuration
$host = 'localhost';
$dbname = 'deposit_tracker';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}
?>
