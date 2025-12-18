<?php
//login.php
require_once 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    exit("Please fill in both fields.");
}

// Get user
$stmt = $pdo->prepare("SELECT user_id, password FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    exit("Incorrect email or password.");
}

// Login successful
$_SESSION['user_id'] = $user['user_id'];

// Update last login
$stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?");
$stmt->execute([$user['user_id']]);

// Redirect to privacy page
header("Location: ../Privacy and Data Protection.html");
exit;
