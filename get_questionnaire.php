<?php
require_once 'db.php';
require_once 'require_login.php';

$userId = $_SESSION['user_id'];
$sessionId = $_GET['session_id'] ?? null;

if (!$sessionId) {
    // Get the most recent session for this user
    $stmt = $pdo->prepare("
        SELECT session_id, answers_json, status
        FROM questionnaire_sessions
        WHERE user_id = ?
        ORDER BY updated_at DESC
        LIMIT 1
    ");
    $stmt->execute([$userId]);
} else {
    // Get specific session
    $stmt = $pdo->prepare("
        SELECT session_id, answers_json, status
        FROM questionnaire_sessions
        WHERE session_id = ? AND user_id = ?
    ");
    $stmt->execute([$sessionId, $userId]);
}

$row = $stmt->fetch(PDO::FETCH_ASSOC);

header('Content-Type: application/json');

if ($row) {
    echo json_encode([
        'success' => true,
        'session_id' => $row['session_id'],
        'status' => $row['status'],
        'formData' => json_decode($row['answers_json'], true)
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'No questionnaire data found'
    ]);
}