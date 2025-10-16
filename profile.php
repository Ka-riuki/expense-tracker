<?php
// profile.php
require_once __DIR__ . '/config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
}
$user_id = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $new_password = $_POST['new_password'] ?? '';
        $new_password_confirm = $_POST['new_password_confirm'] ?? '';

        if (!$email) {
            $error = 'Valid email required.';
        } elseif ($new_password !== '' && strlen($new_password) < 6) {
            $error = 'New password must be >= 6 chars.';
        } elseif ($new_password !== $new_password_confirm) {
            $error = 'Passwords do not match.';
        } else {
            if ($new_password !== '') {
                $pw_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password_hash = ? WHERE id = ?");
                $stmt->execute([$name, $email, $pw_hash, $user_id]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
                $stmt->execute([$name, $email, $user_id]);
            }
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            $success = 'Profile updated.';
        }
    }
}

$token = bin2hex(random_bytes(16));
$_SESSION['csrf_token'] = $token;
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Profile - ExpenseTrack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/partials/navbar.php'; ?>
<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <?php if (!empty($error)): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
      <?php if (!empty($success)): ?><div class="alert alert-success"><?=$success?></div><?php endif; ?>
      <div class="card p-3">
        <h5>Profile</h5>
        <form method="post">
          <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($token)?>">
          <div class="mb-3">
            <label class="form-label">Full name</label>
            <input name="name" class="form-control" value="<?=htmlspecialchars($user['name'])?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" value="<?=htmlspecialchars($user['email'])?>">
          </div>
          <hr>
          <h6>Change Password (optional)</h6>
          <div class="mb-3">
            <label class="form-label">New password</label>
            <input name="new_password" type="password" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Confirm new password</label>
            <input name="new_password_confirm" type="password" class="form-control">
          </div>
          <div class="d-grid">
            <button class="btn btn-primary">Save changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
