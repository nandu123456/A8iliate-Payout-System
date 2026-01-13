<?php
require 'db.php';


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: add_user.php?error=Invalid user selected");
    exit;
}

$userId = (int)$_GET['id'];


$stmt = $pdo->prepare("SELECT COUNT(*) FROM sales WHERE user_id = ?");
$stmt->execute([$userId]);
$saleCount = $stmt->fetchColumn();


if ($saleCount > 0) {
    header("Location: add_user.php?error=Cannot delete user. Sales already exist.");
    exit;
}


$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$userId]);

header("Location: add_user.php?success=User deleted successfully");
exit;

?>