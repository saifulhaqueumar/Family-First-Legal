
<?php
// require_login.php
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');  // ADD THIS LINE
    echo json_encode([                          // CHANGE THESE LINES
        'success' => false,
        'message' => 'Not logged in'
    ]);
    exit;
}
