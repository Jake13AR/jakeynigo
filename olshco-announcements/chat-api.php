<?php
require_once 'includes/config.php';

header('Content-Type: application/json');

// Only allow logged-in users
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);
$message = trim($data['message'] ?? '');

if (empty($message)) {
    echo json_encode(['success' => false, 'error' => 'Message is empty']);
    exit;
}

// Get user info
$user = getCurrentUser($pdo);
$userName = $user ? ($user['first_name'] ?: $user['username']) : 'Student';

// Get AI response
$reply = getAIReply($message, $userName);

echo json_encode(['success' => true, 'reply' => $reply]);
?>