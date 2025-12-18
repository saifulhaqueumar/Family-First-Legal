<?php
// register.php
require_once 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

$email            = trim($_POST['email'] ?? '');
$password         = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if ($email === '' || $password === '' || $confirm_password === '') {
    exit('Please fill in all fields.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Invalid email format.');
}

if ($password !== $confirm_password) {
    exit('Passwords do not match.');
}

// Check if email exists
$stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    exit('This email is already registered.');
}

// Hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$stmt = $pdo->prepare("
    INSERT INTO users (email, password, created_at)
    VALUES (?, ?, NOW())
");
$stmt->execute([$email, $hash]);

$_SESSION['user_id'] = $pdo->lastInsertId();

// Redirect after registration
header("Location: ../Privacy and Data Protection.html");
exit;
