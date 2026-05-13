<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { echo json_encode(['error'=>'Unauthorised']); exit; }
require_once 'db_connect.php';

$save_id = (int)($_POST['save_id'] ?? 0);
$user_id = (int)$_SESSION['user_id'];

$del = $conn->prepare(
    'DELETE FROM tbl_saved_messages WHERE save_id = ? AND user_id = ?'
);
$del->bind_param('ii', $save_id, $user_id);
echo $del->execute()
    ? json_encode(['success' => true])
    : json_encode(['error'   => 'Could not remove message.']);
?>
