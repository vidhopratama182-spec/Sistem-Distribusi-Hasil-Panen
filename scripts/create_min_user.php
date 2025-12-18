<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=distribusi_panen;charset=utf8mb4', 'root', '');
    $email = 'test_login_min@example.com';
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
    $stmt->execute([':email' => $email]);
    $exists = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($exists) {
        echo "User already exists: $email\n";
        exit;
    }
    $hash = password_hash('secret123', PASSWORD_BCRYPT);
    $ins = $pdo->prepare('INSERT INTO users (name,email,password,created_at,updated_at) VALUES (:name,:email,:password,NOW(),NOW())');
    $ins->execute([
        ':name' => 'Test Login Min',
        ':email' => $email,
        ':password' => $hash,
    ]);
    echo "Created test user: $email (password: secret123)\n";
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}
