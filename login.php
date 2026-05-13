<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php'); exit;
}
require_once 'db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare(
        'SELECT user_id, name, password_hash, primary_goal
         FROM tbl_users WHERE email = ? LIMIT 1'
    );
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password_hash'])) {
            session_regenerate_id(true);   // Prevent session fixation
            $_SESSION['user_id']      = $row['user_id'];
            $_SESSION['name']         = $row['name'];
            $_SESSION['primary_goal'] = $row['primary_goal'];
            header('Location: dashboard.php'); exit;
        }
    }
    // Generic error — never reveal which field is wrong
    $error = 'Invalid email or password. Please try again.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — MotivateMe</title>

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
    </div>
  </nav>

  <main class="container my-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        
        <?php if (isset($_GET['registered'])): ?>
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            Account created! Welcome aboard — log in to receive your first message.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php endif; ?>

        <?php if (isset($_GET['logged_out'])): ?>
          <div class="alert alert-info alert-dismissible fade show" role="alert">
            You have been logged out. See you soon!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php endif; ?>

        <div class="card shadow-lg border-0 rounded-3">
          <div class="card-body p-5">
            <h2 class="fw-bold mb-3 text-center">Welcome Back</h2>
            <p class="text-muted text-center mb-4">Your goal is waiting for you.</p>

            <?php if ($error): ?>
              <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
              <div class="mb-3">
                <label class="form-label fw-bold">Email Address</label>
                <input type="email" name="email" class="form-control" required placeholder="amina@example.com">
              </div>

              <div class="mb-4">
                <label class="form-label fw-bold">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>

              <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="background:var(--color-primary);">Log In</button>
            </form>

            <div class="text-center mt-4">
              <p class="text-muted small">Don't have an account? <a href="register.php" class="text-decoration-none fw-bold">Register here →</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
