<?php
require 'db.php';

$users = $pdo->query(
"SELECT u.id,u.name,u.email,p.name AS parent_name
 FROM users u
 LEFT JOIN users p ON u.parent_id=p.id
 ORDER BY u.id DESC"
)->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.sidebar{background:#212529;height:100vh;color:#fff;padding:20px}
.sidebar a{color:#adb5bd;display:block;margin-bottom:10px;text-decoration:none}
.sidebar a:hover{color:#fff}
</style>
</head>

<body>
<div class="container-fluid">
<div class="row">

<?php include 'sidebar.php'; ?>

<div class="col-md-10 p-4">
<h4>User List</h4>

<table class="table table-bordered bg-white">
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Parent</th>
</tr>

<?php foreach($users as $u): ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= htmlspecialchars($u['name']) ?></td>
<td><?= htmlspecialchars($u['email']) ?></td>
<td><?= $u['parent_name'] ?: 'Root' ?></td>
</tr>
<?php endforeach; ?>
</table>

</div>
</div>
</div>
</body>
</html>
