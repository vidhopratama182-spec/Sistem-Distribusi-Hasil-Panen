<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=distribusi_panen;charset=utf8mb4', 'root', '');
    $email = 'test_login@example.com';
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
    $stmt->execute([':email' => $email]);
    $exists = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($exists) {
        echo "User already exists: $email\n";
        exit;
    }
    $hash = password_hash('secret123', PASSWORD_BCRYPT);
    $ins = $pdo->prepare('INSERT INTO users (name,email,password,phone,address,role,status,created_at,updated_at) VALUES (:name,:email,:password,:phone,:address,:role,:status,NOW(),NOW())');
    $ins->execute([
        ':name' => 'Test Login',
        ':email' => $email,
        ':password' => $hash,
        ':phone' => '08123456789',
        ':address' => 'Test address',
        ':role' => 'pengepul',
        ':status' => 'active'
    ]);
    echo "Created test user: $email (password: secret123)\n";
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}
