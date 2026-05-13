<?php
// save_message.php — Saves a generated message to tbl_saved_messages
// Called via AJAX POST from mood.js after user clicks "Save"
// Returns: {"success": true} OR {"error": "..."}

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorised.']);
    exit;
}

require_once 'db_connect.php';

$user_id  = (int) $_SESSION['user_id'];
$content  = htmlspecialchars(trim($_POST['message_content'] ?? ''));
$mood     = htmlspecialchars(trim($_POST['mood_category'] ?? ''));

if (empty($content) || empty($mood)) {
    echo json_encode(['error' => 'No message to save.']);
    exit;
}

// Prevent exact duplicate saves for this user
$chk = $conn->prepare(
    'SELECT save_id FROM tbl_saved_messages
     WHERE user_id = ? AND message_content = ? LIMIT 1'
);
$chk->bind_param('is', $user_id, $content);
$chk->execute();
$chk->store_result();

if ($chk->num_rows > 0) {
    echo json_encode(['error' => 'already_saved', 'message' => 'You have already saved this message.']);
    exit;
}

$ins = $conn->prepare(
    'INSERT INTO tbl_saved_messages (user_id, message_content, mood_category)
     VALUES (?, ?, ?)'
);
$ins->bind_param('iss', $user_id, $content, $mood);

if ($ins->execute()) {
    echo json_encode(['success' => true, 'message' => 'Saved to your Favourites! ⭐']);
} else {
    echo json_encode(['error' => 'Could not save message. Please try again.']);
}
?>
