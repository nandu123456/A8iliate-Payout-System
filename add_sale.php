<?php
require 'db.php';
require 'csrf.php';
require 'functions.php';

$msg = "";

// Handle sale submit
if ($_POST) {
    try {
        csrf_check($_POST['csrf']);
        recordSale($pdo, $_POST['user_id'], $_POST['amount']);
        $msg = "Sale recorded successfully";
    } catch (Exception $e) {
        $msg = $e->getMessage();
    }
}

// Users for dropdown
$users = $pdo->query("SELECT id, name FROM users")->fetchAll();

// Fetch sales
$sales = $pdo->query(
    "SELECT s.id, u.name, s.amount, s.created_at
     FROM sales s
     JOIN users u ON u.id = s.user_id
     ORDER BY s.id DESC"
)->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Sales</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.sidebar{background:#212529;height:100vh;color:#fff;padding:20px}
.sidebar a{color:#adb5bd;display:block;margin-bottom:10px;text-decoration:none}
.sidebar a:hover{color:#fff}
.small-text{font-size:13px}
</style>
</head>

<body>
<div class="container-fluid">
<div class="row">

<?php include 'sidebar.php'; ?>

<div class="col-md-10 p-4">

<h4>Record Sale</h4>
<div class="alert alert-info"><?= $msg ?></div>

<form method="post" class="mb-4">
<input type="hidden" name="csrf" value="<?= csrf_token() ?>">

<select class="form-control mb-2" name="user_id" required>
<?php foreach ($users as $u): ?>
<option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></option>
<?php endforeach; ?>
</select>

<input class="form-control mb-2" type="number" step="0.01" name="amount" placeholder="Amount" required>
<button class="btn btn-success">Save Sale</button>
</form>

<hr>

<h5>Sale List (With Commission Details)</h5>

<table class="table table-bordered bg-white">
<tr>
<th>Sale ID</th>
<th>Sold By</th>
<th>Sale Amount</th>
<th>Commission Breakdown</th>
<th>Total Commission</th>
<th>Date</th>
</tr>

<?php foreach ($sales as $s): ?>

<?php

$stmt = $pdo->prepare(
    "SELECT c.level, c.commission_amount, u.name
     FROM commissions c
     JOIN users u ON u.id = c.user_id
     WHERE c.sale_id = ?"
);
$stmt->execute([$s['id']]);
$commissions = $stmt->fetchAll();

$totalCommission = 0;
?>

<tr>
<td><?= $s['id'] ?></td>
<td><?= htmlspecialchars($s['name']) ?></td>
<td>₹<?= number_format($s['amount'], 2) ?></td>

<td class="small-text">
<?php if ($commissions): ?>
    <?php foreach ($commissions as $c): ?>
        <?php
        $totalCommission += $c['commission_amount'];
        ?>
        <strong><?= htmlspecialchars($c['name']) ?></strong>
        (Level <?= $c['level'] ?>):
        ₹<?= number_format($c['commission_amount'], 2) ?>
        <br>
    <?php endforeach; ?>
<?php else: ?>
    No commission
<?php endif; ?>
</td>

<td class="text-success fw-bold">
₹<?= number_format($totalCommission, 2) ?>
</td>

<td><?= date('d M Y', strtotime($s['created_at'])) ?></td>
</tr>

<?php endforeach; ?>
</table>

</div>
</div>
</div>
</body>
</html>
