<?php
// transactions/edit.php
require_once __DIR__ . '/../config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
$user_id = (int)$_SESSION['user_id'];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$tx = $stmt->fetch();
if (!$tx) {
    $_SESSION['error'] = 'Transaction not found.';
    header('Location: ../transactions.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token';
    } else {
        $type = $_POST['type'] === 'income' ? 'income' : 'expense';
        $amount = (float)$_POST['amount'];
        $category = trim($_POST['category'] ?? '');
        $date = $_POST['date'] ?? date('Y-m-d');
        $description = trim($_POST['description'] ?? '');

        if ($amount <= 0) {
            $error = 'Amount must be greater than zero.';
        } elseif ($category === '') {
            $error = 'Category is required.';
        } else {
            $stmt = $pdo->prepare("UPDATE transactions SET type = ?, amount = ?, category = ?, date = ?, description = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$type, $amount, $category, $date, $description, $id, $user_id]);
            $_SESSION['success'] = 'Transaction updated.';
            header('Location: ../transactions.php');
            exit;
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
  <title>Edit Transaction - ExpenseTrack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../partials/navbar.php'; ?>
<div class="container mt-4">
  <div class="card">
    <div class="card-body">
      <h5>Edit Transaction</h5>
      <?php if (!empty($error)): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($token)?>">
        <div class="row g-2">
          <div class="col-md-3">
            <label class="form-label">Type</label>
            <select name="type" class="form-select">
              <option value="expense" <?= $tx['type'] === 'expense' ? 'selected' : '' ?>>Expense</option>
              <option value="income" <?= $tx['type'] === 'income' ? 'selected' : '' ?>>Income</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Amount</label>
            <input name="amount" type="number" step="0.01" class="form-control" required value="<?=htmlspecialchars($tx['amount'])?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Category</label>
            <input name="category" class="form-control" required value="<?=htmlspecialchars($tx['category'])?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Date</label>
            <input name="date" type="date" class="form-control" value="<?=htmlspecialchars($tx['date'])?>">
          </div>
        </div>
        <div class="mt-3">
          <label class="form-label">Description (optional)</label>
          <textarea name="description" class="form-control"><?=htmlspecialchars($tx['description'])?></textarea>
        </div>
        <div class="mt-3 d-flex gap-2">
          <button class="btn btn-primary">Save</button>
          <a href="../transactions.php" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
