<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=distribusi_panen;charset=utf8mb4', 'root', '');
    $email = 'test_login_min@example.com';
    $stmt = $pdo->prepare('SELECT password FROM users WHERE email = :email');
    $stmt->execute([':email' => $email]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        echo "User not found\n";
        exit;
    }
    $hash = $row['password'];
    if (password_verify('secret123', $hash)) {
        echo "Password OK\n";
    } else {
        echo "Password MISMATCH\n";
    }
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}
