<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}
require_once 'db_connect.php';

$user_id = $_SESSION['user_id'];

// Fetch latest user data to ensure name and goal are always available and current
$stmt = $conn->prepare('SELECT name, primary_goal FROM tbl_users WHERE user_id = ? LIMIT 1');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($user = $res->fetch_assoc()) {
    $user_name = htmlspecialchars($user['name']);
    $user_goal = htmlspecialchars($user['primary_goal']);
    
    // Sync session just in case
    $_SESSION['name'] = $user['name'];
    $_SESSION['primary_goal'] = $user['primary_goal'];
} else {
    // Session exists but user not in DB? Force logout.
    header('Location: logout.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — MotivateMe</title>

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
        <a href="favourites.php" class="text-white text-decoration-none">⭐ My Favourites</a>
        <a href="logout.php"     class="text-white text-decoration-none">🚪 Log Out</a>
      </div>
    </div>
  </nav>

  <!-- ── Main Content ── -->
  <main class="container my-4">
    
    <!-- 1. Goal Reminder Banner -->
    <div class="goal-banner">
      <p class="goal-label">🎯 Your Goal</p>
      <h2 class="goal-text">"<?= $user_goal ?>"</h2>
      <p class="goal-sub">Every message you receive today is built around this.</p>
    </div>

    <!-- 2. Mood Selection Section -->
    <div class="text-center mb-5">
      <h3 class="fw-bold">How are you feeling right now, <?= $user_name ?>?</h3>
      <p class="text-muted">Select your current state. No typing needed. Your message will appear instantly.</p>
    </div>

    <div class="mood-grid">
      <button class="mood-btn" data-mood="Exam Stress">
        <span class="emoji">😰</span>
        <span>Exam Stress</span>
      </button>
      <button class="mood-btn" data-mood="Feeling Tired">
        <span class="emoji">😴</span>
        <span>Feeling Tired</span>
      </button>
      <button class="mood-btn" data-mood="Needing Focus">
        <span class="emoji">🎯</span>
        <span>Needing Focus</span>
      </button>
      <button class="mood-btn" data-mood="Self-Doubt">
        <span class="emoji">🌧️</span>
        <span>Self-Doubt</span>
      </button>
      <button class="mood-btn" data-mood="Feeling Overwhelmed">
        <span class="emoji">🌊</span>
        <span>Feeling Overwhelmed</span>
      </button>
      <button class="mood-btn" data-mood="Lack of Motivation">
        <span class="emoji">🔋</span>
        <span>Lack of Motivation</span>
      </button>
    </div>

    <!-- 3. Message Display Area -->
    <div id="message-display" class="message-box empty">
      <p class="placeholder-text">
        ✨ Select a mood above to receive your personalised message.
      </p>
    </div>

  </main>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom JS -->
  <script src="assets/js/mood.js"></script>

</body>
</html>
