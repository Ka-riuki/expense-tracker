<?php
session_start();
require_once __DIR__ . '/config/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch total income, expenses & balance
$stmt = $pdo->prepare("SELECT 
    SUM(CASE WHEN type='income' THEN amount ELSE 0 END) AS total_income,
    SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) AS total_expense
    FROM transactions WHERE user_id = ?");
$stmt->execute([$user_id]);
$summary = $stmt->fetch(PDO::FETCH_ASSOC);

$total_income = $summary['total_income'] ?? 0;
$total_expense = $summary['total_expense'] ?? 0;
$balance = $total_income - $total_expense;

// Fetch data for charts
$stmt = $pdo->prepare("SELECT category, SUM(amount) AS total FROM transactions 
                       WHERE user_id = ? AND type='expense' 
                       GROUP BY category");
$stmt->execute([$user_id]);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Chart labels & data
$category_labels = array_column($categories, 'category');
$category_values = array_column($categories, 'total');

$stmt = $pdo->prepare("SELECT DATE_FORMAT(date, '%Y-%m') AS month, 
    SUM(CASE WHEN type='income' THEN amount ELSE 0 END) AS income,
    SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) AS expense
    FROM transactions WHERE user_id = ? GROUP BY month ORDER BY month ASC");
$stmt->execute([$user_id]);
$monthly = $stmt->fetchAll(PDO::FETCH_ASSOC);

$months = array_column($monthly, 'month');
$income_data = array_column($monthly, 'income');
$expense_data = array_column($monthly, 'expense');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | ExpenseTrack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body { background-color: #f9f9f9; font-family: 'Segoe UI', sans-serif; }
    .navbar { background-color: #0d6efd; }
    .navbar-brand, .nav-link, .navbar-text { color: #fff !important; }
    .card { border: none; border-radius: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
    .btn-custom { border-radius: 10px; font-weight: 600; transition: 0.3s; }
    .btn-custom:hover { opacity: 0.9; transform: scale(1.02); }
    .summary-box { text-align: center; padding: 20px; }
    .summary-title { font-size: 1.2rem; color: #555; }
    .summary-value { font-size: 1.8rem; font-weight: bold; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">💰 ExpenseTrack</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="transactions.php">Transactions</a></li>
        <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="auth/logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
  <h2 class="text-center mb-4 fw-bold">Dashboard Overview</h2>
  
  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card p-3 summary-box bg-success bg-opacity-10">
        <div class="summary-title">Total Income</div>
        <div class="summary-value text-success">$<?= number_format($total_income, 2) ?></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 summary-box bg-danger bg-opacity-10">
        <div class="summary-title">Total Expenses</div>
        <div class="summary-value text-danger">$<?= number_format($total_expense, 2) ?></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 summary-box bg-info bg-opacity-10">
        <div class="summary-title">Current Balance</div>
        <div class="summary-value text-primary">$<?= number_format($balance, 2) ?></div>
      </div>
    </div>
  </div>

  <div class="text-center mb-4">
    <a href="transactions/add.php" class="btn btn-success btn-lg btn-custom me-2">➕ Add Transaction</a>
    <a href="transactions.php" class="btn btn-outline-primary btn-lg btn-custom">📋 View All</a>
  </div>

  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card p-4">
        <h5 class="fw-bold mb-3 text-center">Spending by Category</h5>
        <canvas id="expensePieChart" height="200"></canvas>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card p-4">
        <h5 class="fw-bold mb-3 text-center">Monthly Income vs Expenses</h5>
        <canvas id="trendLineChart" height="200"></canvas>
      </div>
    </div>
  </div>
</div>

<script>
const pieCtx = document.getElementById('expensePieChart').getContext('2d');
new Chart(pieCtx, {
  type: 'pie',
  data: {
    labels: <?= json_encode($category_labels) ?>,
    datasets: [{
      data: <?= json_encode($category_values) ?>,
      backgroundColor: ['#36A2EB', '#FF6384', '#FFCE56', '#4BC0C0', '#9966FF'],
      borderWidth: 1
    }]
  }
});

const lineCtx = document.getElementById('trendLineChart').getContext('2d');
new Chart(lineCtx, {
  type: 'line',
  data: {
    labels: <?= json_encode($months) ?>,
    datasets: [
      {
        label: 'Income',
        data: <?= json_encode($income_data) ?>,
        borderColor: '#28a745',
        fill: false,
        tension: 0.2
      },
      {
        label: 'Expenses',
        data: <?= json_encode($expense_data) ?>,
        borderColor: '#dc3545',
        fill: false,
        tension: 0.2
      }
    ]
  },
  options: {
    responsive: true,
    plugins: { legend: { position: 'bottom' } },
    scales: { y: { beginAtZero: true } }
  }
});
</script>

</body>
</html>
