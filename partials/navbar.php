<?php
// partials/navbar.php
if (session_status() === PHP_SESSION_NONE) session_start();
$logged_in = isset($_SESSION['user_id']);
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="/expense-track/index.php">ExpenseTrack</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <?php if ($logged_in): ?>
          <li class="nav-item"><a class="nav-link" href="/expense-track/dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="/expense-track/transactions.php">Transactions</a></li>
          <li class="nav-item"><a class="nav-link" href="/expense-track/transactions/add.php">Add</a></li>
          <li class="nav-item"><a class="nav-link" href="/expense-track/profile.php">Profile</a></li>
          <li class="nav-item"><a class="nav-link" href="/expense-track/auth/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/expense-track/auth/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="/expense-track/auth/register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
