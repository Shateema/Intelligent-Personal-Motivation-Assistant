<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php'); exit;
}
require_once 'db_connect.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $goal     = htmlspecialchars(trim($_POST['primary_goal'] ?? ''));

    // Validate
    if (strlen($name) < 2)         $errors[] = 'Please enter your full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (strlen($password) < 8)     $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm)    $errors[] = 'Passwords do not match.';
    if (strlen($goal) < 10)        $errors[] = 'Please describe your goal in at least 10 characters.';

    if (empty($errors)) {
        // Check duplicate email
        $chk = $conn->prepare('SELECT user_id FROM tbl_users WHERE email = ? LIMIT 1');
        $chk->bind_param('s', $email);
        $chk->execute();
        $chk->store_result();

        if ($chk->num_rows > 0) {
            $errors[] = 'This email is already registered. Please log in instead.';
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $ins = $conn->prepare(
                'INSERT INTO tbl_users (name, email, password_hash, primary_goal)
                 VALUES (?, ?, ?, ?)'
            );
            $ins->bind_param('ssss', $name, $email, $hashed, $goal);
            if ($ins->execute()) {
                header('Location: login.php?registered=1'); exit;
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — MotivateMe</title>

  <!-- Bootstrap 5 (CDN) -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

  <!-- Custom styles -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

  <!-- ── Navbar ── -->
  <nav class="navbar navbar-expand-lg" style="background:var(--color-primary);">
    <div class="container">
      <a class="navbar-brand text-white fw-bold" href="index.php">✨ MotivateMe</a>
      <div class="ms-auto">
        <a href="login.php" class="btn btn-outline-light btn-sm">Log In</a>
      </div>
    </div>
  </nav>

  <main class="container my-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-lg border-0 rounded-3">
          <div class="card-body p-5">
            <h2 class="fw-bold mb-4 text-center">Join MotivateMe</h2>
            <p class="text-muted text-center mb-4">Tell us about your goal, and we'll help you reach it.</p>

            <?php if (!empty($errors)): ?>
              <div class="alert alert-danger">
                <ul class="mb-0">
                  <?php foreach ($errors as $error): ?>
                    <li><?= $error ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>

            <form action="register.php" method="POST" id="register-form">
              <div class="mb-3">
                <label class="form-label fw-bold">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Amina Usman" required value="<?= isset($name) ? $name : '' ?>">
              </div>

              <div class="mb-3">
                <label class="form-label fw-bold">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="amina@example.com" required value="<?= isset($email) ? $email : '' ?>">
              </div>

              <div class="row mb-3">
                <div class="col-md-6">
                  <label class="form-label fw-bold">Password</label>
                  <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-bold">Confirm Password</label>
                  <input type="password" name="confirm_password" class="form-control" required>
                </div>
              </div>

              <div class="mb-4">
                <label class="form-label fw-bold">What is your primary goal right now?</label>
                <small class="d-block text-muted mb-2">Be specific — this is what your messages will reference.</small>
                <textarea name="primary_goal" class="form-control" rows="3" placeholder="e.g., Graduate with a first-class degree by July 2026" required><?= isset($goal) ? $goal : '' ?></textarea>
              </div>

              <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="background:var(--color-primary);">Create Account</button>
            </form>

            <div class="text-center mt-4">
              <p class="text-muted small">Already have an account? <a href="login.php" class="text-decoration-none fw-bold">Log in here →</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script src="assets/js/validate.js"></script>
</body>
</html>
