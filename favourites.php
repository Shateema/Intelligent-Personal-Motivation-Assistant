<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}
require_once 'db_connect.php';

$user_id = (int) $_SESSION['user_id'];

// Fetch latest user data to ensure name is always available and current
$u_stmt = $conn->prepare('SELECT name FROM tbl_users WHERE user_id = ? LIMIT 1');
$u_stmt->bind_param('i', $user_id);
$u_stmt->execute();
$u_res = $u_stmt->get_result();

if ($user = $u_res->fetch_assoc()) {
    $user_name = htmlspecialchars($user['name']);
    $_SESSION['name'] = $user['name']; // Sync session
} else {
    header('Location: logout.php'); exit;
}

$stmt = $conn->prepare(
    'SELECT save_id, message_content, mood_category, saved_at
     FROM tbl_saved_messages
     WHERE user_id = ?
     ORDER BY saved_at DESC'
);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$messages = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Favourites — MotivateMe</title>

  <!-- Bootstrap 5 (CDN) -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

  <!-- Google Fonts: Lora for message text -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;1,400&display=swap"
        rel="stylesheet">

  <!-- Custom styles -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- ── Navbar ── -->
  <nav class="navbar navbar-expand-lg" style="background:var(--color-primary);">
    <div class="container">
      <a class="navbar-brand text-white fw-bold" href="dashboard.php">✨ MotivateMe</a>
      <div class="ms-auto d-flex align-items-center gap-3">
        <a href="favourites.php" class="text-white text-decoration-none fw-bold">⭐ My Favourites</a>
        <a href="logout.php"     class="text-white text-decoration-none">🚪 Log Out</a>
      </div>
    </div>
  </nav>

  <!-- ── Main Content ── -->
  <main class="container my-5">
    
    <div class="mb-5 text-center">
      <h2 class="fw-bold">⭐ Your Favourites, <?= $user_name ?></h2>
      <p class="text-muted">These are the messages that mattered. Keep them close.</p>
    </div>

    <?php if ($messages->num_rows === 0): ?>
      <div class="empty-state">
        <span class="empty-icon">💬</span>
        <h3>You haven't saved any messages yet.</h3>
        <p>Head back to your dashboard, select a mood, and save the ones that resonate.</p>
        <a href="dashboard.php" class="btn btn-primary px-4 py-2 mt-3" style="background:var(--color-primary);">Go to Dashboard →</a>
      </div>
    <?php else: ?>
      <div class="favourites-grid">
        <?php while ($row = $messages->fetch_assoc()): ?>
          <div class="favourite-card" id="fav-<?= $row['save_id'] ?>">
            <div class="card-header">
              <span class="card-mood"><?= htmlspecialchars($row['mood_category']) ?></span>
              <span class="card-date">📅 <?= date('d M Y', strtotime($row['saved_at'])) ?></span>
            </div>
            <div class="motivation-msg card-msg">
              <?php 
                // Restore the bold name formatting for display
                echo str_replace(
                    $user_name, 
                    '<strong>' . $user_name . '</strong>', 
                    htmlspecialchars($row['message_content'])
                ); 
              ?>
            </div>
            <button class="btn-remove" onclick="deleteMessage(<?= $row['save_id'] ?>)">🗑 Remove</button>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>

  </main>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    function deleteMessage(saveId) {
      if (!confirm('Are you sure you want to remove this message from your favourites?')) return;

      fetch('delete_message.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'save_id=' + saveId
      })
      .then(r => r.json())
      .then(data => {
        if (data.success) {
          const card = document.getElementById('fav-' + saveId);
          card.style.opacity = '0';
          card.style.transform = 'translateY(10px)';
          card.style.transition = 'all 0.3s ease';
          setTimeout(() => {
            card.remove();
            if (document.querySelectorAll('.favourite-card').length === 0) {
              location.reload(); // Show empty state
            }
          }, 300);
        } else {
          alert(data.error || 'Could not remove message.');
        }
      })
      .catch(() => alert('Network error. Please try again.'));
    }
  </script>

</body>
</html>
