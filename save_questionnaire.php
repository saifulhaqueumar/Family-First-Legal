<?php
// backend/save_questionnaire.php
require_once 'db.php';
require_once 'require_login.php';

// Read raw JSON body from fetch()
$rawBody = file_get_contents('php://input');
$data = json_decode($rawBody, true);

// Fallback if not JSON (e.g. plain POST)
if (!$data) {
    $data = [
        'formData'   => $_POST,
        'session_id' => $_POST['session_id'] ?? null
    ];
}

if (!isset($data['formData']) || !is_array($data['formData'])) {
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Invalid payload: formData missing'
    ]);
    exit;
}

$userId    = $_SESSION['user_id'];
$formData  = $data['formData'];
$sessionId = $data['session_id'] ?? null;

// Turn PHP array into JSON string for storage
$answersJson = json_encode($formData, JSON_UNESCAPED_UNICODE);

// Are we updating an existing session, or creating a new one?
if ($sessionId) {
    // Make sure session belongs to this user
    $check = $pdo->prepare("
        SELECT session_id 
        FROM questionnaire_sessions 
        WHERE session_id = ? AND user_id = ?
    ");
    $check->execute([$sessionId, $userId]);

    if ($check->fetch()) {
        // Update existing row
        $stmt = $pdo->prepare("
            UPDATE questionnaire_sessions
            SET answers_json = ?, status = 'in_progress', updated_at = NOW()
            WHERE session_id = ? AND user_id = ?
        ");
        $stmt->execute([$answersJson, $sessionId, $userId]);
    } else {
        // Session ID not valid for this user – treat as new
        $sessionId = null;
    }
}

if (!$sessionId) {
    // Create a brand new questionnaire session
    $stmt = $pdo->prepare("
        INSERT INTO questionnaire_sessions (user_id, status, answers_json, created_at, updated_at)
        VALUES (?, 'in_progress', ?, NOW(), NOW())
    ");
    $stmt->execute([$userId, $answersJson]);
    $sessionId = $pdo->lastInsertId();
}

// Respond with JSON so front end can remember session_id
header('Content-Type: application/json');
echo json_encode([
    'success'    => true,
    'session_id' => $sessionId
]);
