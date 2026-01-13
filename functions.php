<?php

function addUser($pdo, $name, $email, $password, $parentId) {

    if (strlen($name) < 3) throw new Exception("Name must be at least 3 characters");
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new Exception("Invalid email");
    if (strlen($password) < 6) throw new Exception("Password too short");

    $check = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $check->execute([$email]);
    if ($check->fetch()) throw new Exception("Email already exists");

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        "INSERT INTO users (name,email,password,parent_id) VALUES (?,?,?,?)"
    );
    $stmt->execute([$name,$email,$hash,$parentId]);
}

function recordSale($pdo, $userId, $amount) {

    if ($amount <= 0) throw new Exception("Invalid sale amount");

    $rates = [10,5,3,2,1];

    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO sales (user_id,amount) VALUES (?,?)");
    $stmt->execute([$userId,$amount]);
    $saleId = $pdo->lastInsertId();

    $currentUser = $userId;

    for ($level=1; $level<=5; $level++) {

        $stmt = $pdo->prepare("SELECT parent_id FROM users WHERE id=?");
        $stmt->execute([$currentUser]);
        $parent = $stmt->fetch();

        if (!$parent || !$parent['parent_id']) break;

        $commission = ($amount * $rates[$level-1]) / 100;

        $stmt = $pdo->prepare(
            "INSERT INTO commissions (sale_id,user_id,level,commission_amount)
             VALUES (?,?,?,?)"
        );
        $stmt->execute([$saleId,$parent['parent_id'],$level,$commission]);

        $currentUser = $parent['parent_id'];
    }

    $pdo->commit();
}

?>