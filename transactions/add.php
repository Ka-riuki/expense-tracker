<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $category = $_POST['category'] ?? '';
    $date = $_POST['date'] ?? '';
    $description = $_POST['description'] ?? '';

    if (!empty($type) && !empty($amount) && !empty($category) && !empty($date)) {
        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, category, date, description)
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $type, $amount, $category, $date, $description]);
        $message = "✅ Transaction added successfully!";
        header("refresh:1; url=../dashboard.php");
    } else {
        $message = "⚠️ Please fill in all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Add Transaction | ExpenseTrack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body { background-color: #f9f9f9; font-family: 'Segoe UI', sans-serif; }
    .form-card {
      max-width: 600px;
      margin: 60px auto;
      border-radius: 15px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      background: #fff;
      padding: 30px;
    }
    .btn-custom {
      border-radius: 10px;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-custom:hover { opacity: 0.9; transform: scale(1.02); }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../dashboard.php">💰 ExpenseTrack</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="../transactions.php">Transactions</a></li>
        <li class="nav-item"><a class="nav-link" href="../profile.php">Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="../auth/logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="form-card">
  <h3 class="text-center mb-4 fw-bold text-primary">Add New Transaction</h3>

  <?php if ($message): ?>
    <div class="alert alert-info text-center"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <form method="POST" action="">
    <div class="mb-3">
      <label class="form-label">Transaction Type</label>
      <select name="type" class="form-select" required>
        <option value="">-- Select Type --</option>
        <option value="income">Income</option>
        <option value="expense">Expense</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Amount ($)</label>
      <input type="number" name="amount" step="0.01" min="0" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Category</label>
      <input type="text" name="category" class="form-control" placeholder="e.g. Salary, Food, Rent" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Date</label>
      <input type="date" name="date" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Description (optional)</label>
      <textarea name="description" rows="3" class="form-control" placeholder="Enter details..."></textarea>
    </div>

    <div class="text-center">
      <button type="submit" class="btn btn-success btn-lg btn-custom">💾 Save Transaction</button>
      <a href="../dashboard.php" class="btn btn-outline-secondary btn-lg btn-custom ms-2">⬅ Back</a>
    </div>
  </form>
</div>

</body>
</html>
