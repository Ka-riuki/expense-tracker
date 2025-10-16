<?php
// index.php - landing page
session_start();
$logged_in = isset($_SESSION['user_id']);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>ExpenseTrack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="/">ExpenseTrack</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if ($logged_in): ?>
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="transactions.php">Transactions</a></li>
          <li class="nav-item"><a class="nav-link" href="auth/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="auth/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="auth/register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="container my-5 text-center">
  <h1 class="mb-3">ExpenseTrack</h1>
  <p class="lead">Simple personal finance tracker — track income, expenses and visualize spending.</p>
  <?php if (!$logged_in): ?>
    <a href="auth/register.php" class="btn btn-primary btn-lg me-2">Get Started</a>
    <a href="auth/login.php" class="btn btn-outline-secondary btn-lg">Sign in</a>
  <?php else: ?>
    <a href="dashboard.php" class="btn btn-primary btn-lg">Go to Dashboard</a>
  <?php endif; ?>
</main>

<footer class="mt-auto py-3 bg-white">
  <div class="container">
    <div class="small-muted">© <?=date('Y')?> ExpenseTrack</div>
  </div>
</footer>
</body>
</html>
