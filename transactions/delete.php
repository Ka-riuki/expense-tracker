<?php
// transactions/delete.php
require_once __DIR__ . '/../config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
$user_id = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $_SESSION['error'] = 'Invalid CSRF token';
        header('Location: ../transactions.php');
        exit;
    }
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    $_SESSION['success'] = 'Transaction deleted.';
    header('Location: ../transactions.php');
    exit;
} else {
    $_SESSION['error'] = 'Invalid request.';
    header('Location: ../transactions.php');
    exit;
}
