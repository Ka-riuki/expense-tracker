<?php
// auth/register.php
require_once __DIR__ . '/../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic CSRF check
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';

        if (!$email) {
            $error = 'Please enter a valid email.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters.';
        } elseif ($password !== $password_confirm) {
            $error = 'Passwords do not match.';
        } else {
            // Check if email exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Email already registered.';
            } else {
                $pw_hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, created_at) VALUES (?, ?, ?, NOW())");
                $stmt->execute([$name, $email, $pw_hash]);
                $_SESSION['success'] = 'Registration successful. You can now log in.';
                header('Location: ../auth/login.php');
                exit;
            }
        }
    }
}

// Create CSRF token for form
$token = bin2hex(random_bytes(16));
$_SESSION['csrf_token'] = $token;
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - ExpenseTrack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center" style="min-height:100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-body">
            <h3 class="card-title mb-3">Create an account</h3>
            <?php if (!empty($error)): ?>
              <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
            <?php endif; ?>
            <form method="post" novalidate>
              <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($token)?>">
              <div class="mb-3">
                <label class="form-label">Full name</label>
                <input name="name" class="form-control" required value="<?=htmlspecialchars($_POST['name'] ?? '')?>">
              </div>
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" required value="<?=htmlspecialchars($_POST['email'] ?? '')?>">
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input name="password" type="password" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input name="password_confirm" type="password" class="form-control" required>
              </div>
              <div class="d-grid">
                <button class="btn btn-primary">Register</button>
              </div>
            </form>
            <hr>
            <div class="small-muted">Already have an account? <a href="login.php">Sign in</a></div>
          </div>
        </div>
        <footer class="mt-3">ExpenseTrack</footer>
      </div>
    </div>
  </div>
</body>
</html>
