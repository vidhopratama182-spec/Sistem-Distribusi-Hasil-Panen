<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=distribusi_panen;charset=utf8mb4', 'root', '');
    $email = 'test_login_min@example.com';
    $stmt = $pdo->prepare('SELECT id,email,role,status FROM users WHERE email = :email');
    $stmt->execute([':email' => $email]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    var_export($row);
    echo PHP_EOL;
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}
