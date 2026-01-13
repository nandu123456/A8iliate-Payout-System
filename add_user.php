<?php
require 'db.php';
require 'csrf.php';
require 'functions.php';

$successMsg = "";
$errorMsg   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        csrf_check($_POST['csrf']);

        // Backend validation
        if (empty($_POST['name'])) {
            throw new Exception("Name is required");
        }

        if (empty($_POST['email'])) {
            throw new Exception("Email is required");
        }

        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Please enter a valid email address");
        }

        if (empty($_POST['password'])) {
            throw new Exception("Password is required");
        }

        if (strlen($_POST['password']) < 6) {
            throw new Exception("Password must be at least 6 characters");
        }

        addUser(
            $pdo,
            trim($_POST['name']),
            trim($_POST['email']),
            $_POST['password'],
            $_POST['parent_id'] ?: null
        );

        $successMsg = "User added successfully ✔";
    } catch (Exception $e) {
        $errorMsg = $e->getMessage();
    }
}

// Fetch users with parent name
$users = $pdo->query(
    "SELECT 
        u.id,
        u.name,
        u.email,
        p.name AS parent_name
     FROM users u
     LEFT JOIN users p ON u.parent_id = p.id
     ORDER BY u.id DESC"
)->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Add User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.sidebar {
    background:#212529;
    height:100vh;
    color:#fff;
    padding:20px;
}
.sidebar a {
    color:#adb5bd;
    display:block;
    margin-bottom:10px;
    text-decoration:none;
}
.sidebar a:hover {
    color:#fff;
}
</style>

<script>

function validateUserForm() {
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();

    if (email === "") {
        alert("Email is required");
        return false;
    }

    if (password === "") {
        alert("Password is required");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters");
        return false;
    }

    return true;
}
</script>

</head>

<body>
<div class="container-fluid">
<div class="row">

<?php include 'sidebar.php'; ?>

<div class="col-md-10 p-4">

<h4>Add User</h4>


<?php if ($successMsg): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($successMsg) ?>
    </div>
<?php endif; ?>

<?php if ($errorMsg): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($errorMsg) ?>
    </div>
<?php endif; ?>
<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($_GET['success']) ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($_GET['error']) ?>
    </div>
<?php endif; ?>


<form method="post" onsubmit="return validateUserForm();">
<input type="hidden" name="csrf" value="<?= csrf_token() ?>">

<div class="mb-2">
    <input class="form-control" name="name" placeholder="Name" required>
</div>

<div class="mb-2">
    <input class="form-control" id="email" name="email" placeholder="Email" required>
</div>

<div class="mb-2">
    <input class="form-control" id="password" type="password" name="password" placeholder="Password" required>
</div>

<div class="mb-3">
    <select class="form-control" name="parent_id">
        <option value="">No Parent (Root)</option>
        <?php foreach ($users as $u): ?>
            <option value="<?= $u['id'] ?>">
                <?= htmlspecialchars($u['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<button class="btn btn-primary">Save User</button>
</form>

<hr>

<h5>User List</h5>

<table class="table table-bordered bg-white">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Parent</th>
        <th>Action</th>
    </tr>

    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= htmlspecialchars($u['name']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= $u['parent_name'] ?: 'Root' ?></td>
        <td>
         <a href="delete_user.php?id=<?= $u['id'] ?>"
   class="btn btn-sm btn-danger"
   onclick="return confirm('Are you sure you want to delete this user?')">
   Delete
</a>

        </td>
    </tr>
    <?php endforeach; ?>
</table>

</div>
</div>
</div>
</body>
</html>
