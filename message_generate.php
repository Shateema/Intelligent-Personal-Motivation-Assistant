<?php
// message_generate.php — Core intelligence endpoint
// Called via AJAX POST from mood.js
// Returns: {"message": "...", "mood": "..."} OR {"error": "..."}

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorised. Please log in.']);
    exit;
}

require_once 'db_connect.php';

$user_id = (int) $_SESSION['user_id'];
$mood    = htmlspecialchars(trim($_POST['mood'] ?? ''));

// Fetch latest user data
$u_stmt = $conn->prepare('SELECT name, primary_goal FROM tbl_users WHERE user_id = ? LIMIT 1');
$u_stmt->bind_param('i', $user_id);
$u_stmt->execute();
$u_res = $u_stmt->get_result();

if ($user = $u_res->fetch_assoc()) {
    $user_name = $user['name'];
    $user_goal = $user['primary_goal'];
} else {
    echo json_encode(['error' => 'User session expired. Please log in again.']);
    exit;
}

if (empty($mood)) {
    echo json_encode(['error' => 'No mood selected.']);
    exit;
}

$stmt = $conn->prepare(
    'SELECT message_structure FROM tbl_mood_templates
     WHERE mood_category = ? LIMIT 1'
);
$stmt->bind_param('s', $mood);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Inject user's name and goal into the message template
    $message = str_replace(
        ['[NAME]', '[GOAL]'],
        [$user_name, $user_goal],
        $row['message_structure']
    );

    // Wrap the user's name in <strong> for bold rendering in the browser
    $message_html = str_replace(
        $user_name,
        '<strong>' . htmlspecialchars($user_name) . '</strong>',
        htmlspecialchars($message)
    );

    echo json_encode([
        'message'      => $message_html,
        'mood'         => $mood,
        'raw_message'  => $message   // plain text version — used for saving to DB
    ]);
} else {
    echo json_encode(['error' => 'Mood template not found. Please try a different mood.']);
}
?>
