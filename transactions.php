<?php
// transactions.php
require_once __DIR__ . '/config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
}
$user_id = (int)$_SESSION['user_id'];

// Filters
$filter_cat = $_GET['category'] ?? '';
$filter_from = $_GET['from'] ?? '';
$filter_to = $_GET['to'] ?? '';

$query = "SELECT * FROM transactions WHERE user_id = :uid";
$params = ['uid' => $user_id];

if ($filter_cat !== '') {
    $query .= " AND category = :cat";
    $params['cat'] = $filter_cat;
}
if ($filter_from !== '') {
    $query .= " AND date >= :from";
    $params['from'] = $filter_from;
}
if ($filter_to !== '') {
    $query .= " AND date <= :to";
    $params['to'] = $filter_to;
}
$query .= " ORDER BY date DESC, created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

// For category filter dropdown - distinct categories
$stmt2 = $pdo->prepare("SELECT DISTINCT category FROM transactions WHERE user_id = ? ORDER BY category ASC");
$stmt2->execute([$user_id]);
$categories = $stmt2->fetchAll(PDO::FETCH_COLUMN);

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);

$token = bin2hex(random_bytes(16));
$_SESSION['csrf_token'] = $token;
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Transactions - ExpenseTrack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/partials/navbar.php'; ?>
<div class="container mt-4">
  <?php if ($success): ?><div class="alert alert-success"><?=$success?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>

  <div class="card mb-3 p-3">
    <form class="row g-2" method="get">
      <div class="col-md-3">
        <select name="category" class="form-select">
          <option value="">All categories</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?=htmlspecialchars($c)?>" <?= $filter_cat === $c ? 'selected' : '' ?>><?=htmlspecialchars($c)?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <input type="date" name="from" class="form-control" value="<?=htmlspecialchars($filter_from)?>">
      </div>
      <div class="col-md-3">
        <input type="date" name="to" class="form-control" value="<?=htmlspecialchars($filter_to)?>">
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary">Filter</button>
        <a href="transactions/add.php" class="btn btn-success">Add Transaction</a>
      </div>
    </form>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>Date</th>
              <th>Type</th>
              <th>Amount</th>
              <th>Category</th>
              <th>Description</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$transactions): ?>
              <tr><td colspan="6" class="text-center small-muted">No transactions found.</td></tr>
            <?php endif; ?>
            <?php foreach ($transactions as $t): ?>
              <tr>
                <td><?=htmlspecialchars($t['date'])?></td>
                <td><?=htmlspecialchars(ucfirst($t['type']))?></td>
                <td><?=number_format($t['amount'],2)?></td>
                <td><?=htmlspecialchars($t['category'])?></td>
                <td><?=htmlspecialchars($t['description'])?></td>
                <td>
                  <a href="transactions/edit.php?id=<?=intval($t['id'])?>" class="btn btn-sm btn-outline-primary">Edit</a>
                  <form method="post" action="transactions/delete.php" style="display:inline-block" onsubmit="return confirm('Delete this transaction?')">
                    <input type="hidden" name="id" value="<?=intval($t['id'])?>">
                    <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($token)?>">
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body>
</html>
