<?php
session_start();
// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MotivateMe — Your Personal Motivation Assistant</title>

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
<body class="bg-light">

  <!-- ── Navbar ── -->
  <nav class="navbar navbar-expand-lg" style="background:var(--color-primary);">
    <div class="container">
      <a class="navbar-brand text-white fw-bold" href="index.php">✨ MotivateMe</a>
      <div class="ms-auto">
        <a href="login.php" class="btn btn-outline-light btn-sm me-2">Log In</a>
        <a href="register.php" class="btn btn-warning btn-sm fw-bold">Register</a>
      </div>
    </div>
  </nav>

  <!-- ── Hero Section ── -->
  <header class="py-5" style="background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);">
    <div class="container text-center py-5">
      <h1 class="display-4 fw-bold mb-3" style="color:var(--color-primary);">Your goal. Your name. Your message.</h1>
      <p class="lead mb-5 text-muted">Not a random quote. A message built for you — right now.</p>
      <div class="d-flex justify-content-center gap-3">
        <a href="register.php" class="btn btn-lg px-4 py-3 fw-bold" style="background:var(--color-primary); color:white;">Get Started — Register</a>
        <a href="login.php" class="btn btn-lg btn-outline-primary px-4 py-3 fw-bold">Log In</a>
      </div>
    </div>
  </header>

  <!-- ── How It Works ── -->
  <section class="container my-5 py-5">
    <div class="row text-center g-4">
      <div class="col-md-4">
        <div class="p-4 bg-white rounded-3 shadow-sm h-100">
          <div class="fs-1 mb-3">📝</div>
          <h3 class="h5 fw-bold">Register once</h3>
          <p class="text-muted mb-0">Tell us your name and your big goal. We keep it safe.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 bg-white rounded-3 shadow-sm h-100">
          <div class="fs-1 mb-3">😊</div>
          <h3 class="h5 fw-bold">Pick your mood</h3>
          <p class="text-muted mb-0">One click, no typing. Tell us how you're feeling right now.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 bg-white rounded-3 shadow-sm h-100">
          <div class="fs-1 mb-3">💌</div>
          <h3 class="h5 fw-bold">Read your message</h3>
          <p class="text-muted mb-0">Personalised to you, instantly. Recharge and keep going.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ── Footer ── -->
  <footer class="container text-center py-4 border-top mt-5">
    <p class="text-muted mb-2">&copy; <?= date('Y') ?> Intelligent Motivation Assistant</p>
    <div class="small">
      <a href="register.php" class="text-decoration-none text-muted mx-2">Register</a>
      <a href="login.php" class="text-decoration-none text-muted mx-2">Login</a>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
